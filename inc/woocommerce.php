<?php
/**
 * WooCommerce support. Loaded only while WooCommerce is active.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

if ( ! function_exists( 'base_layr_woocommerce_setup' ) ) :
	/**
	 * Declares WooCommerce support and loads the shop stylesheets in the editors.
	 *
	 * The image widths fill a card and half of the wide size on dense screens.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @return void
	 */
	function base_layr_woocommerce_setup() {
		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 720,
				'single_image_width'    => 1200,
			)
		);
		add_editor_style(
			array(
				'assets/css/woocommerce.css',
				'assets/css/woocommerce-checkout.css',
				'assets/css/woocommerce-account.css',
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'base_layr_woocommerce_setup' );

if ( ! function_exists( 'base_layr_enqueue_woocommerce_styles' ) ) :
	/**
	 * Enqueues the shop stylesheets.
	 *
	 * The first loads on every page: the header holds the cart and the account
	 * link, and product blocks can be on any page. The account pages share their
	 * forms, tables and addresses with the pages that show an order, and with the
	 * cart and checkout shortcodes.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @return void
	 */
	function base_layr_enqueue_woocommerce_styles() {
		$has_block   = is_singular() && ( has_block( 'woocommerce/cart' ) || has_block( 'woocommerce/checkout' ) );
		$is_checkout = is_cart() || is_checkout() || $has_block;

		$files = array( 'woocommerce' );
		if ( $is_checkout ) {
			$files[] = 'woocommerce-checkout';
		}
		if ( $is_checkout || is_account_page() || wc_post_content_has_shortcode( 'woocommerce_order_tracking' ) ) {
			$files[] = 'woocommerce-account';
		}

		$after = 'base-layr-style';
		foreach ( $files as $file ) {
			wp_enqueue_style(
				'base-layr-' . $file,
				get_parent_theme_file_uri( "assets/css/$file.css" ),
				array( $after ),
				base_layr_asset_version( "assets/css/$file.css" )
			);
			$after = 'base-layr-' . $file;
		}
	}
endif;
add_action( 'wp_enqueue_scripts', 'base_layr_enqueue_woocommerce_styles', 20 );

if ( ! function_exists( 'base_layr_header_patterns_with_shop_links' ) ) :
	/**
	 * Keeps WooCommerce from adding a second account link to the headers.
	 *
	 * WooCommerce places the cart and the account link after the navigation of
	 * any header. The theme's headers already hold both, in their own place.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @param string[] $patterns Slugs of the patterns WooCommerce leaves alone.
	 * @return string[]
	 */
	function base_layr_header_patterns_with_shop_links( $patterns ) {
		return array_merge( $patterns, array( 'base-layr/header', 'base-layr/header-action' ) );
	}
endif;
add_filter( 'woocommerce_hooked_blocks_pattern_exclude_list', 'base_layr_header_patterns_with_shop_links' );

if ( ! function_exists( 'base_layr_account_template' ) ) :
	/**
	 * Uses the My Account template for the account page, whatever its slug is.
	 *
	 * The Site Editor looks a page up by its slug, in a request of its own.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @param string[] $templates Template candidates, the best match first.
	 * @return string[]
	 */
	function base_layr_account_template( $templates ) {
		if ( in_array( 'page-' . get_post_field( 'post_name', wc_get_page_id( 'myaccount' ) ), $templates, true ) ) {
			array_unshift( $templates, 'page-my-account' );
		} elseif ( is_account_page() && ! get_page_template_slug() ) {
			array_unshift( $templates, 'page-my-account.php' );
		}
		return $templates;
	}
endif;
add_filter( 'page_template_hierarchy', 'base_layr_account_template' );

if ( ! function_exists( 'base_layr_is_shop_front_page' ) ) :
	/**
	 * Says whether the shop page is the homepage.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @return bool
	 */
	function base_layr_is_shop_front_page() {
		return 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === wc_get_page_id( 'shop' );
	}
endif;

if ( ! function_exists( 'base_layr_shop_front_page_editor_template' ) ) :
	/**
	 * Opens the Product Catalog template in the Site Editor when the shop page is
	 * the homepage.
	 *
	 * The editor looks the homepage up as a page once no front page template is listed.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @param string[] $templates Template candidates, the best match first.
	 * @return string[]
	 */
	function base_layr_shop_front_page_editor_template( $templates ) {
		if ( base_layr_is_shop_front_page() && in_array( 'page-' . get_post_field( 'post_name', wc_get_page_id( 'shop' ) ), $templates, true ) ) {
			array_unshift( $templates, 'archive-product' );
		}
		return $templates;
	}
endif;
add_filter( 'page_template_hierarchy', 'base_layr_shop_front_page_editor_template' );

if ( ! function_exists( 'base_layr_hide_front_page_template' ) ) :
	/**
	 * Leaves the theme's Front Page template out while the shop page is the homepage.
	 *
	 * It shows the content of a page, not the products, and WordPress and the Site
	 * Editor both use a front page template whenever one is listed. Without it,
	 * visitors get the catalog. One the site owner has edited is kept.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @param WP_Block_Template[] $templates Templates or template parts.
	 * @return WP_Block_Template[]
	 */
	function base_layr_hide_front_page_template( $templates ) {
		if ( ! base_layr_is_shop_front_page() ) {
			return $templates;
		}

		return array_values(
			array_filter(
				$templates,
				static function ( $template ) {
					return 'theme' !== $template->source || 'front-page' !== $template->slug;
				}
			)
		);
	}
endif;
add_filter( 'get_block_templates', 'base_layr_hide_front_page_template' );

// The Single Products template shows upsells as cards, so the plain list WooCommerce adds is left out.
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );

