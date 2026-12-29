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

if ( ! function_exists( 'base_layr_shop_words' ) ) :
	/**
	 * Returns the texts that a part of the theme has when it is inserted.
	 *
	 * The patterns cannot be read here, because their PHP calls WooCommerce. Pages
	 * have the texts of an earlier version saved, so those are here too.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $block The parsed block.
	 * @return string[] Texts in English and in the language of the site, or none for a block that is not such a part.
	 */
	function base_layr_shop_words( $block ) {
		if ( base_layr_block_has_class( $block, 'base-layr-product-main' ) ) {
			$words = array( 'The one to start with' => __( 'The one to start with', 'base-layr' ) );
		} elseif ( base_layr_is_shop_section( $block ) ) {
			$words = array(
				'What people buy most'             => __( 'What people buy most', 'base-layr' ),
				'See all products'                 => __( 'See all products', 'base-layr' ),
				'See everything'                   => __( 'See everything', 'base-layr' ),
				'Find your way around'             => __( 'Find your way around', 'base-layr' ),
				'Shop by category'                 => __( 'Shop by category', 'base-layr' ),
				'Start with what you need it for.' => __( 'Start with what you need it for.', 'base-layr' ),
				'Picked by us'                     => __( 'Picked by us', 'base-layr' ),
				'The things we would buy first.'   => __( 'The things we would buy first.', 'base-layr' ),
				'New in the shop'                  => __( 'New in the shop', 'base-layr' ),
				'From the shop'                    => __( 'From the shop', 'base-layr' ),
				'What customers say'               => __( 'What customers say', 'base-layr' ),
				'The latest reviews, straight from the product pages.' => __( 'The latest reviews, straight from the product pages.', 'base-layr' ),
				'On sale'                          => __( 'On sale', 'base-layr' ),
				'Some prices are down'             => __( 'Some prices are down', 'base-layr' ),
				'The price you see is already the lower one. No code to remember.' => __( 'The price you see is already the lower one. No code to remember.', 'base-layr' ),
				'Shop the sale'                    => __( 'Shop the sale', 'base-layr' ),
				'How returns work'                 => __( 'How returns work', 'base-layr' ),
				'The latest to come in:'           => __( 'The latest to come in:', 'base-layr' ),
				'What people buy most:'            => __( 'What people buy most:', 'base-layr' ),
				'Only looking? Start with'         => __( 'Only looking? Start with', 'base-layr' ),
				'Everything else'                  => __( 'Everything else', 'base-layr' ),
				'Products'                         => __( 'Products', 'base-layr' ),
			);
		} else {
			return array();
		}

		return array_merge( array_keys( $words ), array_values( $words ) );
	}
endif;

