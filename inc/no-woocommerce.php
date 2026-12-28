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

if ( ! function_exists( 'base_layr_is_shop_list' ) ) :
	/**
	 * Says whether a block shows products, categories or reviews of the shop.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function base_layr_is_shop_list( $block ) {
		if ( 'core/terms-query' === $block['blockName'] ) {
			return ! taxonomy_exists( $block['attrs']['termQuery']['taxonomy'] ?? 'category' );
		}

		return in_array( $block['blockName'], array( 'woocommerce/product-collection', 'woocommerce/single-product', 'woocommerce/featured-category', 'woocommerce/all-reviews' ), true );
	}
endif;

if ( ! function_exists( 'base_layr_has_shop_list' ) ) :
	/**
	 * Says whether one of the blocks, or a block inside them, is such a list.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param array[] $blocks Parsed blocks.
	 * @return bool
	 */
	function base_layr_has_shop_list( $blocks ) {
		foreach ( $blocks as $block ) {
			if ( base_layr_is_shop_list( $block ) || base_layr_has_shop_list( $block['innerBlocks'] ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'base_layr_only_leads_to_shop' ) ) :
	/**
	 * Says whether a block holds one button, to the shop page, and besides it a
	 * heading at most.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function base_layr_only_leads_to_shop( $block ) {
		$parts = array_count_values( base_layr_shop_section_parts( array( $block ) ) );
		if ( 1 !== ( $parts['core/button'] ?? 0 ) || ( $parts['core/heading'] ?? 0 ) > 1 || array_diff_key( $parts, array_flip( array( 'core/button', 'core/heading' ) ) ) ) {
			return false;
		}

		$path = static function ( $url ) {
			return untrailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) ) . '?' . wp_parse_url( $url, PHP_URL_QUERY );
		};
		$page = (int) get_option( 'woocommerce_shop_page_id' );
		$shop = $page > 0 ? get_permalink( $page ) : false;
		$link = new WP_HTML_Tag_Processor( serialize_block( $block ) );

		return $link->next_tag( 'a' ) && $path( (string) $link->get_attribute( 'href' ) ) === $path( $shop ? $shop : home_url( '/' ) );
	}
endif;

if ( ! function_exists( 'base_layr_mark_words_about_shop' ) ) :
	/**
	 * Marks what the theme says about a list that does not show: the heading with
	 * a button to the shop, that button alone, and the start of a sentence in a
	 * letter. In the words of the site owner they stay.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param array         $block  The parsed block.
	 * @param array         $source The block before any change.
	 * @param WP_Block|null $around The block around it.
	 * @return array
	 */
	function base_layr_mark_words_about_shop( $block, $source, $around ) {
		if ( ! $around || ! in_array( $block['blockName'], array( 'core/group', 'core/buttons', 'core/paragraph' ), true ) ) {
			return $block;
		}

		$classes = static function ( $parsed ) {
			$class_name = $parsed['attrs']['className'] ?? '';
			return is_string( $class_name ) ? explode( ' ', $class_name ) : array();
		};
		if ( 'core/paragraph' === $block['blockName'] ) {
			$starts   = array( 'The latest to come in:', __( 'The latest to come in:', 'base-layr' ), 'What people buy most:', __( 'What people buy most:', 'base-layr' ), 'Only looking? Start with', __( 'Only looking? Start with', 'base-layr' ) );
			$is_about = in_array( 'base-layr-letter-line', $classes( $around->parsed_block ), true ) && in_array( trim( html_entity_decode( wp_strip_all_tags( $block['innerHTML'] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ), $starts, true );
		} else {
			$is_about = array_intersect( array( 'base-layr-shop-heading', 'base-layr-shop-link' ), $classes( $block ) ) && base_layr_only_leads_to_shop( $block );
		}
		if ( $is_about && base_layr_has_shop_list( $around->parsed_block['innerBlocks'] ) ) {
			$block['attrs']['baseLayrLeaveOut'] = true;
		}

		return $block;
	}
endif;
add_filter( 'render_block_data', 'base_layr_mark_words_about_shop', 10, 3 );

if ( ! function_exists( 'base_layr_hide_shop_content' ) ) :
	/**
	 * Leaves the lists of the shop, and what the theme says about them, out of
	 * saved pages.
	 *
	 * Without WooCommerce, WordPress prints what is inside a list once, with the
	 * page in the place of the product: its title under "What people buy most". The
	 * main heading stays, because the page may have no other. So does a section
	 * that the site owner changed, without its lists.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param string $block_content Markup of the block.
	 * @param array  $block         The parsed block.
	 * @return string The markup, the main heading in its section, or nothing.
	 */
	function base_layr_hide_shop_content( $block_content, $block ) {
		$is_list    = base_layr_is_shop_list( $block );
		$class_name = isset( $block['attrs']['className'] ) && is_string( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
		$is_section = 'core/group' === $block['blockName'] && in_array( 'base-layr-shop-section', explode( ' ', $class_name ), true );
		$list       = array( 'woocommerce/product-collection' => array( 'core/heading', 'core/button' ) );
		if ( ! $is_list && empty( $block['attrs']['baseLayrLeaveOut'] ) && ! ( $is_section && base_layr_is_shop_section_untouched( $block, $list ) ) ) {
			return $block_content;
		}

		$title = preg_match( '#<h1\b.*?</h1>#s', $block_content, $heading ) ? $heading[0] : '';
		if ( $is_list ) {
			return 'woocommerce/single-product' === $block['blockName'] ? $title : '';
		}

		return $title && preg_match( '#^\s*(<(\w+)\b[^>]*>)#', $block_content, $wrapper ) ? $wrapper[1] . $title . "</$wrapper[2]>" : '';
	}
endif;
add_filter( 'render_block', 'base_layr_hide_shop_content', 10, 2 );