if ( ! function_exists( 'base_layr_related_products_without_upsells' ) ) :
	/**
	 * Leaves a product's upsells out of its related products.
	 *
	 * The single product template lists both, one under the other.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @param int[] $related    Related product IDs.
	 * @param int   $product_id The product they are related to.
	 * @return int[] Related product IDs, without the upsells.
	 */
	function base_layr_related_products_without_upsells( $related, $product_id ) {
		$product = wc_get_product( $product_id );

		return $product ? array_values( array_diff( (array) $related, $product->get_upsell_ids() ) ) : $related;
	}
endif;
add_filter( 'woocommerce_related_products', 'base_layr_related_products_without_upsells', 10, 2 );

if ( ! function_exists( 'base_layr_order_status_badge' ) ) :
	/**
	 * Prints an order's status as a badge in the list of orders.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @param WC_Order $order The order of the row.
	 * @return void
	 */
	function base_layr_order_status_badge( $order ) {
		printf(
			'<span class="base-layr-status is-%1$s">%2$s</span>',
			esc_attr( sanitize_html_class( $order->get_status() ) ),
			esc_html( wc_get_order_status_name( $order->get_status() ) )
		);
	}
endif;
add_action( 'woocommerce_my_account_my_orders_column_order-status', 'base_layr_order_status_badge' );

if ( ! function_exists( 'base_layr_account_cards' ) ) :
	/**
	 * Shows the main account pages as cards on the account dashboard.
	 *
	 * Labels and order come from the account menu, so a page that a store or a
	 * plugin takes out of the menu has no card either.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @return void
	 */
	function base_layr_account_cards() {
		$notes = array(
			'orders'       => __( 'See what you bought and where it is.', 'base-layr' ),
			'edit-address' => __( 'Where we send orders and invoices.', 'base-layr' ),
			'edit-account' => __( 'Your name, email and password.', 'base-layr' ),
		);
		$items = array_intersect_key( wc_get_account_menu_items(), $notes );
		if ( ! $items ) {
			return;
		}

		echo '<ul class="base-layr-account-cards">';
		foreach ( $items as $endpoint => $label ) {
			printf(
				'<li><a href="%1$s">%2$s</a><span>%3$s</span></li>',
				esc_url( wc_get_account_endpoint_url( $endpoint ) ),
				esc_html( $label ),
				esc_html( $notes[ $endpoint ] )
			);
		}
		echo '</ul>';
	}
