<?php
/**
 * Tests what the theme adds to the markup of core blocks, and its patterns in translation.
 *
 * @package Base_Layr
 */

/**
 * Block tests.
 */
class Base_Layr_Blocks_Test extends WP_UnitTestCase {

	/**
	 * The names of the blocks of a pattern with the Logo Cloud, the attributes of its logos, and its markup.
	 *
	 * @param string $pattern Name of the pattern file.
	 * @return array
	 */
	private function logo_cloud( $pattern = 'logo-cloud' ) {
		ob_start();
		include get_theme_file_path( "patterns/$pattern.php" );
		$names = array();
		$logos = array();
		$html  = ob_get_clean();
		$queue = parse_blocks( $html );
		while ( $queue ) {
			$block = array_shift( $queue );
			if ( $block['blockName'] ) {
				$names[] = $block['blockName'];
			}
			if ( 'simple-logo-gallery/logo' === $block['blockName'] ) {
				$logos[] = $block['attrs'];
			}
			$queue = array_merge( $queue, $block['innerBlocks'] );
		}
		return array( $names, $logos, $html );
	}

	/**
	 * Without the block of Simple Logo Gallery the pattern uses blocks of WordPress only.
	 */
	public function test_logo_cloud_has_a_row_of_icons_without_the_gallery_block() {
		list( $names, $logos ) = $this->logo_cloud();

		$this->assertCount( 6, array_keys( $names, 'core/icon', true ) );
		$this->assertSame( array(), preg_grep( '#^simple-logo-gallery/#', $names ) );
		$this->assertSame( array(), $logos );
	}

	/**
	 * With the block, a gallery takes the place of the row, with the files of the theme.
	 */
	public function test_logo_cloud_is_a_gallery_with_the_gallery_block() {
		$translate = static function ( $text ) {
			return $text . ' \\d "x" -- <y> & \'z\'';
		};
		register_block_type( 'simple-logo-gallery/logo' );
		add_filter( 'gettext_base-layr', $translate );
		try {
			list( $names, $logos, $html ) = $this->logo_cloud();
			list( , $in_page )            = $this->logo_cloud( 'page-home' );
		} finally {
			unregister_block_type( 'simple-logo-gallery/logo' );
		}

		$this->assertSame( $html, serialize_blocks( parse_blocks( $html ) ) );
		$this->assertContains( 'simple-logo-gallery/logo-gallery', $names );
		$this->assertNotContains( 'core/icon', $names );
		$this->assertCount( 6, $logos );
		$this->assertSame( $logos, $in_page );
		$this->assertSame( $translate( 'Hale & Sons' ), $logos[0]['alt'] );
		foreach ( $logos as $logo ) {
			$this->assertStringStartsWith( get_theme_file_uri( 'assets/logos/' ), $logo['url'] );
			$this->assertFileExists( get_theme_file_path( 'assets/logos/' . basename( $logo['url'] ) ) );
		}
	}

	/**
	 * Read an attribute of the first tag of a kind.
	 *
	 * @param string $html Markup.
	 * @param string $tag  Tag name.
	 * @param string $name Attribute name.
	 * @return string|true|null
	 */
	private function attribute( $html, $tag, $name ) {
		$tags = new WP_HTML_Tag_Processor( $html );
		$this->assertTrue( $tags->next_tag( $tag ), "No $tag in the markup" );
		return $tags->get_attribute( $name );
	}

	/**
	 * The script comes only with a footer that has a link to the top.
	 */
	public function test_back_to_top_brings_its_script_from_the_footer_only() {
		$module = 'base-layr-back-to-top';

		base_layr_enqueue_back_to_top( '<header><a href="#">Back to top</a></header>' );
		base_layr_enqueue_back_to_top( '<footer><a href="#notes">Notes</a></footer>' );
		$this->assertStringNotContainsString( $module, get_echo( array( wp_script_modules(), 'print_enqueued_script_modules' ) ) );

		base_layr_enqueue_back_to_top( '<footer><p><a class="mine" href="#top">Back to top</a></p></footer>' );
		$this->assertStringContainsString( $module, get_echo( array( wp_script_modules(), 'print_enqueued_script_modules' ) ) );
	}

