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

	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file ) );
	update_post_meta( $id, '_base_layr_demo_hash', $hash );

	return $id;
}