endif;
add_action( 'woocommerce_account_dashboard', 'base_layr_account_cards' );

if ( ! function_exists( 'base_layr_shop_utility_page_ids' ) ) :
	/**
	 * Returns the IDs of the pages a list of pages should leave out: the cart,
	 * the checkout and the account, which the header already leads to.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @return int[]
	 */
	function base_layr_shop_utility_page_ids() {
		return array_values(
			array_filter(
				array_map( 'wc_get_page_id', array( 'cart', 'checkout', 'myaccount' ) ),
				static function ( $id ) {
					return $id > 0;
				}
			)
		);
	}
endif;

if ( ! function_exists( 'base_layr_without_shop_utility_pages' ) ) :
	/**
	 * Takes the cart, checkout and account pages out of a list of pages.
	 *
	 * The pages below them move up a level, because a list leaves out a page whose
	 * parent is not in it.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @param WP_Post[] $pages Pages.
	 * @return WP_Post[]
	 */
	function base_layr_without_shop_utility_pages( $pages ) {
		$hidden = base_layr_shop_utility_page_ids();
		$listed = array();

		foreach ( $pages as $page ) {
			if ( in_array( $page->ID, $hidden, true ) ) {
				continue;
			}
			while ( in_array( $page->post_parent, $hidden, true ) ) {
				$page              = clone $page;
				$page->post_parent = (int) get_post_field( 'post_parent', $page->post_parent );
			}
			$listed[] = $page;
		}

		return $listed;
	}
endif;

if ( ! function_exists( 'base_layr_filter_page_list_block' ) ) :
	/**
	 * Keeps those pages out of the Page List block, which a Navigation block
	 * without a menu shows too.
	 *
	 * The render callback is wrapped because the Navigation block renders its
	 * inner blocks without the filters that run before a block. A list of the
	 * pages below one of those pages stays as it is.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @param array  $args Block type arguments.
	 * @param string $name Block name.
	 * @return array
	 */
	function base_layr_filter_page_list_block( $args, $name ) {
		if ( 'core/page-list' !== $name || empty( $args['render_callback'] ) ) {
			return $args;
		}

		$render = $args['render_callback'];

		$args['render_callback'] = static function ( ...$params ) use ( $render ) {
			$parent_id = isset( $params[0]['parentPageID'] ) ? (int) $params[0]['parentPageID'] : 0;
			if ( in_array( $parent_id, base_layr_shop_utility_page_ids(), true ) ) {
				return call_user_func_array( $render, $params );
			}

			add_filter( 'get_pages', 'base_layr_without_shop_utility_pages' );
			$output = call_user_func_array( $render, $params );
			remove_filter( 'get_pages', 'base_layr_without_shop_utility_pages' );
			return $output;
		};

		return $args;
	}
endif;
add_filter( 'register_block_type_args', 'base_layr_filter_page_list_block', 10, 2 );

if ( ! function_exists( 'base_layr_exclude_shop_utility_pages' ) ) :
	/**
	 * Keeps the same pages out of lists made with wp_list_pages().
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @param string[] $excluded Excluded page IDs.
	 * @return array
	 */
	function base_layr_exclude_shop_utility_pages( $excluded ) {
		return array_merge( $excluded, base_layr_shop_utility_page_ids() );
	}
endif;
add_filter( 'wp_list_pages_excludes', 'base_layr_exclude_shop_utility_pages' );

