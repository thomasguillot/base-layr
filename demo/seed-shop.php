<?php
/**
 * Adds a shop to the Base Layr demo site. Needs WooCommerce.
 *
 * Run with `wp eval-file` after seed.php. Running it again puts the shop back as
 * written here, without creating duplicates. Orders are left alone.
 *
 * @package Base_Layr
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( 'base-layr' !== get_stylesheet() ) {
	WP_CLI::error( 'Activate the base-layr theme first.' );
}

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'Install and activate WooCommerce first: wp plugin install woocommerce --activate' );
}

const BASE_LAYR_SHOP_META = '_base_layr_demo_key';

/**
 * Finds a post the demo seeds created.
 *
 * @param string $type Post type.
 * @param string $key  Demo key.
 * @return int Post ID, or 0.
 */
function base_layr_shop_find( $type, $key ) {
	$found = get_posts(
		array(
			'post_type'        => $type,
			'post_status'      => 'any',
			'meta_key'         => BASE_LAYR_SHOP_META,
			'meta_value'       => $key,
			'fields'           => 'ids',
			'numberposts'      => 1,
			'suppress_filters' => true,
		)
	);
	return $found ? $found[0] : 0;
}

/**
 * Adds an image from demo/media/ to the library, or refreshes its file.
 *
 * @param string $name File name without extension.
 * @param string $alt  Alternative text.
 * @return int Attachment ID.
 */
function base_layr_shop_image( $name, $alt ) {
	$source = __DIR__ . '/media/' . $name . '.jpg';
	if ( ! is_readable( $source ) ) {
		WP_CLI::error( 'Missing image: ' . $source );
	}

	$id   = base_layr_shop_find( 'attachment', 'image-' . $name );
	$file = $id ? get_attached_file( $id ) : '';
	$hash = md5_file( $source );
	if ( ! $id ) {
		$upload = wp_upload_bits( 'base-layr-' . $name . '.jpg', null, file_get_contents( $source ) );
		if ( $upload['error'] ) {
			WP_CLI::error( $upload['error'] );
		}
		$file = $upload['file'];
		$id   = wp_insert_attachment(
			array(
				'post_title'     => $alt,
				'post_mime_type' => 'image/jpeg',
				'post_status'    => 'inherit',
			),
			$file
		);
		update_post_meta( $id, BASE_LAYR_SHOP_META, 'image-' . $name );
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );

	if ( get_post_meta( $id, '_base_layr_demo_hash', true ) !== $hash ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		copy( $source, $file );
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file ) );
		update_post_meta( $id, '_base_layr_demo_hash', $hash );
	}
	return $id;
}

/**
 * Makes sure a term exists and returns its ID.
 *
 * @param string $name     Term name.
 * @param string $taxonomy Taxonomy.
 * @param array  $args     Arguments for wp_insert_term() and wp_update_term().
 * @return int Term ID.
 */
function base_layr_shop_term( $name, $taxonomy, $args = array() ) {
	$term = get_term_by( 'slug', isset( $args['slug'] ) ? $args['slug'] : sanitize_title( $name ), $taxonomy );
	$term = $term ? wp_update_term( $term->term_id, $taxonomy, array( 'name' => $name ) + $args ) : wp_insert_term( $name, $taxonomy, $args );
	if ( is_wp_error( $term ) ) {
		WP_CLI::error( $name . ': ' . $term->get_error_message() );
	}
	return (int) $term['term_id'];
}

/**
 * Builds a product attribute from a global attribute and some of its terms.
 *
 * @param string $slug      Attribute slug.
 * @param array  $names     Term names.
 * @param bool   $variation Whether the shopper picks a value.
 * @return WC_Product_Attribute
 */
function base_layr_shop_attribute( $slug, $names, $variation = false ) {
	$taxonomy  = wc_attribute_taxonomy_name( $slug );
	$attribute = new WC_Product_Attribute();
	$attribute->set_id( wc_attribute_taxonomy_id_by_name( $slug ) );
	$attribute->set_name( $taxonomy );
	$attribute->set_visible( true );
	$attribute->set_variation( $variation );
	$attribute->set_options(
		array_map(
			static function ( $name ) use ( $taxonomy ) {
				return get_term_by( 'name', $name, $taxonomy )->term_id;
			},
			$names
		)
	);
	return $attribute;
}

/**
 * Writes a sample file for a product and describes it for WooCommerce.
 *
 * @param string $slug Product slug.
 * @param string $name Product name.
 * @return WC_Product_Download
 */
