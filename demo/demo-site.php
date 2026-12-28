<?php
/**
 * Plugin Name: Base Layr Demo Site
 * Description: Demo only. No page asks Gravatar for a picture, and WooCommerce does not scale the demo images when a page asks for another size.
 *
 * @package Base_Layr
 */

add_filter(
	'get_avatar_data',
	static function ( $args ) {
		if ( ! empty( $args['url'] ) && str_contains( $args['url'], 'gravatar.com' ) ) {
			$args['url'] = content_url( 'themes/base-layr/demo/media/avatars/visitor.svg' );
		}
		return $args;
	},
	100
);

add_filter( 'woocommerce_resize_images', '__return_false' );
add_filter( 'woocommerce_background_image_regeneration', '__return_false' );