if ( ! function_exists( 'base_layr_newest_product_id' ) ) :
	/**
	 * Returns the newest featured product, or the newest one when none is featured.
	 *
	 * Only products that the catalog lists, without a password, are considered.
	 *
	 * @since Base Layr 1.0.1
	 *
	 * @return int Product ID, or 0 in a shop without products.
	 */
	function base_layr_newest_product_id() {
		$newest = array(
			'limit'        => 1,
			'status'       => 'publish',
			'visibility'   => 'catalog',
			'has_password' => false,
			'return'       => 'ids',
		);
		$found  = wc_get_products( array_merge( $newest, array( 'featured' => true ) ) );
		if ( ! $found ) {
			$found = wc_get_products( $newest );
		}

		return $found ? (int) $found[0] : 0;
	}
endif;

if ( ! function_exists( 'base_layr_fill_product_hero' ) ) :
	/**
	 * Gives a product hero that was added before the first product one to show.
	 *
	 * @since Base Layr 1.0.1
	 *
	 * @param array $block The parsed block.
	 * @return array
	 */
	function base_layr_fill_product_hero( $block ) {
		if ( 'woocommerce/single-product' === $block['blockName'] && isset( $block['attrs']['productId'] ) && 0 === $block['attrs']['productId'] ) {
			$block['attrs']['productId'] = base_layr_newest_product_id();
		}

		return $block;
	}
endif;
add_filter( 'render_block_data', 'base_layr_fill_product_hero' );

if ( ! function_exists( 'base_layr_untouched_default_category_ids' ) ) :
	/**
	 * Returns the ID of the default product category while it is still the
	 * "Uncategorized" WooCommerce made, which is nothing to choose.
	 *
	 * @since Base Layr 1.0.2
	 *
	 * @return int[] The ID, or nothing once the owner has made the category theirs.
	 */
	function base_layr_untouched_default_category_ids() {
		$category = get_term( (int) get_option( 'default_product_cat' ), 'product_cat' );
		if ( ! $category instanceof WP_Term ) {
			return array();
		}

		// WooCommerce's own translation, without a second text domain in the theme's strings.
		$names = array( 'Uncategorized', translate_with_gettext_context( 'Uncategorized', 'Default category slug', 'woocommerce' ) ); // phpcs:ignore WordPress.WP.I18n

		return in_array( $category->name, $names, true ) && sanitize_title( $category->name ) === $category->slug ? array( $category->term_id ) : array();
	}
endif;

if ( ! function_exists( 'base_layr_without_default_category' ) ) :
	/**
	 * Leaves the untouched default category out of a query for product categories.
	 *
	 * @since Base Layr 1.0.2
	 *
	 * @param array    $args       Arguments of the query.
	 * @param string[] $taxonomies Taxonomies of the query.
	 * @return array
	 */
	function base_layr_without_default_category( $args, $taxonomies ) {
		if ( array( 'product_cat' ) === $taxonomies && empty( $args['include'] ) ) {
			$args['exclude'] = base_layr_untouched_default_category_ids();
		}

		return $args;
	}
endif;