if ( ! function_exists( 'base_layr_is_shop_section' ) ) :
	/**
	 * Says whether a block is a section of a shop pattern.
	 *
	 * New Arrivals and every section of the first version have no class of their
	 * own. They hold a heading or a button of the theme right beside the products.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function base_layr_is_shop_section( $block ) {
		if ( 'core/group' !== $block['blockName'] ) {
			return false;
		}
		if ( base_layr_block_has_class( $block, 'base-layr-shop-section' ) ) {
			return true;
		}

		foreach ( $block['innerBlocks'] as $inner_block ) {
			if ( base_layr_block_has_class( $inner_block, 'base-layr-shop-heading' ) || base_layr_block_has_class( $inner_block, 'base-layr-shop-link' ) ) {
				return base_layr_has_shop_list( $block['innerBlocks'] );
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'base_layr_has_shop_list' ) ) :
	/**
	 * Says whether one of the blocks, or a block inside them, is a list of the shop.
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
			$taxonomy = $block['attrs']['termQuery']['taxonomy'] ?? 'category';
			return is_string( $taxonomy ) && ! taxonomy_exists( $taxonomy );
		}

		return in_array( $block['blockName'], array( 'woocommerce/product-collection', 'woocommerce/single-product', 'woocommerce/featured-category', 'woocommerce/all-reviews' ), true );
	}
endif;

if ( ! function_exists( 'base_layr_chooses_content' ) ) :
	/**
	 * Says whether a block shows posts or terms that it finds itself, so that nothing in it is about a product.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function base_layr_chooses_content( $block ) {
		return in_array( $block['blockName'], array( 'core/query', 'core/terms-query' ), true ) && ! base_layr_is_shop_list( $block );
	}
endif;

if ( ! function_exists( 'base_layr_has_content_in_attributes' ) ) :
	/**
	 * Says whether a block has content that is not in its saved markup.
	 *
	 * A color or a gradient is none.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function base_layr_has_content_in_attributes( $block ) {
		$attributes = $block['attrs'];
		$picture    = $attributes['style']['background']['backgroundImage'] ?? '';
		if ( is_array( $picture ) ) {
			$picture = $picture['url'] ?? '';
		}

		return ! empty( $attributes['metadata']['bindings'] )
			|| ! empty( $attributes['label'] )
			|| ! empty( $attributes['title'] )
			|| ! empty( $attributes['caption'] )
			|| ( is_string( $picture ) && ! preg_match( '#^\s*(?:none\s*)?$|gradient\(#', $picture ) );
	}
endif;

if ( ! function_exists( 'base_layr_text_of_block' ) ) :
	/**
	 * Reads the text that a block has saved outside of the blocks in it.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $block The parsed block.
	 * @return string|null The text, or null when a picture or other media is there, or a text from elsewhere.
	 */
	function base_layr_text_of_block( $block ) {
		if ( base_layr_has_content_in_attributes( $block ) || preg_match( '#<(?:img|svg|picture|video|audio|iframe|embed|object|canvas|math)\b|background-image:|\saria-label=#i', $block['innerHTML'] ) ) {
			return null;
		}

		return trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $block['innerHTML'] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
	}
endif;

if ( ! function_exists( 'base_layr_is_blank' ) ) :
	/**
	 * Says whether a block is only space, a line, or a text or box without content.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function base_layr_is_blank( $block ) {
		return in_array( $block['blockName'], array( 'core/separator', 'core/spacer' ), true )
			|| ( in_array( $block['blockName'], array( 'core/heading', 'core/paragraph', 'core/button', 'core/buttons', 'core/group', 'core/columns', 'core/column' ), true ) && '' === base_layr_text_of_block( $block ) && ! array_filter( $block['innerBlocks'], static fn( $inner_block ) => ! base_layr_is_blank( $inner_block ) ) );
	}
endif;

if ( ! function_exists( 'base_layr_prints_product' ) ) :
	/**
	 * Says whether a block in a list shows something of the product.
	 *
	 * Without WooCommerce it shows the same of the page.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function base_layr_prints_product( $block ) {
		if ( preg_match( '#^core/(?:post-|term-|query-|comments?(?:-|$)|read-more$)#', (string) $block['blockName'] ) || ( 'core/avatar' === $block['blockName'] && empty( $block['attrs']['userId'] ) ) ) {
			return true;
		}

		$bindings = $block['attrs']['metadata']['bindings'] ?? array();
		$shown    = 'core/image' === $block['blockName'] ? array( 'id', 'url' ) : array( 'content', 'text' );
		foreach ( is_array( $bindings ) ? array_intersect_key( $bindings, array_flip( $shown ) ) : array() as $binding ) {
			if ( is_string( $binding['source'] ?? null ) && preg_match( '#^(?:core/post-|woocommerce/)#', $binding['source'] ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'base_layr_main_heading_of_list' ) ) :
	/**
	 * Finds the name of a product that is the main heading of its page.
	 *
	 * Without a product, WordPress prints the title of the page there. That is
	 * the right heading when the page shows its title nowhere else.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $block The parsed block.
	 * @return array|null The parsed Title block, or null when there is none or the page needs none.
	 */
	function base_layr_main_heading_of_list( $block ) {
		if ( base_layr_chooses_content( $block ) || ( ! is_front_page() && 'page-no-title' !== get_page_template_slug( get_queried_object_id() ) ) ) {
			return null;
		}
		foreach ( $block['innerBlocks'] as $inner_block ) {
			if ( 'core/post-title' === $inner_block['blockName'] && 1 === ( $inner_block['attrs']['level'] ?? 2 ) ) {
				unset( $inner_block['attrs']['isLink'] );
				return $inner_block;
			}
			$heading = base_layr_main_heading_of_list( $inner_block );
			if ( $heading ) {
				return $heading;
			}
		}

		return null;
	}
