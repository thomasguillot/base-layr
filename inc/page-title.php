<?php
/**
 * Shows no page title above a section that has a heading of its own.
 *
 * @package Base_Layr
 * @since Base Layr 1.1.0
 */

if ( ! function_exists( 'base_layr_opening_heading_level' ) ) :
	/**
	 * Returns the level of the heading that the content opens with: 1 for a
	 * full-width section with a level 1 heading, 2 for one that starts with a
	 * level 2 heading. A heading that is hidden on some screen sizes does not count.
	 *
	 * A level 2 heading is that of the section when no picture, no other heading
	 * and at most 80 characters come before it, and when it is not in a list.
	 *
	 * Of what is not full width, only a few things that show nothing may come before
	 * the section. An element without text can still be filled by a script or a
	 * stylesheet.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param string $content Markup of the Content block.
	 * @return int 1, 2, or 0 for anything else.
	 */
	function base_layr_opening_heading_level( $content ) {
		$html = WP_HTML_Processor::create_fragment( $content );
		if ( ! $html || ! $html->next_tag() ) {
			return 0;
		}

		$media    = array( 'IMG', 'SVG', 'VIDEO', 'AUDIO', 'IFRAME', 'OBJECT', 'EMBED', 'CANVAS', 'HR', 'INPUT', 'SELECT', 'TEXTAREA' );
		$root     = $html->get_current_depth();
		$hidden   = 0;
		$partly   = 0;
		$level    = 0;
		$before   = '';
		$is_full  = false;
		$is_late  = false;
		$is_shown = false;

		do {
			$depth = $html->get_current_depth();
			if ( $html->is_tag_closer() || ( $hidden && $depth > $hidden ) ) {
				continue;
			}

			$tag    = $html->get_tag();
			$hidden = 'TEMPLATE' === $tag || null !== $html->get_attribute( 'hidden' ) || preg_match( '/display:\s*none/i', (string) $html->get_attribute( 'style' ) ) ? $depth : 0;
			if ( $hidden ) {
				continue;
			}

			if ( $depth <= $partly ) {
				$partly = 0;
			}
			if ( ! $partly && str_contains( (string) $html->get_attribute( 'class' ), 'wp-block-hidden-' ) ) {
				$partly = $depth;
			}

			if ( $root + 1 === $depth ) {
				if ( $is_shown ) {
					return $level;
				}
				$is_full = (bool) $html->has_class( 'alignfull' );
			}
			if ( $tag && ! $is_full && $depth > $root && ! in_array( $tag, array( 'P', 'SCRIPT', 'STYLE', 'LINK' ), true ) && ! $html->has_class( 'wp-block-spacer' ) ) {
				return 0;
			}

			$is_media = in_array( $tag, $media, true ) || 'img' === $html->get_attribute( 'role' );
			$text     = '#text' === $html->get_token_type() ? $html->get_modifiable_text() : '';
			if ( ! $is_media && ! preg_match( '/\S/u', $text ) ) {
				continue;
			}
			$is_shown = true;

			$path     = $html->get_breadcrumbs();
			$headings = array_intersect( array( 'H1', 'H2', 'H3', 'H4', 'H5', 'H6' ), $path );
			if ( ! $is_media && ! $partly ) {
				if ( in_array( 'H1', $headings, true ) ) {
					return 1;
				}
				if ( ! $is_late && in_array( 'H2', $headings, true ) && ! in_array( 'LI', $path, true ) ) {
					$level = 2;
				}
			}

			$before .= $text;
			// The picture of a Cover block is behind its heading, not before it.
			$is_late = $is_late || $headings || mb_strlen( trim( $before ) ) > 80 || ( $is_media && ! str_contains( (string) $html->get_attribute( 'class' ), 'wp-block-cover__' ) );
		} while ( $html->next_token() && $html->get_current_depth() >= $root );

		return $level;
	}
endif;

if ( ! function_exists( 'base_layr_leave_out_page_title' ) ) :
	/**
	 * Takes the title of a page, and the space above it, out of the main group of
	 * its template when the content right below opens with a heading of its own.
	 *
	 * Above a level 2 heading it stays as the main heading for screen readers and
	 * search engines. In any other template it stays as it is: two main headings
	 * are better than none.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param string $block_content Markup of the Group block.
	 * @return string Markup with the title, without it, or with a hidden one.
	 */
	function base_layr_leave_out_page_title( $block_content ) {
		if ( is_feed() || ! is_page( get_the_ID() ) || ! preg_match( '#^\s*(<main\b[^>]*>)\s*(<(h[1-6]|p)\b[^>]*\bwp-block-post-title\b[^>]*>(?:(?!</\3>).)*+</\3>)\s*(?=<\w+\b[^>]*\bwp-block-post-content\b)#s', $block_content, $parts ) ) {
			return $block_content;
		}

		$content = substr( $block_content, strlen( $parts[0] ) );
		$level   = base_layr_opening_heading_level( $content );
		if ( ! $level || ( 2 === $level && 'h1' !== $parts[3] ) ) {
			return $block_content;
		}

		$main = new WP_HTML_Tag_Processor( $parts[1] );
		$main->next_tag();
		// Padding set for one screen size is important, also over an inline style.
		$main->set_attribute( 'style', rtrim( (string) $main->get_attribute( 'style' ), '; ' ) . ';padding-top:0 !important' );
		if ( 1 === $level ) {
			return $main->get_updated_html() . $content;
		}

		// A link in it would be a stop for the keyboard that nobody sees.
		$title = new WP_HTML_Tag_Processor( preg_replace( '#</?a\b[^>]*>#', '', $parts[2] ) );
		$title->next_tag();
		$title->add_class( 'screen-reader-text' );

		return $main->get_updated_html() . $title->get_updated_html() . $content;
	}
endif;
add_filter( 'render_block_core/group', 'base_layr_leave_out_page_title' );