if ( ! function_exists( 'base_layr_filter_category_band' ) ) :
	/**
	 * Keeps that category out of the band of categories, and out of the sentence
	 * with them in a letter, while they render.
	 *
	 * The Terms Query block has no setting to leave a term out.
	 *
	 * @since Base Layr 1.0.2
	 *
	 * @param array $block The parsed block.
	 * @return array
	 */
	function base_layr_filter_category_band( $block ) {
		$class_name = isset( $block['attrs']['className'] ) && is_string( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		if ( 'core/terms-query' === $block['blockName'] && preg_match( '/\bbase-layr-category-(band|words)\b/', $class_name ) ) {
			add_filter( 'get_terms_args', 'base_layr_without_default_category', 10, 2 );
		}

		return $block;
	}
endif;
add_filter( 'render_block_data', 'base_layr_filter_category_band' );

if ( ! function_exists( 'base_layr_unfilter_category_band' ) ) :
	/**
	 * Ends what base_layr_filter_category_band() started.
	 *
	 * @since Base Layr 1.0.2
	 *
	 * @param string $block_content Markup of the block.
	 * @return string
	 */
	function base_layr_unfilter_category_band( $block_content ) {
		remove_filter( 'get_terms_args', 'base_layr_without_default_category' );

		return $block_content;
	}
endif;
add_filter( 'render_block_core/terms-query', 'base_layr_unfilter_category_band' );

if ( ! function_exists( 'base_layr_top_category_ids' ) ) :
	/**
	 * Returns the product categories Category Grid shows: the four largest top-level ones.
	 *
	 * @since Base Layr 1.0.2
	 *
	 * @return int[] Term IDs.
	 */
	function base_layr_top_category_ids() {
		$ids = get_terms(
			array(
				'taxonomy' => 'product_cat',
				'fields'   => 'ids',
				'number'   => 4,
				'orderby'  => 'count',
				'order'    => 'DESC',
				'parent'   => 0,
				'exclude'  => base_layr_untouched_default_category_ids(),
			)
		);

		return is_wp_error( $ids ) ? array() : $ids;
	}
endif;

if ( ! function_exists( 'base_layr_category_families' ) ) :
	/**
	 * Returns the largest top-level product categories in the order of the shop,
	 * each with the categories below it.
	 *
	 * A product that is in a category and in one below it counts once.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param int $number How many to return at most.
	 * @return array[] Term IDs of each family, by the ID of its top-level category.
	 */
	function base_layr_category_families( $number ) {
		$ids = get_terms(
			array(
				'taxonomy' => 'product_cat',
				'fields'   => 'ids',
				'parent'   => 0,
				'exclude'  => base_layr_untouched_default_category_ids(),
			)
		);
		if ( is_wp_error( $ids ) ) {
			return array();
		}

		$sizes = array();
		foreach ( $ids as $id ) {
			$sizes[ $id ] = (int) get_term_meta( $id, 'product_count_product_cat', true );
		}
		arsort( $sizes );
		$largest = array_slice( $sizes, 0, $number, true );

		$families = array();
		foreach ( $ids as $id ) {
			if ( isset( $largest[ $id ] ) ) {
				$families[ $id ] = array_merge( array( $id ), get_term_children( $id, 'product_cat' ) );
			}
		}

		return $families;
	}
endif;

if ( ! function_exists( 'base_layr_show_whole_list' ) ) :
	/**
	 * Shows visitors more products than the editor in Shop Home Page, Price List
	 * and Shop Home Page, Index.
	 *
	 * The editor makes two requests for every product, also in the window Choose a
	 * pattern, so the patterns are saved with a few. Any other number is the choice
	 * of the site owner, and stays.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param array         $context    What the block gets from the blocks around it.
	 * @param array         $block      The parsed block.
	 * @param WP_Block|null $collection The block around it.
	 * @return array
	 */
	function base_layr_show_whole_list( $context, $block, $collection ) {
		if ( ! $collection || 'woocommerce/product-collection' !== $collection->name || ! isset( $context['query']['perPage'] ) ) {
			return $context;
		}

		$class_name = $collection->parsed_block['attrs']['className'] ?? '';
		if ( ! is_string( $class_name ) || ! preg_match( '/(?<!\S)base-layr-(price|index)-list(?!\S)/', $class_name, $list ) ) {
			return $context;
		}

		list( $saved, $shown ) = 'index' === $list[1] ? array( 10, 30 ) : array( 2, 100 );
		if ( $saved === $context['query']['perPage'] ) {
			$context['query']['perPage'] = $shown;
		}

		// With a stock status of its own, a list no longer follows this setting.
		if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) && isset( $context['query']['woocommerceStockStatus'] ) ) {
			$context['query']['woocommerceStockStatus'] = array_values( array_diff( (array) $context['query']['woocommerceStockStatus'], array( 'outofstock' ) ) );
		}

		add_filter( 'the_posts', 'base_layr_prime_product_pictures' );

		return $context;
	}
endif;
add_filter( 'render_block_context', 'base_layr_show_whole_list', 10, 3 );