function base_layr_shop_download( $slug, $name ) {
	$uploads = wp_upload_dir();
	$file    = '/woocommerce_uploads/base-layr-' . $slug . '.txt';
	wp_mkdir_p( dirname( $uploads['basedir'] . $file ) );
	file_put_contents( $uploads['basedir'] . $file, $name . "\n\nA sample file from the Base Layr demo shop. A real order would hold the product here.\n" );

	$download = new WC_Product_Download();
	$download->set_id( md5( 'base-layr-' . $slug ) );
	$download->set_name( $name . ', all files' );
	$download->set_file( $uploads['baseurl'] . $file );
	return $download;
}

$data = require __DIR__ . '/content/shop/data.php';

$admins = get_users(
	array(
		'role'    => 'administrator',
		'orderby' => 'ID',
		'number'  => 1,
		'fields'  => 'ID',
	)
);
wp_set_current_user( (int) $admins[0] );

$author = get_user_by( 'login', $data['author'] );
if ( ! $author ) {
	WP_CLI::error( 'Demo authors not found. Run seed.php first.' );
}

$settings = array(
	'woocommerce_coming_soon'                           => 'no',
	'woocommerce_store_address'                         => '214 Mill Street',
	'woocommerce_store_city'                            => 'Marlow Falls',
	'woocommerce_default_country'                       => 'US:NY',
	'woocommerce_store_postcode'                        => '12401',
	'woocommerce_currency'                              => 'USD',
	'woocommerce_weight_unit'                           => 'lbs',
	'woocommerce_dimension_unit'                        => 'in',
	'woocommerce_calc_taxes'                            => 'no',
	'woocommerce_enable_coupons'                        => 'yes',
	'woocommerce_enable_guest_checkout'                 => 'yes',
	'woocommerce_enable_checkout_login_reminder'        => 'yes',
	'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
	'woocommerce_enable_myaccount_registration'         => 'yes',
	'woocommerce_enable_reviews'                        => 'yes',
	'woocommerce_review_rating_verification_required'   => 'no',
	'woocommerce_task_list_hidden'                      => 'yes',
	'woocommerce_onboarding_profile'                    => array( 'skipped' => true ),
);
foreach ( $settings as $option => $value ) {
	update_option( $option, $value );
}

WC_Install::create_pages();
foreach ( array( 'shop', 'cart', 'checkout', 'myaccount' ) as $name ) {
	wp_update_post(
		array(
			'ID'          => wc_get_page_id( $name ),
			'post_author' => $author->ID,
		)
	);
}

$terms_page = wp_insert_post(
	wp_slash(
		array(
			'ID'             => base_layr_shop_find( 'page', 'page-shop-terms' ),
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_title'     => 'Shop terms',
			'post_name'      => 'shop-terms',
			'post_author'    => $author->ID,
			'comment_status' => 'closed',
			'post_content'   => file_get_contents( __DIR__ . '/content/shop/terms.html' ),
		)
	)
);
update_post_meta( $terms_page, BASE_LAYR_SHOP_META, 'page-shop-terms' );
update_option( 'woocommerce_terms_page_id', $terms_page );

update_option(
	'woocommerce_bacs_settings',
	array(
		'enabled'      => 'yes',
		'title'        => 'Bank transfer',
		'description'  => 'We email you the details. Files are sent when the transfer arrives, usually the next day.',
		'instructions' => 'Use your order number as the reference. We send your files when the transfer arrives.',
	)
);
update_option(
	'woocommerce_cod_settings',
	array(
		'enabled'            => 'yes',
		'title'              => 'Pay on delivery',
		'description'        => 'Pay the carrier when the book arrives, or the invoice when the work is done.',
		'instructions'       => 'Pay the carrier when the book arrives, or the invoice when the work is done.',
		'enable_for_methods' => array(),
		'enable_for_virtual' => 'yes',
	)
);

$zones = wp_list_pluck( WC_Shipping_Zones::get_zones(), 'zone_id', 'zone_name' );
if ( ! isset( $zones['United States'] ) ) {
	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( 'United States' );
	$zone->add_location( 'US', 'country' );
	$zone->save();
	foreach ( array(
		'flat_rate'     => array(
			'title' => 'Standard, 3 to 5 days',
			'cost'  => '6',
		),
		'free_shipping' => array(
			'title'      => 'Free over $100',
			'requires'   => 'min_amount',
			'min_amount' => '100',
		),
	) as $method => $options ) {
		$instance = $zone->add_shipping_method( $method );
		update_option( 'woocommerce_' . $method . '_' . $instance . '_settings', $options );
	}

	$elsewhere = new WC_Shipping_Zone( 0 );
	if ( ! $elsewhere->get_shipping_methods() ) {
		$instance = $elsewhere->add_shipping_method( 'flat_rate' );
		update_option(
			'woocommerce_flat_rate_' . $instance . '_settings',
			array(
				'title' => 'International, 1 to 2 weeks',
				'cost'  => '18',
			)
		);
	}
}

$images = array();
foreach ( $data['images'] as $name => $alt ) {
	$images[ $name ] = base_layr_shop_image( $name, $alt );
}