endif;

if ( ! function_exists( 'base_layr_open_pattern' ) ) :
	/**
	 * Puts the blocks of a pattern in the place of the block that refers to it.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array    $block The parsed block.
	 * @param string[] $seen  Patterns around it. One that holds itself is empty.
	 * @return array The block, or a block without a name around those of the pattern.
	 */
	function base_layr_open_pattern( $block, $seen = array() ) {
		global $wp_embed;

		$is_synced = 'core/block' === $block['blockName'];
		if ( $is_synced || 'core/pattern' === $block['blockName'] ) {
			$reference = $block['attrs'][ $is_synced ? 'ref' : 'slug' ] ?? '';
			$reference = is_scalar( $reference ) ? (string) $reference : '';
			$content   = '';
			if ( ! in_array( $reference, $seen, true ) ) {
				$pattern = $is_synced ? get_post( (int) $reference ) : WP_Block_Patterns_Registry::get_instance()->get_registered( $reference );
				if ( ! $is_synced ) {
					$content = $pattern['content'] ?? '';
				} elseif ( (int) $reference && $pattern && 'wp_block' === $pattern->post_type && 'publish' === $pattern->post_status && ! $pattern->post_password ) {
					$content = $wp_embed->run_shortcode( $pattern->post_content );
				}
			}
			$seen[]                = $reference;
			$block['blockName']    = null;
			$block['innerBlocks']  = parse_blocks( $wp_embed->autoembed( $content ) );
			$block['innerContent'] = array_fill( 0, count( $block['innerBlocks'] ), null );
		}

		if ( base_layr_chooses_content( $block ) ) {
			return $block;
		}
		foreach ( $block['innerBlocks'] as $index => $inner_block ) {
			$block['innerBlocks'][ $index ] = base_layr_open_pattern( $inner_block, $seen );
		}

		return $block;
	}
endif;

if ( ! function_exists( 'base_layr_with_blocks' ) ) :
	/**
	 * Gives a block other blocks, or none in the place of some.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $block        The parsed block.
	 * @param array $inner_blocks What is now in the place of each inner block: a parsed block, or null.
	 * @param bool  $is_changed   Whether something was taken off the block itself.
	 * @return array|null The block, or null when it is an empty box now. What is in a box of a plugin is not known, so that stays.
	 */
	function base_layr_with_blocks( $block, $inner_blocks, $is_changed = false ) {
		if ( ! $is_changed && $inner_blocks && $inner_blocks === $block['innerBlocks'] ) {
			return $block;
		}

		$left      = array_filter( $inner_blocks );
		$is_plugin = $block['blockName'] && ! preg_match( '#^(?:core|woocommerce)/#', $block['blockName'] );
		if ( ! $is_plugin && '' === base_layr_text_of_block( $block ) && ! array_filter( $left, static fn( $inner_block ) => ! base_layr_is_blank( $inner_block ) ) ) {
			return null;
		}

		$content = array();
		$index   = 0;
		foreach ( $block['innerContent'] as $chunk ) {
			if ( is_string( $chunk ) || $inner_blocks[ $index++ ] ) {
				$content[] = $chunk;
			}
		}
		$block['innerBlocks']  = array_values( $left );
		$block['innerContent'] = $content;

		return 'core/columns' === $block['blockName'] && 1 === count( $left ) && count( $inner_blocks ) > 1 ? base_layr_with_one_column( $block ) : $block;
	}
endif;