if ( ! function_exists( 'base_layr_prime_product_pictures' ) ) :
	/**
	 * Reads the pictures of a list of products from the database at once.
	 *
	 * WooCommerce hands every product to its scripts with its pictures, also when
	 * the list shows none, and reads them one by one.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param WP_Post[] $products Products.
	 * @return WP_Post[] The same products.
	 */
	function base_layr_prime_product_pictures( $products ) {
		$pictures = array();
		foreach ( $products as $product ) {
			$gallery    = (string) get_post_meta( $product->ID, '_product_image_gallery', true );
			$pictures[] = (int) get_post_thumbnail_id( $product );
			$pictures   = array_merge( $pictures, wp_parse_id_list( $gallery ) );
		}
		_prime_post_caches( array_filter( array_unique( $pictures ) ), false );

		return $products;
	}
endif;

if ( ! function_exists( 'base_layr_end_whole_list' ) ) :
	/**
	 * Ends what base_layr_show_whole_list() started.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param string $block_content Markup of the block.
	 * @return string The same markup.
	 */
	function base_layr_end_whole_list( $block_content ) {
		remove_filter( 'the_posts', 'base_layr_prime_product_pictures' );

		return $block_content;
	}
endif;
add_filter( 'render_block_woocommerce/product-collection', 'base_layr_end_whole_list' );

if ( ! function_exists( 'base_layr_render_terms_once' ) ) :
	/**
	 * Keeps WordPress from rendering what is inside a Term Template block once
	 * more than there are terms, and throwing the result away.
	 *
	 * With a list of products inside, that doubles the time a page takes.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param array  $args Block type arguments.
	 * @param string $name Block name.
	 * @return array
	 */
	function base_layr_render_terms_once( $args, $name ) {
		if ( 'core/term-template' === $name ) {
			$args['skip_inner_blocks'] = true;
		}

		return $args;
	}
endif;
add_filter( 'register_block_type_args', 'base_layr_render_terms_once', 10, 2 );

if ( ! function_exists( 'base_layr_fill_category_grid' ) ) :
	/**
	 * Gives a category grid that was added before the first category some to show.
	 *
	 * Such a grid is saved with one Featured Category block without a category.
	 *
	 * @since Base Layr 1.0.2
	 *
	 * @param string $block_content Markup of the Group block.
	 * @param array  $block         The parsed block.
	 * @return string
	 */
	function base_layr_fill_category_grid( $block_content, $block ) {
		$class_name = isset( $block['attrs']['className'] ) && is_string( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		$cards      = $block['innerBlocks'];
		if ( ! str_contains( $class_name, 'base-layr-categories' ) || 1 !== count( $cards ) || 'woocommerce/featured-category' !== $cards[0]['blockName'] || 0 !== ( $cards[0]['attrs']['categoryId'] ?? null ) ) {
			return $block_content;
		}

		$filled = '';
		foreach ( base_layr_top_category_ids() as $id ) {
			$cards[0]['attrs']['categoryId'] = $id;
			$filled                         .= render_block( $cards[0] );
		}

		return substr_replace( $block_content, $filled, strrpos( $block_content, '</div>' ), 0 );
	}
endif;
add_filter( 'render_block_core/group', 'base_layr_fill_category_grid', 10, 2 );

if ( ! function_exists( 'base_layr_shop_has_sales' ) ) :
	/**
	 * Says whether a product that Best Sellers can list was ever sold: one in the
	 * catalog and not out of stock.
	 *
	 * @since Base Layr 1.0.1
	 *
	 * @return bool
	 */
	function base_layr_shop_has_sales() {
		$sold = new WP_Query(
			array(
				'post_type'      => 'product',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'     => 'total_sales',
						'value'   => 0,
						'compare' => '>',
						'type'    => 'NUMERIC',
					),
					array(
						'key'   => '_stock_status',
						'value' => array( 'instock', 'onbackorder' ),
					),
				),
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						'taxonomy' => 'product_visibility',
						'field'    => 'name',
						'terms'    => 'exclude-from-catalog',
						'operator' => 'NOT IN',
					),
				),
			)
		);

		return $sold->have_posts();
	}
endif;