$categories = array();
$position   = 0;
foreach ( $data['categories'] as $slug => list( $name, $description, $image ) ) {
	$categories[ $slug ] = base_layr_shop_term(
		$name,
		'product_cat',
		array(
			'slug'        => $slug,
			'description' => $description,
		)
	);
	update_term_meta( $categories[ $slug ], 'thumbnail_id', $images[ $image ] );
	update_term_meta( $categories[ $slug ], 'order', $position++ );
}
foreach ( $data['tags'] as $slug => $name ) {
	base_layr_shop_term( $name, 'product_tag', array( 'slug' => $slug ) );
}

foreach ( $data['attributes'] as $slug => list( $name, $terms ) ) {
	$taxonomy = wc_attribute_taxonomy_name( $slug );
	if ( ! wc_attribute_taxonomy_id_by_name( $slug ) ) {
		wc_create_attribute(
			array(
				'name'         => $name,
				'slug'         => $slug,
				'has_archives' => true,
			)
		);
		delete_transient( 'wc_attribute_taxonomies' );
		WC_Cache_Helper::invalidate_cache_group( 'woocommerce-attributes' );
	}
	if ( ! taxonomy_exists( $taxonomy ) ) {
		register_taxonomy( $taxonomy, array( 'product' ), array( 'hierarchical' => false ) );
	}
	foreach ( $terms as $order => $term ) {
		update_term_meta( base_layr_shop_term( $term, $taxonomy ), 'order', $order );
	}
}

$products = array();
foreach ( $data['products'] as $slug => $item ) {
	$id      = base_layr_shop_find( 'product', 'product-' . $slug );
	$class   = isset( $item['variations'] ) ? 'WC_Product_Variable' : 'WC_Product_Simple';
	$product = new $class( $id );

	$product->set_name( $item['name'] );
	$product->set_slug( $slug );
	$product->set_status( 'publish' );
	$product->set_sku( $item['sku'] );
	$product->set_short_description( $item['summary'] );
	$product->set_description( trim( file_get_contents( __DIR__ . '/content/shop/' . $slug . '.html' ) ) );
	$product->set_category_ids( array( $categories[ $item['category'] ] ) );
	$product->set_tag_ids(
		array_map(
			static function ( $name ) {
				return get_term_by( 'name', $name, 'product_tag' )->term_id;
			},
			isset( $item['tags'] ) ? $item['tags'] : array()
		)
	);
	$product->set_image_id( $images[ $item['images'][0] ] );
	$product->set_gallery_image_ids(
		array_map(
			static function ( $name ) use ( $images ) {
				return $images[ $name ];
			},
			array_slice( $item['images'], 1 )
		)
	);
	$product->set_featured( ! empty( $item['featured'] ) );
	$product->set_date_created( $item['date'] );
	$product->set_reviews_allowed( true );
	$product->set_sold_individually( ! empty( $item['service'] ) );

	$attributes = array();
	if ( isset( $item['format'] ) ) {
		$attributes[] = base_layr_shop_attribute( 'format', $item['format'] );
	}
	if ( isset( $item['variations'] ) ) {
		$attributes[] = base_layr_shop_attribute( 'license', array_keys( $item['variations'] ), true );
		$product->set_default_attributes( array( wc_attribute_taxonomy_name( 'license' ) => sanitize_title( array_key_first( $item['variations'] ) ) ) );
	} else {
		$product->set_regular_price( $item['price'] );
		$product->set_sale_price( isset( $item['sale'] ) ? $item['sale'] : '' );
		$product->set_virtual( empty( $item['physical'] ) );
	}
	$product->set_attributes( $attributes );

	if ( ! empty( $item['download'] ) ) {
		$product->set_downloadable( true );
		$product->set_downloads( array( base_layr_shop_download( $slug, $item['name'] ) ) );
	}

	if ( isset( $item['physical'] ) ) {
		list( $weight, $length, $width, $height ) = $item['physical'];
		$product->set_weight( $weight );
		$product->set_length( $length );
		$product->set_width( $width );
		$product->set_height( $height );
	}
	if ( isset( $item['stock'] ) ) {
		$product->set_manage_stock( true );
		$product->set_stock_quantity( $item['stock'] );
	}

	$products[ $slug ] = $product->save();
	update_post_meta( $products[ $slug ], BASE_LAYR_SHOP_META, 'product-' . $slug );
	update_post_meta( $products[ $slug ], 'total_sales', $item['sales'] );
	wp_update_post(
		array(
			'ID'          => $products[ $slug ],
			'post_author' => $author->ID,
		)
	);

	foreach ( isset( $item['variations'] ) ? $item['variations'] : array() as $license => list( $price, $sale, $note ) ) {
		$key       = 'variation-' . $slug . '-' . sanitize_title( $license );
		$variation = new WC_Product_Variation( base_layr_shop_find( 'product_variation', $key ) );
		$variation->set_parent_id( $products[ $slug ] );
		$variation->set_attributes( array( wc_attribute_taxonomy_name( 'license' ) => sanitize_title( $license ) ) );
		$variation->set_regular_price( $price );
		$variation->set_sale_price( $sale );
		$variation->set_description( $note );
		$variation->set_virtual( true );
		$variation->set_status( 'publish' );
		update_post_meta( $variation->save(), BASE_LAYR_SHOP_META, $key );
	}
	if ( isset( $item['variations'] ) ) {
		WC_Product_Variable::sync( $products[ $slug ] );
	}
}

