<?php
/**
 * Keeps the shop parts of the theme out of sight while WooCommerce is not active.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

if ( ! function_exists( 'base_layr_unregister_shop_patterns' ) ) :
	/**
	 * Unregisters the shop patterns, which are made of blocks WooCommerce provides.
	 *
	 * WordPress keeps the list of a theme's pattern files in a cache that does not
	 * know about plugins, so the patterns are taken out after it registers them.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @return void
	 */
	function base_layr_unregister_shop_patterns() {
		$registry = WP_Block_Patterns_Registry::get_instance();
		foreach ( glob( get_parent_theme_file_path( 'patterns/shop-*.php' ) ) as $file ) {
			$slug = 'base-layr/' . basename( $file, '.php' );
			if ( $registry->is_registered( $slug ) ) {
				$registry->unregister( $slug );
			}
		}
	}
endif;
add_action( 'init', 'base_layr_unregister_shop_patterns', 11 );

if ( ! function_exists( 'base_layr_hide_shop_templates' ) ) :
	/**
	 * Leaves the shop templates and template parts out of the Site Editor and of
	 * the template hierarchy, so a page called Cart is an ordinary page.
	 *
	 * Templates the site owner has created or edited are kept.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @param WP_Block_Template[] $templates Templates or template parts.
	 * @return WP_Block_Template[]
	 */
	function base_layr_hide_shop_templates( $templates ) {
		$shop = array(
			'archive-product',
			'checkout-header',
			'coming-soon',
			'mini-cart',
			'order-confirmation',
			'page-cart',
			'page-checkout',
			'page-my-account',
			'product-search-results',
			'single-product',
			'taxonomy-product_attribute',
			'taxonomy-product_brand',
			'taxonomy-product_cat',
			'taxonomy-product_tag',
		);

		return array_values(
			array_filter(
				$templates,
				static function ( $template ) use ( $shop ) {
					return 'theme' !== $template->source || ! in_array( $template->slug, $shop, true );
				}
			)
		);
	}
endif;
add_filter( 'get_block_templates', 'base_layr_hide_shop_templates' );

if ( ! function_exists( 'base_layr_hide_shop_content' ) ) :
	/**
	 * Leaves the lists of products and categories, their headings and the shop
	 * sections out of saved pages.
	 *
	 * Without WooCommerce, WordPress prints what is inside them once, with the page
	 * in the place of the product: its title under "What people buy most". The main
	 * heading of a section stays, because the page may have no other.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param string $block_content Markup of the block.
	 * @param array  $block         The parsed block.
	 * @return string The markup, the main heading in its section, or nothing.
	 */
	function base_layr_hide_shop_content( $block_content, $block ) {
		if ( 'woocommerce/product-collection' === $block['blockName'] ) {
			return '';
		}
		if ( 'core/terms-query' === $block['blockName'] ) {
			return 'product_cat' === ( $block['attrs']['termQuery']['taxonomy'] ?? '' ) ? '' : $block_content;
		}

		$class_name = isset( $block['attrs']['className'] ) && is_string( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		if ( 'core/group' !== $block['blockName'] || ! array_intersect( array( 'base-layr-shop-section', 'base-layr-shop-heading' ), explode( ' ', $class_name ) ) ) {
			return $block_content;
		}

		return preg_match( '#^\s*(<(\w+)\b[^>]*>).*?(<h1\b.*?</h1>)#s', $block_content, $parts ) ? $parts[1] . $parts[3] . "</$parts[2]>" : '';
	}
endif;
add_filter( 'render_block', 'base_layr_hide_shop_content', 10, 2 );