if ( ! function_exists( 'base_layr_with_one_column' ) ) :
	/**
	 * Gives the last column of some the whole width.
	 *
	 * Its blocks take the place of the columns, unless somebody gave one of the two
	 * boxes a look of its own.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $columns The parsed Columns block, with one column in it.
	 * @return array The block, or a block without a name around those of the column.
	 */
	function base_layr_with_one_column( $columns ) {
		$column = $columns['innerBlocks'][0];
		$set    = array_diff_key( $columns['attrs'] + $column['attrs'], array_flip( array( 'isStackedOnMobile', 'verticalAlignment', 'width' ) ) );
		if ( ! $set && $column['innerBlocks'] && ! preg_match( '#\sid=#', $columns['innerHTML'] . $column['innerHTML'] ) && '' === base_layr_text_of_block( $columns ) . base_layr_text_of_block( $column ) ) {
			return array(
				'blockName'    => null,
				'attrs'        => array(),
				'innerBlocks'  => $column['innerBlocks'],
				'innerHTML'    => '',
				'innerContent' => array_fill( 0, count( $column['innerBlocks'] ), null ),
			);
		}

		unset( $column['attrs']['width'] );
		$box = new WP_HTML_Tag_Processor( (string) ( $column['innerContent'][0] ?? '' ) );
		if ( $box->next_tag() ) {
			$style = trim( preg_replace( '#flex-basis:[^;]*;?#', '', (string) $box->get_attribute( 'style' ) ) );
			if ( $style ) {
				$box->set_attribute( 'style', $style );
			} else {
				$box->remove_attribute( 'style' );
			}
			$column['innerContent'][0] = $box->get_updated_html();
		}
		$columns['innerBlocks'][0] = $column;

		return $columns;
	}
endif;

