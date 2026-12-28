<?php
/**
 * What seed.php and seed-shop.php share: finding what they made before, and
 * adding images.
 *
 * @package Base_Layr
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

const BASE_LAYR_DEMO_META = '_base_layr_demo_key';

/**
 * Creates or updates a post identified by a demo key.
 *
 * @param string $key  Demo key.
 * @param array  $args Arguments for wp_insert_post().
 * @return int Post ID.
 */
function base_layr_demo_post( $key, $args ) {
	$args['ID']          = base_layr_demo_find( $args['post_type'], $key );
	$args['post_status'] = isset( $args['post_status'] ) ? $args['post_status'] : 'publish';

	if ( isset( $args['post_date'] ) ) {
		$args['post_date_gmt'] = get_gmt_from_date( $args['post_date'] );
		$args['edit_date']     = true;
	}

	$id = wp_insert_post( wp_slash( $args ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $key . ': ' . $id->get_error_message() );
	}
	update_post_meta( $id, BASE_LAYR_DEMO_META, $key );

	return $id;
}

/**
 * Moves a date of the demo content forward by whole weeks, so that the content
 * stays recent and every date keeps its weekday.
 *
 * @param string $date Date as written in the content, 'Y-m-d H:i:s'.
 * @return string
 */
function base_layr_demo_date( $date ) {
	// The day after the newest date written in the content, so that nothing lands in the future.
	$newest = new DateTimeImmutable( '2026-12-17', wp_timezone() );
	$today  = new DateTimeImmutable( 'today', wp_timezone() );
	$weeks  = max( 0, intdiv( (int) $newest->diff( $today )->format( '%r%a' ), 7 ) );

	return ( new DateTimeImmutable( $date, wp_timezone() ) )->modify( "+{$weeks} weeks" )->format( 'Y-m-d H:i:s' );
}

/**
 * Returns the blocks of a pattern of the theme, with texts replaced.
 *
 * @param string $name    Pattern name without the theme's prefix.
 * @param array  $replace Texts of the pattern, and what the demo says instead.
 * @return string Block markup.
 */
function base_layr_demo_pattern( $name, $replace = array() ) {
	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'base-layr/' . $name );
	if ( ! $pattern ) {
		WP_CLI::error( 'Missing pattern: ' . $name );
	}

	$content = trim( $pattern['content'] );
	foreach ( array_keys( $replace ) as $text ) {
		if ( ! str_contains( $content, $text ) ) {
			WP_CLI::warning( $name . ' no longer says: ' . $text );
		}
	}
	$content = strtr( $content, $replace );

	if ( preg_match( '/\[[^\]]*\]/', preg_replace( '/<!--.*?-->/s', '', $content ), $left ) ) {
		WP_CLI::warning( $name . ' still has a placeholder: ' . $left[0] );
	}

	return $content;
}

/**
 * Says whether seed-shop.php has run and the shop is still there.
 *
 * @return bool
 */
function base_layr_demo_has_shop() {
	// The shop seed leaves its terms page behind, which tells a seeded shop from a bare WooCommerce.
	return class_exists( 'WooCommerce' )
		&& base_layr_demo_find( 'page', 'page-shop-terms' )
		&& 'publish' === get_post_status( wc_get_page_id( 'shop' ) );
}

/**
 * Builds the menu block of a page, with the pages below it.
 *
 * @param string $label    Label.
 * @param int    $page_id  Page ID.
 * @param array  $children Menu blocks of the submenu.
 * @return string
 */
function base_layr_demo_menu_item( $label, $page_id, $children = array() ) {
	$name  = $children ? 'navigation-submenu' : 'navigation-link';
	$attrs = wp_json_encode(
		array(
			'label' => $label,
			'type'  => 'page',
			'id'    => $page_id,
			'url'   => get_permalink( $page_id ),
			'kind'  => 'post-type',
		),
		JSON_UNESCAPED_SLASHES
	);

	if ( ! $children ) {
		return "<!-- wp:{$name} {$attrs} /-->";
	}

	return "<!-- wp:{$name} {$attrs} -->\n" . implode( "\n", $children ) . "\n<!-- /wp:{$name} -->";
}