	/**
	 * Patterns escape a label before it goes into the block, so it arrives with entities in it.
	 */
	public function test_search_landmark_is_named_after_its_label_without_entities() {
		$html = render_block(
			array(
				'blockName' => 'core/search',
				'attrs'     => array( 'label' => 'Search &amp; browse' ),
			)
		);

		$this->assertSame( 'Search & browse', $this->attribute( $html, 'form', 'aria-label' ) );
	}

	/**
	 * A landmark needs a name even when nobody wrote a label.
	 */
	public function test_search_landmark_without_a_label_is_still_named() {
		$html = do_blocks( '<!-- wp:search {"label":""} /-->' );

		$this->assertSame( 'Search', $this->attribute( $html, 'form', 'aria-label' ) );
	}

	/**
	 * The Icon style prints a button for a dialog. Without the script the button sends an empty search.
	 */
	public function test_search_icon_is_a_button_that_leads_to_the_search_page() {
		$html = do_blocks( '<!-- wp:search {"label":"Library","className":"mine is-style-icon","placeholder":"Title or author","buttonPosition":"no-button","width":220,"widthUnit":"px"} /-->' );

		$this->assertSame( 'hidden', $this->attribute( $html, 'input', 'type' ) );
		$this->assertSame( '', $this->attribute( $html, 'input', 'value' ) );
		$this->assertSame( 'Search', $this->attribute( $html, 'button', 'aria-label' ) );
		$this->assertStringNotContainsString( '<label', $html );
		$this->assertStringNotContainsString( '220px', $html );
		$this->assertTrue( wp_style_is( 'base-layr-search' ) );

		$id     = $this->attribute( $html, 'button', 'data-base-layr-search' );
		$footer = get_echo( 'base_layr_print_search_dialogs' );
		$this->assertStringContainsString( 'id="' . $id . '" aria-label="Library"', $footer );
		$this->assertStringContainsString( 'placeholder="Title or author"', $footer );
		$this->assertStringContainsString( 'role="search" aria-label="Library"', $footer );
	}

	/**
	 * A header can be on a page twice, and a theme can have a second search with other words.
	 */
	public function test_search_icons_share_a_dialog_when_they_search_the_same() {
		$markup = '<!-- wp:search {"label":"%s","className":"is-style-icon","query":{"post_type":"%s"}} /-->';
		$first  = do_blocks( sprintf( $markup, 'Shared', 'page' ) );

		$this->assertSame( $this->attribute( $first, 'button', 'data-base-layr-search' ), $this->attribute( do_blocks( sprintf( $markup, 'Shared', 'page' ) ), 'button', 'data-base-layr-search' ) );
		$this->assertNotSame( $this->attribute( $first, 'button', 'data-base-layr-search' ), $this->attribute( do_blocks( sprintf( $markup, 'Shared', 'post' ) ), 'button', 'data-base-layr-search' ) );
	}

	/**
	 * Any other Search block is as WordPress prints it.
	 */
	public function test_other_searches_keep_their_field() {
		$html = do_blocks( '<!-- wp:search {"label":"Library","className":"is-style-icon-like","width":220,"widthUnit":"px"} /-->' );

		$this->assertSame( 'search', $this->attribute( $html, 'input', 'type' ) );
		$this->assertStringContainsString( '220px', $html );
		$this->assertNull( $this->attribute( $html, 'button', 'data-base-layr-search' ) );
	}

	/**
	 * The dialog leaves out what a search of the site leaves out.
	 */
	public function test_search_covers_the_public_types_of_the_site() {
		register_post_type(
			'secret_thing',
			array(
				'public'              => true,
				'show_in_rest'        => true,
				'exclude_from_search' => true,
			)
		);
		register_post_type(
			'recipe',
			array(
				'public'       => true,
				'show_in_rest' => true,
				'label'        => 'Recipes',
			)
		);
		$shop = class_exists( 'WooCommerce' ) ? array( 'product' => 'Products' ) : array();
		$site = array(
			'page'   => 'Pages',
			'post'   => 'Posts',
			'recipe' => 'Recipes',
		);

		update_option( 'woocommerce_coming_soon', 'no' );
		$this->assertSame( $shop + $site, base_layr_search_types() );
		update_option( 'woocommerce_coming_soon', 'yes' );
		$this->assertSame( $site, base_layr_search_types() );

		unregister_post_type( 'secret_thing' );
		unregister_post_type( 'recipe' );
	}