if ( ! function_exists( 'base_layr_shop_has_reviews' ) ) :
	/**
	 * Says whether a product has an approved review.
	 *
	 * @since Base Layr 1.0.1
	 *
	 * @return bool
	 */
	function base_layr_shop_has_reviews() {
		return (bool) get_comments(
			array(
				'post_type' => 'product',
				'type'      => 'review',
				'status'    => 'approve',
				'number'    => 1,
				'fields'    => 'ids',
			)
		);
	}
endif;

if ( ! function_exists( 'base_layr_shop_section_parts' ) ) :
	/**
	 * Lists the blocks in a section, apart from the ones that only arrange others.
	 *
	 * A product collection goes by the name of its collection. What is inside a
	 * block that shows products, categories or reviews belongs to that block, but
	 * for the terms query, which prints the rest of its content without terms too.
	 * HTML outside a block is a part of its own.
	 *
	 * @since Base Layr 1.0.1
	 *
	 * @param array[] $blocks Parsed blocks.
	 * @return string[] Block names, one for each block.
	 */
	function base_layr_shop_section_parts( $blocks ) {
		$parts = array();
		foreach ( $blocks as $block ) {
			$name = (string) $block['blockName'];
			if ( in_array( $name, array( 'core/group', 'core/columns', 'core/column', 'core/buttons', 'core/terms-query' ), true ) ) {
				if ( 'core/terms-query' === $name ) {
					$parts[] = $name;
				}
				if ( '' !== trim( preg_replace( '#</?(?:div|section|article|aside|main|header|footer)\b[^>]*>#', '', $block['innerHTML'] ) ) ) {
					$parts[] = 'html';
				}
				$parts = array_merge( $parts, base_layr_shop_section_parts( $block['innerBlocks'] ) );
			} elseif ( 'woocommerce/product-collection' === $name && isset( $block['attrs']['collection'] ) && is_string( $block['attrs']['collection'] ) ) {
				$parts[] = $block['attrs']['collection'];
			} elseif ( 'core/term-template' !== $name ) {
				$parts[] = $name;
			}
		}

		return $parts;
	}
endif;

if ( ! function_exists( 'base_layr_is_shop_section_untouched' ) ) :
	/**
	 * Says whether a section holds the shop block of its pattern, and nothing that
	 * the pattern did not bring.
	 *
	 * Changed texts and removed blocks do not count.
	 *
	 * @since Base Layr 1.0.1
	 *
	 * @param array $section The parsed Group block.
	 * @return bool
	 */
	function base_layr_is_shop_section_untouched( $section ) {
		$heading_and_text   = array( 'core/heading', 'core/paragraph' );
		$heading_and_button = array( 'core/heading', 'core/button' );
		$patterns           = array(
			'woocommerce/single-product'                  => array(),
			'woocommerce/product-collection/featured'     => $heading_and_text,
			'woocommerce/product-collection/best-sellers' => $heading_and_button,
			'woocommerce/product-collection/on-sale'      => array( 'core/heading', 'core/paragraph', 'core/paragraph', 'core/button', 'core/button' ),
			'woocommerce/featured-category'               => $heading_and_button,
			'core/terms-query'                            => $heading_and_text,
			'woocommerce/all-reviews'                     => $heading_and_text,
		);
		if ( str_contains( $section['attrs']['className'], 'base-layr-letter-line' ) ) {
			// A sentence of a letter: its words, then products or categories.
			$patterns = array_fill_keys( array( 'woocommerce/product-collection/new-arrivals', 'woocommerce/product-collection/best-sellers', 'core/terms-query' ), array( 'core/paragraph' ) );
		}

		$counts      = array_count_values( base_layr_shop_section_parts( array( $section ) ) );
		$shop_blocks = array_intersect_key( $patterns, $counts );
		if ( 1 !== count( $shop_blocks ) ) {
			return false;
		}

		$brought = array_count_values( reset( $shop_blocks ) );
		foreach ( array_diff_key( $counts, $shop_blocks ) as $name => $count ) {
			if ( $count > ( $brought[ $name ] ?? 0 ) ) {
				return false;
			}
		}

		return true;
	}