foreach ( $data['products'] as $slug => $item ) {
	$product = wc_get_product( $products[ $slug ] );
	foreach ( array(
		'upsells'    => 'set_upsell_ids',
		'crosssells' => 'set_cross_sell_ids',
	) as $relation => $setter ) {
		$product->$setter(
			array_map(
				static function ( $other ) use ( $products ) {
					return $products[ $other ];
				},
				isset( $item[ $relation ] ) ? $item[ $relation ] : array()
			)
		);
	}
	$product->save();
}

foreach ( $data['reviews'] as $index => list( $slug, $name, $rating, $date, $text ) ) {
	$key   = 'review-' . $index;
	$found = get_comments(
		array(
			'meta_key'   => BASE_LAYR_SHOP_META,
			'meta_value' => $key,
			'fields'     => 'ids',
			'status'     => 'all',
			'type'       => 'review',
		)
	);
	$args  = array(
		'comment_post_ID'      => $products[ $slug ],
		'comment_author'       => $name,
		'comment_author_email' => sanitize_title( $name ) . '@yourgroovydomain.com',
		'comment_content'      => $text,
		'comment_date'         => $date,
		'comment_date_gmt'     => get_gmt_from_date( $date ),
		'comment_type'         => 'review',
		'comment_approved'     => 1,
	);
	if ( $found ) {
		wp_update_comment( wp_slash( array( 'comment_ID' => $found[0] ) + $args ) );
		$review = $found[0];
	} else {
		$review = wp_insert_comment( wp_slash( $args ) );
	}
	update_comment_meta( $review, BASE_LAYR_SHOP_META, $key );
	update_comment_meta( $review, 'rating', $rating );
	update_comment_meta( $review, 'verified', 1 );
}
foreach ( $products as $id ) {
	$product = wc_get_product( $id );
	$product->set_rating_counts( WC_Comments::get_rating_counts_for_product( $product ) );
	$product->set_average_rating( WC_Comments::get_average_rating_for_product( $product ) );
	$product->set_review_count( WC_Comments::get_review_count_for_product( $product ) );
	$product->save();
}

list( $code, $amount, $note ) = $data['coupon'];
$coupon                       = new WC_Coupon( $code );
$coupon->set_code( $code );
$coupon->set_description( $note );
$coupon->set_discount_type( 'percent' );
$coupon->set_amount( $amount );
$coupon->save();

$menu = base_layr_shop_find( 'wp_navigation', 'menu-primary' );
$shop = wc_get_page_id( 'shop' );
if ( ! $menu ) {
	WP_CLI::warning( 'No demo menu found. Run seed.php first, then this again.' );
} else {
	$contact = base_layr_shop_find( 'page', 'page-contact' );
	$links   = array_values(
		array_filter(
			explode( "\n", get_post( $menu )->post_content ),
			static function ( $line ) use ( $shop ) {
				return ! str_contains( $line, '"id":' . $shop . ',' );
			}
		)
	);
	$before  = count( $links );
	foreach ( $links as $index => $line ) {
		if ( str_contains( $line, '"id":' . $contact . ',' ) ) {
			$before = $index;
			break;
		}
	}
	$link = '<!-- wp:navigation-link ' . wp_json_encode(
		array(
			'label' => 'Shop',
			'type'  => 'page',
			'id'    => $shop,
			'url'   => get_permalink( $shop ),
			'kind'  => 'post-type',
		),
		JSON_UNESCAPED_SLASHES
	) . ' /-->';
	array_splice( $links, $before, 0, $link );
	wp_update_post(
		wp_slash(
			array(
				'ID'           => $menu,
				'post_content' => implode( "\n", $links ),
			)
		)
	);
}

wc_update_product_lookup_tables();
wc_delete_product_transients();
WC_Cache_Helper::get_transient_version( 'product', true );
flush_rewrite_rules();
wp_cache_flush();

WP_CLI::success( sprintf( 'Seeded %d products, %d categories, %d reviews and the coupon %s.', count( $products ), count( $categories ), count( $data['reviews'] ), strtoupper( $code ) ) );