	/**
	 * With a search element around the form, that element is the landmark.
	 */
	public function test_search_element_gets_the_name_instead_of_the_form_inside() {
		$html = do_blocks( '<!-- wp:search {"label":"Stories","tagName":"search"} /-->' );

		$this->assertSame( 'Stories', $this->attribute( $html, 'search', 'aria-label' ) );
		$this->assertNull( $this->attribute( $html, 'form', 'aria-label' ) );
	}

	/**
	 * A tab stop without a name says nothing to a screen reader. A caption already names the figure.
	 */
	public function test_tables_are_tab_stops_with_a_name() {
		$table  = '<table><tbody><tr><td>1</td></tr></tbody></table>';
		$plain  = do_blocks( '<!-- wp:table --><figure class="wp-block-table">' . $table . '</figure><!-- /wp:table -->' );
		$titled = do_blocks( '<!-- wp:table --><figure class="wp-block-table">' . $table . '<figcaption>Prices</figcaption></figure><!-- /wp:table -->' );

		$this->assertSame( '0', $this->attribute( $plain, 'figure', 'tabindex' ) );
		$this->assertSame( 'Table', $this->attribute( $plain, 'figure', 'aria-label' ) );
		$this->assertSame( '0', $this->attribute( $titled, 'figure', 'tabindex' ) );
		$this->assertNull( $this->attribute( $titled, 'figure', 'aria-label' ) );
	}