if ( ! function_exists( 'base_layr_has_typed' ) ) :
	/**
	 * Says whether somebody put something into a part of the theme.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array[]  $blocks Parsed blocks, without those that show a product.
	 * @param string[] $words  Texts of the theme.
	 * @return bool
	 */
	function base_layr_has_typed( $blocks, $words ) {
		foreach ( $blocks as $block ) {
			if ( $block['innerBlocks'] ) {
				if ( '' !== base_layr_text_of_block( $block ) || base_layr_has_typed( $block['innerBlocks'], $words ) ) {
					return true;
				}
			} elseif ( ! base_layr_is_blank( $block ) && empty( $block['attrs']['baseLayrMainHeading'] ) && ! base_layr_is_shop_word( $block, $words ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'base_layr_has_own_link' ) ) :
	/**
	 * Says whether somebody chose where a text of the theme leads.
	 *
	 * Headings and paragraphs of the theme have no link. A button has the address of
	 * the shop, or none yet. The domain does not count, because a site can move.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function base_layr_has_own_link( $block ) {
		$shop    = (int) get_option( 'woocommerce_shop_page_id' );
		$home    = home_url( '/' );
		$address = $shop ? get_permalink( $shop ) : false;
		$places  = array( '#', $home . 'shop/', $home . '?page_id=' . $shop, $address ? $address : $home );
		$path    = static function ( $url ) {
			$parts = wp_parse_url( html_entity_decode( $url, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
			if ( ! is_array( $parts ) || ! in_array( $parts['scheme'] ?? 'https', array( 'http', 'https' ), true ) ) {
				return null;
			}
			return array( trim( $parts['path'] ?? '', '/' ), $parts['query'] ?? '', $parts['fragment'] ?? '', isset( $parts['path'] ) || isset( $parts['host'] ) );
		};

		$tags = new WP_HTML_Tag_Processor( $block['innerHTML'] );
		while ( $tags->next_tag( 'A' ) ) {
			if ( 'core/button' !== $block['blockName'] ) {
				return true;
			}
			$url = $tags->get_attribute( 'href' );
			if ( is_string( $url ) && '' !== $url && ! in_array( $path( $url ), array_map( $path, $places ), true ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'base_layr_is_shop_word' ) ) :
	/**
	 * Says whether a block is a text of the theme that nobody changed.
	 *
	 * A main heading stays, because the page may have no other.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array    $block The parsed block.
	 * @param string[] $words Texts of the theme.
	 * @return bool
	 */
	function base_layr_is_shop_word( $block, $words ) {
		if ( 'core/heading' === $block['blockName'] && 1 === ( $block['attrs']['level'] ?? 2 ) ) {
			return false;
		}

		return in_array( $block['blockName'], array( 'core/heading', 'core/paragraph', 'core/button' ), true )
			&& in_array( base_layr_text_of_block( $block ), $words, true )
			&& ! base_layr_has_own_link( $block );
	}
endif;

if ( ! function_exists( 'base_layr_without_shop_words' ) ) :
	/**
	 * Takes the texts of the theme out of a block.
	 *
	 * A button about returns does not lead to the shop, so it stays with the others.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array    $block        The parsed block.
	 * @param string[] $words        Texts of the theme.
	 * @param bool     $only_buttons Whether headings and paragraphs stay.
	 * @return array|null The block, or null when nothing is left in it.
	 */
	function base_layr_without_shop_words( $block, $words, $only_buttons ) {
		if ( ! $block['innerBlocks'] ) {
			return base_layr_is_shop_word( $block, $words ) && ( ! $only_buttons || ( 'core/button' === $block['blockName'] && ! in_array( base_layr_text_of_block( $block ), array( 'How returns work', __( 'How returns work', 'base-layr' ) ), true ) ) ) ? null : $block;
		}

		return base_layr_with_blocks( $block, array_map( static fn( $inner_block ) => base_layr_without_shop_words( $inner_block, $words, $only_buttons ), $block['innerBlocks'] ) );
	}
endif;

if ( ! function_exists( 'base_layr_without_shop' ) ) :
	/**
	 * Takes out of a block what shows a product, and what the theme says about it.
	 *
	 * When in doubt, a block stays: a text of the theme that is left is a small
	 * mistake, and words of a person that are gone are a large one.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $block   The parsed block.
	 * @param bool  $in_list Whether the block is in a list.
	 * @return array|null The block, or null when nothing is left in it.
	 */
	function base_layr_without_shop( $block, $in_list = false ) {
		$is_list = base_layr_is_shop_list( $block );
		if ( $in_list && 'core/term-template' === $block['blockName'] ) {
			// WordPress prints it once for each category, and there is none.
			$block['blockName'] = null;
		}
		if ( 'woocommerce/product-collection-no-results' === $block['blockName'] || ( $in_list && base_layr_prints_product( $block ) ) ) {
			return null;
		}
		if ( base_layr_chooses_content( $block ) ) {
			return $block;
		}

		// A list in this one adds no main heading of its own.
		$heading = null;
		if ( $is_list && ! $in_list ) {
			$block   = base_layr_open_pattern( $block );
			$heading = base_layr_main_heading_of_list( $block );
		}
		$had_picture = $in_list && ! empty( $block['attrs']['useFeaturedImage'] );
		if ( $had_picture ) {
			// A Cover would show the picture of the page.
			unset( $block['attrs']['useFeaturedImage'] );
		}
		$is_box = $had_picture || $block['innerBlocks'] || null === $block['blockName'] || str_starts_with( $block['blockName'], 'woocommerce/' );
		if ( ! $is_box ) {
			return $block;
		}

		$inner_blocks = array_map( static fn( $inner_block ) => base_layr_without_shop( $inner_block, $in_list || $is_list ), $block['innerBlocks'] );
		$words        = base_layr_shop_words( $block );
		if ( $words ) {
			$has_typed    = '' !== base_layr_text_of_block( $block ) || base_layr_has_typed( array_filter( $inner_blocks ), $words );
			$inner_blocks = array_map( static fn( $inner_block ) => $inner_block ? base_layr_without_shop_words( $inner_block, $words, $has_typed ) : null, $inner_blocks );
		}
		$rest = base_layr_with_blocks( $block, $inner_blocks, $had_picture );
		if ( ! $heading ) {
			return $rest;
		}

		$heading['attrs']['baseLayrMainHeading'] = true;
		if ( ! $rest ) {
			$block['innerBlocks']  = array( $heading );
			$block['innerContent'] = array( null );
			return $block;
		}
		array_unshift( $rest['innerBlocks'], $heading );
		array_splice( $rest['innerContent'], 1, 0, array( null ) );

		return $rest;
	}
endif;

if ( ! function_exists( 'base_layr_hide_shop_content' ) ) :
	/**
	 * Leaves products, and what the theme says about them, out of saved pages.
	 *
	 * Without WooCommerce, WordPress prints what is inside a list once, with the
	 * page in the place of the product: its title under "New arrivals".
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param array $block The parsed block.
	 * @return array The block without the shop.
	 */
	function base_layr_hide_shop_content( $block ) {
		if ( ! base_layr_is_shop_list( $block ) && ! base_layr_is_shop_section( $block ) ) {
			return $block;
		}

		$rest = base_layr_without_shop( $block );
		if ( $rest ) {
			return $rest;
		}

		return array(
			'blockName'    => null,
			'attrs'        => array(),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			// WordPress keeps the old content when this is empty.
			'innerContent' => array( '' ),
		);
	}
endif;
add_filter( 'render_block_data', 'base_layr_hide_shop_content' );

if ( ! function_exists( 'base_layr_keep_pattern_overrides' ) ) :
	/**
	 * Hands the texts typed for one place of a synced pattern on to its blocks.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array $context Context of the block.
	 * @param array $block   The parsed block.
	 * @return array
	 */
	function base_layr_keep_pattern_overrides( $context, $block ) {
		if ( null === $block['blockName'] && isset( $block['attrs']['ref'] ) ) {
			$context['pattern/overrides'] = $block['attrs']['content'] ?? $block['attrs']['overrides'] ?? array();
		}

		return $context;
	}
endif;
add_filter( 'render_block_context', 'base_layr_keep_pattern_overrides', 10, 2 );

if ( ! function_exists( 'base_layr_mark_main_heading' ) ) :
	/**
	 * Marks the title of the page where it stands in for a product.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param string $block_content Markup of the Title block.
	 * @param array  $block         The parsed block.
	 * @return string
	 */
	function base_layr_mark_main_heading( $block_content, $block ) {
		return empty( $block['attrs']['baseLayrMainHeading'] ) ? $block_content : str_replace( '<h1', '<h1 data-base-layr-title', $block_content );
	}
endif;
add_filter( 'render_block_core/post-title', 'base_layr_mark_main_heading', 10, 2 );

if ( ! function_exists( 'base_layr_keep_one_main_heading' ) ) :
	/**
	 * Takes out the marked titles when the content has another main heading, and
	 * all but the first when it has none.
	 *
	 * A shop section with nothing else in it goes too. A box with a background
	 * picture or an anchor stays.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param string $content Markup of the content.
	 * @return string
	 */
	function base_layr_keep_one_main_heading( $content ) {
		$is_needed = substr_count( $content, '<h1 data-base-layr-title' ) === preg_match_all( '#<h1\b#', $content );

		$content = preg_replace_callback(
			'#<h1 data-base-layr-title\b(.*?</h1>)#s',
			static function ( $title ) use ( &$is_needed ) {
				$kept      = $is_needed ? '<h1' . $title[1] : '<h1 data-base-layr-title></h1>';
				$is_needed = false;
				return $kept;
			},
			$content
		);

		$gone = '<h1 data-base-layr-title></h1>';
		while ( str_contains( $content, $gone ) ) {
			list( $before, $after ) = explode( $gone, $content, 2 );

			$content = $before . $after;
			while ( preg_match( '#<(\w+)\b([^>]*)>\s*$#', $before, $start ) && preg_match( '#^\s*</' . $start[1] . '>#', $after, $end ) && ! preg_match( '#url\(|\s(?:id|aria-label)=#', $start[2] ) ) {
				$before = substr( $before, 0, -strlen( $start[0] ) );
				$after  = substr( $after, strlen( $end[0] ) );
				if ( str_contains( $start[2], 'base-layr-shop-section' ) ) {
					$content = $before . $after;
					break;
				}
			}
		}

		return $content;
	}
endif;
add_filter( 'the_content', 'base_layr_keep_one_main_heading', 20 );
