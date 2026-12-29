<?php
/**
 * Tells the shop sections of the theme from those the site owner changed.
 * Loaded only while WooCommerce is active.
 *
 * @package Base_Layr
 * @since Base Layr 1.1.0
 */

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
	 * @param array $more    More shop blocks to look for, each with what may stand beside it.
	 * @return bool
	 */
	function base_layr_is_shop_section_untouched( $section, $more = array() ) {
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

		$patterns += $more;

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