	/**
	 * A quote or a backslash in a translation, such as the one in many date formats,
	 * ends the JSON of a block early when the pattern does not encode it.
	 */
	public function test_patterns_survive_quotes_and_backslashes_in_translations() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'The shop patterns need WooCommerce.' );
		}

		$translate = static function ( $text ) {
			return $text . ' \\d "x" & \'y\'';
		};
		add_filter( 'gettext_base-layr', $translate );
		add_filter( 'gettext_with_context_base-layr', $translate );

		$broken  = array();
		$inspect = static function ( $blocks, $file ) use ( &$inspect, &$broken ) {
			foreach ( $blocks as $block ) {
				if ( ! is_array( $block['attrs'] ) ) {
					$broken[] = $file . ': ' . $block['blockName'];
				}
				$inspect( $block['innerBlocks'], $file );
			}
		};
		foreach ( glob( get_theme_file_path( 'patterns/*.php' ) ) as $file ) {
			ob_start();
			include $file;
			$inspect( parse_blocks( ob_get_clean() ), basename( $file ) );
		}

		$this->assertSame( array(), $broken );
	}

	/**
	 * The editor lists the styles of a block in the order of the files.
	 */
	public function test_a_block_style_is_listed_before_its_variants() {
		$styles = WP_Theme_JSON_Resolver::get_style_variations( 'block' );
		foreach ( array(
			'Card'  => 'core/group',
			'Alert' => 'core/group',
			'Badge' => 'core/paragraph',
		) as $base => $block ) {
			$labels = array();
			foreach ( $styles as $style ) {
				if ( in_array( $block, $style['blockTypes'], true ) ) {
					$labels[] = $style['title'];
				}
			}
			$variants = array_keys( preg_grep( "/^$base, /", $labels ) );
			$this->assertNotEmpty( $variants );
			$this->assertLessThan( min( $variants ), array_search( $base, $labels, true ), $base );
		}
	}

	/**
	 * Somebody can publish a pattern as it is, so what binds a business is in brackets.
	 */
	public function test_patterns_hold_no_news_and_no_terms_of_their_own() {
		$terms = '/\b(every (friday|spring)|a week|once a year|before you pay|call is free|booking is open|working day|two days|less than a week|60 days|six weeks|around the clock|in writing|cancel (at|from)|\d+:\d\d to)\b/i';
		$found = array();
		foreach ( array( 'header-action', 'hero-split', 'steps', 'text-picture', 'pricing', 'page-services', 'page-work', 'faq', 'contact', 'page-contact', 'page-pricing' ) as $slug ) {
			$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( "base-layr/$slug" );
			$text    = preg_replace( '/\[[^\]]*\]/', '', wp_strip_all_tags( $pattern['content'] ) );
			if ( preg_match_all( $terms, $text, $matches ) ) {
				$found[ $slug ] = $matches[0];
			}
		}
		$this->assertSame( array(), $found );
	}

	/**
	 * A pattern has to look finished in the inserter. Shipping and Returns is older than the rule.
	 */
	public function test_headings_and_buttons_of_patterns_have_no_brackets() {
		$older = array( 'Free over [amount]', 'Out the door in [time]', '[Number] days to change your mind' );
		$found = array();
		foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
			if ( str_starts_with( $pattern['name'], 'base-layr/' ) ) {
				preg_match_all( '#<(h[1-6]|a class="wp-block-button__link)[^>]*>([^<]*\[.*?)</#s', $pattern['content'], $matches );
				$found = array_merge( $found, array_diff( $matches[2], $older ) );
			}
		}
		$this->assertSame( array(), $found );
	}

	/**
	 * The documentation says that it does.
	 */
	public function test_the_component_showcase_holds_every_block_style() {
		$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'base-layr/components' );
		$used    = array();
		$collect = static function ( $blocks ) use ( &$collect, &$used ) {
			foreach ( $blocks as $block ) {
				$used[ (string) $block['blockName'] ][] = $block['attrs']['className'] ?? '';
				$collect( $block['innerBlocks'] );
			}
		};
		$collect( parse_blocks( $pattern['content'] ) );

		$missing = array();
		foreach ( WP_Theme_JSON_Resolver::get_style_variations( 'block' ) as $style ) {
			$classes = array_merge( ...array_map( static fn( $name ) => $used[ $name ] ?? array(), $style['blockTypes'] ) );
			if ( ! in_array( 'is-style-' . $style['slug'], $classes, true ) ) {
				$missing[] = $style['title'];
			}
		}
		$this->assertSame( array(), $missing );
	}

	/**
	 * Data for test_attributes_of_the_wrong_type_do_not_break_a_block().
	 *
	 * @return array[]
	 */
	public function data_attributes_the_theme_reads() {
		return array(
			'the label of a search'        => array( '<!-- wp:search {"label":%s} /-->', 'aria-label="Search"' ),
			'the class of a search'        => array( '<!-- wp:search {"className":%s} /-->', 'aria-label="Search"' ),
			'the hint of a search icon'    => array( '<!-- wp:search {"className":"is-style-icon","placeholder":%s} /-->', 'data-base-layr-search' ),
			'the query of a search icon'   => array( '<!-- wp:search {"className":"is-style-icon","query":%s} /-->', 'data-base-layr-search' ),
			'the class of a group'         => array( '<!-- wp:group {"className":%s} --><div class="wp-block-group"><!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph --></div><!-- /wp:group -->', 'Owner' ),
			'the class of a list of terms' => array( '<!-- wp:terms-query {"className":%s} --><div class="wp-block-terms-query"><!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph --></div><!-- /wp:terms-query -->', 'Owner' ),
		);
	}

	/**
	 * Post content can hold any JSON, and WordPress passes it to block filters as it is.
	 *
	 * @dataProvider data_attributes_the_theme_reads
	 *
	 * @param string $markup   Block markup, with %s for the value.
	 * @param string $expected Part of the block that has to show.
	 */
	public function test_attributes_of_the_wrong_type_do_not_break_a_block( $markup, $expected ) {
		foreach ( array( '["a","b"]', '{"a":"b"}', '7', 'null' ) as $value ) {
			$this->assertStringContainsString( $expected, do_blocks( sprintf( $markup, $value ) ), "With $value" );
		}
	}
}