endif;

if ( ! function_exists( 'base_layr_hide_empty_shop_section' ) ) :
	/**
	 * Leaves out a section of a shop pattern while the shop has nothing for it.
	 *
	 * Without a product on sale, a review or a sold product, all that is left of
	 * the section is a heading that is not true. A section with content of the site
	 * owner always shows.
	 *
	 * @since Base Layr 1.0.1
	 *
	 * @param string $block_content Markup of the Group block.
	 * @param array  $block         The parsed block.
	 * @return string The markup, or nothing.
	 */
	function base_layr_hide_empty_shop_section( $block_content, $block ) {
		$class_name = isset( $block['attrs']['className'] ) && is_string( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		if ( ! in_array( 'base-layr-shop-section', explode( ' ', $class_name ), true ) || ! base_layr_is_shop_section_untouched( $block ) ) {
			return $block_content;
		}

		if ( str_contains( $block_content, 'data-block-name="woocommerce/all-reviews"' ) ) {
			$has_something = base_layr_shop_has_reviews();
		} elseif ( str_contains( $block_content, 'data-collection="woocommerce/product-collection/best-sellers"' ) ) {
			$has_something = base_layr_shop_has_sales();
		} else {
			$has_something = 1 === preg_match( '#data-block-name="woocommerce/(single-product|product-collection|featured-category)"|class="wp-block-term term-#', $block_content );
		}

		return $has_something ? $block_content : '';
	}
endif;
add_filter( 'render_block_core/group', 'base_layr_hide_empty_shop_section', 10, 2 );

if ( ! function_exists( 'base_layr_small_picture' ) ) :
	/**
	 * Leaves a small picture beside the name of its product to the eye.
	 *
	 * Read aloud it would come between the words of a sentence, or say the name
	 * twice. A product without a picture gets none: a gray square says nothing there.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param string $block_content Markup of the Product Image block.
	 * @param array  $block         The parsed block.
	 * @return string
	 */
	function base_layr_small_picture( $block_content, $block ) {
		$class_name = isset( $block['attrs']['className'] ) && is_string( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		if ( ! str_contains( $class_name, 'base-layr-small-picture' ) ) {
			return $block_content;
		}

		$picture = new WP_HTML_Tag_Processor( $block_content );
		if ( ! $picture->next_tag( 'img' ) ) {
			return $block_content;
		}
		if ( $picture->has_class( 'woocommerce-placeholder' ) ) {
			return preg_replace( '/<img\b[^>]*>/', '', $block_content, 1 );
		}
		$picture->set_attribute( 'alt', '' );

		return $picture->get_updated_html();
	}
endif;
add_filter( 'render_block_woocommerce/product-image', 'base_layr_small_picture', 10, 2 );

if ( ! function_exists( 'base_layr_is_product_list_filtered' ) ) :
	/**
	 * Says whether the visitor has set a product filter.
	 *
	 * @since Base Layr 1.0.2
	 *
	 * @return bool
	 */
	function base_layr_is_product_list_filtered() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only looks at which parameters the address has.
		return (bool) preg_grep( '/^(min_price|max_price|rating_filter|categories|tags|brands|filter_.+)$/', array_keys( $_GET ) );
	}
endif;

if ( ! function_exists( 'base_layr_register_shop_pattern_category' ) ) :
	/**
	 * Registers the pattern category of the shop patterns.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @return void
	 */
	function base_layr_register_shop_pattern_category() {
		register_block_pattern_category(
			'base-layr-shop',
			array(
				'label'       => _x( 'Base Layr Shop', 'Block pattern category', 'base-layr' ),
				'description' => __( 'Sections for a store, filled with its own products, categories and reviews.', 'base-layr' ),
			)
		);
	}
endif;
add_action( 'init', 'base_layr_register_shop_pattern_category' );
