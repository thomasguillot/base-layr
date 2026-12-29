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

if ( ! function_exists( 'base_layr_shows_something' ) ) :
	/**
	 * Says whether markup has words, a picture or something else to look at or use.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param string $markup Markup.
	 * @return bool
	 */
	function base_layr_shows_something( $markup ) {
		return 1 === preg_match( '#<(?:img|svg|video|audio|iframe|embed|object|canvas|input|select|textarea)\b|<[^>]*\bstyle="[^"]*\burl\(#i', $markup )
			|| '' !== trim( html_entity_decode( wp_strip_all_tags( $markup ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ), " \n\r\t\v\0\u{A0}" );
	}
endif;

if ( ! function_exists( 'base_layr_shop_list_mode' ) ) :
	/**
	 * Remembers that the blocks being rendered are inside a list of the shop.
	 *
	 * A synced or registered pattern renders its blocks on its own, so the blocks
	 * around it cannot say so.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array|null $mode What to remember, nothing in an empty array. Null only asks.
	 * @return array What it was before.
	 */
	function base_layr_shop_list_mode( $mode = null ) {
		static $current = array();

		$before = $current;
		if ( null !== $mode ) {
			$current = $mode;
		}

		return $before;
	}
endif;

if ( ! function_exists( 'base_layr_render_in_mode' ) ) :
	/**
	 * Renders blocks as the inside of a list of the shop, or as anything else.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array[] $blocks Parsed blocks.
	 * @param array   $mode   See base_layr_own_words_in_list(). An empty array is outside of a list.
	 * @return string
	 */
	function base_layr_render_in_mode( $blocks, $mode ) {
		$before = base_layr_shop_list_mode( $mode );
		$markup = implode( '', array_map( 'render_block', $blocks ) );
		base_layr_shop_list_mode( $before );

		return $markup;
	}
endif;

if ( ! function_exists( 'base_layr_own_words_in_list' ) ) :
	/**
	 * Renders what the site owner put into a list of the shop beside the products.
	 *
	 * The words that the theme wrote in it stay as long as something else does.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $block The parsed block.
	 * @param bool  $ours  Whether it is in a section of the theme.
	 * @return string Markup, only the main heading, or nothing.
	 */
	function base_layr_own_words_in_list( $block, $ours ) {
		if ( ! $block['innerBlocks'] ) {
			return base_layr_shows_something( $block['innerHTML'] ) ? $block['innerHTML'] : '';
		}

		$mode  = array(
			'ours'       => $ours,
			'has_title'  => 'woocommerce/single-product' === $block['blockName'],
			'leaves_out' => $ours,
		);
		$own   = base_layr_render_in_mode( $block['innerBlocks'], $mode );
		$title = preg_match( '#<h1 data-base-layr-title\b.*?</h1>#s', $own, $heading ) ? $heading[0] : '';
		if ( ! base_layr_shows_something( str_replace( $title, '', $own ) ) ) {
			return $title;
		}

		return $ours ? base_layr_render_in_mode( $block['innerBlocks'], array( 'leaves_out' => false ) + $mode ) : $own;
	}
endif;

if ( ! function_exists( 'base_layr_mark_shop_section' ) ) :
	/**
	 * Marks the blocks in a section of the theme.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array         $block  The parsed block.
	 * @param array         $source The block before any change.
	 * @param WP_Block|null $around The block around it.
	 * @return array
	 */
	function base_layr_mark_shop_section( $block, $source, $around ) {
		if ( base_layr_is_shop_section( $block ) || ! empty( $around->parsed_block['attrs']['baseLayrShopSection'] ) ) {
			$block['attrs']['baseLayrShopSection'] = true;
		}

		return $block;
	}
endif;

if ( ! function_exists( 'base_layr_is_shop_section' ) ) :
	/**
	 * Says whether a block is a section of a shop pattern that needs the shop.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function base_layr_is_shop_section( $block ) {
		$class_name = $block['attrs']['className'] ?? '';

		return 'core/group' === $block['blockName'] && is_string( $class_name ) && in_array( 'base-layr-shop-section', explode( ' ', $class_name ), true );
	}
endif;
add_filter( 'render_block_data', 'base_layr_mark_shop_section', 10, 3 );

if ( ! function_exists( 'base_layr_render_shop_list' ) ) :
	/**
	 * Renders a list of the shop without its products, and leaves out the blocks in
	 * it that print a product.
	 *
	 * Without WooCommerce, WordPress prints what is inside a list once, with the
	 * page in the place of the product: its title under "What people buy most". When
	 * in doubt a block stays. A Query Loop shows posts, so all of it does.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param string|null   $markup Markup, when another filter made it already.
	 * @param array         $block  The parsed block.
	 * @param WP_Block|null $around The block around it.
	 * @return string|null Markup, or null for a block that WordPress renders.
	 */
	function base_layr_render_shop_list( $markup, $block, $around = null ) {
		if ( null !== $markup ) {
			return $markup;
		}

		$mode = base_layr_shop_list_mode();
		$name = (string) $block['blockName'];
		if ( base_layr_is_shop_list( $block ) ) {
			return base_layr_own_words_in_list( $block, ! empty( $mode['ours'] ) || ! empty( $around->parsed_block['attrs']['baseLayrShopSection'] ) );
		}
		if ( ! $mode ) {
			return null;
		}

		switch ( $name ) {
			case 'core/query':
				return base_layr_render_in_mode( array( $block ), array() );
			case 'core/post-template':
			case 'core/term-template':
				return base_layr_render_in_mode( $block['innerBlocks'], $mode );
			case 'core/post-title':
				return $mode['has_title'] && 1 === ( $block['attrs']['level'] ?? 2 ) ? null : '';
			case 'core/paragraph':
				$theirs = array( 'The one to start with', __( 'The one to start with', 'base-layr' ) );
				$text   = trim( html_entity_decode( wp_strip_all_tags( $block['innerHTML'] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
				return $mode['leaves_out'] && empty( $block['attrs']['metadata']['bindings'] ) && in_array( $text, $theirs, true ) ? '' : null;
			// Shows only when there is no product.
			case 'woocommerce/product-collection-no-results':
				return '';
		}
		if ( str_starts_with( $name, 'woocommerce/' ) ) {
			return $block['innerBlocks'] || base_layr_shows_something( $block['innerHTML'] ) ? null : '';
		}

		return preg_match( '#^core/(?:post-|term-|query-|comment|read-more$)#', $name ) ? '' : null;
	}
endif;
add_filter( 'pre_render_block', 'base_layr_render_shop_list', 10, 3 );

if ( ! function_exists( 'base_layr_tidy_shop_list' ) ) :
	/**
	 * Drops the boxes in a list of the shop that have nothing left, and marks the
	 * title of the page that stands in for the name of the product.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param string $block_content Markup of the block.
	 * @param array  $block         The parsed block.
	 * @return string
	 */
	function base_layr_tidy_shop_list( $block_content, $block ) {
		if ( ! base_layr_shop_list_mode() ) {
			return $block_content;
		}
		if ( 'core/post-title' === $block['blockName'] ) {
			return preg_replace( '#<h1\b#', '<h1 data-base-layr-title', $block_content, 1 );
		}

		return $block['innerBlocks'] && ! base_layr_shows_something( $block_content ) ? '' : $block_content;
	}
endif;
add_filter( 'render_block', 'base_layr_tidy_shop_list', 10, 2 );

if ( ! function_exists( 'base_layr_one_main_heading' ) ) :
	/**
	 * Takes out the titles that base_layr_tidy_shop_list() marked when there is
	 * another main heading, and all but one of them when there is none.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param string $markup Markup of the content, or of a Group block.
	 * @return string
	 */
	function base_layr_one_main_heading( $markup ) {
		$is_content = doing_filter( 'the_content' );
		if ( ! str_contains( $markup, '<h1 data-base-layr-title' ) || ( ! $is_content && ! preg_match( '#^\s*<main\b#', $markup ) ) ) {
			return $markup;
		}

		$is_needed = preg_match_all( '#<h1\b#', $markup ) === substr_count( $markup, '<h1 data-base-layr-title' );
		$markup    = preg_replace_callback(
			'#(?:<(\w+)\b[^>]*\bbase-layr-shop-section\b[^>]*>\s*)?<h1 data-base-layr-title\b(?:(?!</h1>).)*+</h1>(?(1)\s*</\1>)#s',
			static function ( $title ) use ( &$is_needed ) {
				$kept      = $is_needed ? $title[0] : '';
				$is_needed = false;
				return $kept;
			},
			$markup
		);

		return $is_content ? $markup : str_replace( '<h1 data-base-layr-title', '<h1', $markup );
	}
endif;
add_filter( 'the_content', 'base_layr_one_main_heading', 20 );
add_filter( 'render_block_core/group', 'base_layr_one_main_heading', 11 );

if ( ! function_exists( 'base_layr_has_own_words_in_list' ) ) :
	/**
	 * Says whether the site owner put something into one of the lists in a section
	 * of the theme.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array[] $blocks Parsed blocks.
	 * @return bool
	 */
	function base_layr_has_own_words_in_list( $blocks ) {
		foreach ( $blocks as $block ) {
			$has = base_layr_is_shop_list( $block )
				? base_layr_shows_something( preg_replace( '#<h1 data-base-layr-title\b.*?</h1>#s', '', base_layr_own_words_in_list( $block, true ) ) )
				: base_layr_has_own_words_in_list( $block['innerBlocks'] );
			if ( $has ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'base_layr_hide_shop_content' ) ) :
	/**
	 * Leaves the sections of the theme about the shop, and what the theme says
	 * about a list of it, out of saved pages.
	 *
	 * The main heading stays, because the page may have no other. So does a section
	 * that the site owner changed. A box that held nothing but a list goes with it.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param string $block_content Markup of the block.
	 * @param array  $block         The parsed block.
	 * @return string The markup, the main heading in its section, or nothing.
	 */
	function base_layr_hide_shop_content( $block_content, $block ) {
		$list = array( 'woocommerce/product-collection' => array( 'core/heading', 'core/button' ) );
		if ( ! empty( $block['attrs']['baseLayrLeaveOut'] ) || ( base_layr_is_shop_section( $block ) && base_layr_is_shop_section_untouched( $block, $list ) && ! base_layr_has_own_words_in_list( $block['innerBlocks'] ) ) ) {
			$title = preg_match( '#<h1\b.*?</h1>#s', $block_content, $heading ) ? $heading[0] : '';
			return $title && preg_match( '#^\s*(<(\w+)\b[^>]*>)#', $block_content, $wrapper ) ? $wrapper[1] . $title . "</$wrapper[2]>" : '';
		}

		$is_box = in_array( $block['blockName'], array( 'core/group', 'core/columns', 'core/column' ), true );

		return $is_box && base_layr_has_shop_list( $block['innerBlocks'] ) && ! base_layr_shows_something( $block_content ) ? '' : $block_content;
	}
endif;
add_filter( 'render_block', 'base_layr_hide_shop_content', 10, 2 );