/**
 * Writes the menu, for the site with or without its shop.
 *
 * @return int Menu post ID.
 */
function base_layr_demo_navigation() {
	$data = require __DIR__ . '/content/data.php';
	$shop = require __DIR__ . '/content/shop/data.php';

	$links = array();
	foreach ( $data['menu'] as $slug => $children ) {
		if ( 'contact' === $slug && base_layr_demo_has_shop() ) {
			$submenu = array();
			foreach ( $shop['pages'] as $key => $page ) {
				$submenu[] = base_layr_demo_menu_item( $page['title'], base_layr_demo_find( 'page', 'page-' . $key ) );
			}
			$links[] = base_layr_demo_menu_item( 'Shop', wc_get_page_id( 'shop' ), $submenu );
		}

		$submenu = array();
		foreach ( $children as $child ) {
			$submenu[] = base_layr_demo_menu_item( $data['pages'][ $child ], base_layr_demo_find( 'page', 'page-' . $child ) );
		}
		$links[] = base_layr_demo_menu_item( $data['pages'][ $slug ], base_layr_demo_find( 'page', 'page-' . $slug ), $submenu );
	}

	return base_layr_demo_post(
		'menu-primary',
		array(
			'post_type'    => 'wp_navigation',
			'post_title'   => 'Primary',
			'post_name'    => 'primary',
			'post_content' => implode( "\n", $links ),
		)
	);
}

/**
 * Finds a post the demo seeds created.
 *
 * @param string $type Post type.
 * @param string $key  Demo key.
 * @return int Post ID, or 0.
 */
function base_layr_demo_find( $type, $key ) {
	$found = get_posts(
		array(
			'post_type'        => $type,
			'post_status'      => 'any',
			'meta_key'         => BASE_LAYR_DEMO_META,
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
 * @param string $name  File name without extension.
 * @param string $title Attachment title.
 * @return int Attachment ID.
 */
function base_layr_demo_image( $name, $title ) {
	$source = __DIR__ . '/media/' . $name . '.jpg';
	if ( ! is_readable( $source ) ) {
		WP_CLI::error( 'Missing image: ' . $source );
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';

	$id   = base_layr_demo_find( 'attachment', 'image-' . $name );
	$hash = md5_file( $source );

	if ( $id ) {
		$file = get_attached_file( $id );
		wp_update_post(
			array(
				'ID'         => $id,
				'post_title' => $title,
			)
		);
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
		if ( get_post_meta( $id, '_base_layr_demo_hash', true ) === $hash && file_exists( $file ) ) {
			return $id;
		}
		wp_mkdir_p( dirname( $file ) );
		copy( $source, $file );
	} else {
		$upload = wp_upload_bits( 'base-layr-' . basename( $name ) . '.jpg', null, file_get_contents( $source ) );
		if ( $upload['error'] ) {
			WP_CLI::error( $upload['error'] );
		}
		$file = $upload['file'];
		$id   = wp_insert_attachment(
			array(
				'post_title'     => $title,
				'post_mime_type' => 'image/jpeg',
				'post_status'    => 'inherit',
			),
			$file,
			0,
			true
		);
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id->get_error_message() );
		}
		update_post_meta( $id, BASE_LAYR_DEMO_META, 'image-' . $name );
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
	}

	// Scaling is the slowest part of the seed in Playground, and these images are small enough to load as they are.
	add_filter( 'intermediate_image_sizes_advanced', '__return_empty_array' );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file ) );
	remove_filter( 'intermediate_image_sizes_advanced', '__return_empty_array' );
	update_post_meta( $id, '_base_layr_demo_hash', $hash );

	return $id;
}
