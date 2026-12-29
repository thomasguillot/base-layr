<?php
/**
 * Tests which template a page gets, for visitors and in the Site Editor.
 *
 * @package Base_Layr
 */

/**
 * Template tests.
 */
class Base_Layr_Templates_Test extends WP_UnitTestCase {

	/**
	 * Leave out the tests for the other setup.
	 */
	public function set_up() {
		parent::set_up();
		$groups = $this->getGroups();
		if ( in_array( 'shop', $groups, true ) && ! class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs WooCommerce.' );
		}
		if ( in_array( 'no-shop', $groups, true ) && class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs a site without WooCommerce.' );
		}
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
	}

	/**
	 * Visit a page and name the template WordPress shows it with.
	 *
	 * @param string $url Address.
	 * @return string Slug of the template.
	 */
	private function visited_template( $url ) {
		global $_wp_current_template_id;

		$this->go_to( $url );
		$_wp_current_template_id = null;

		// The order of wp-includes/template-loader.php, for the pages of these tests.
		$getters = array(
			'is_front_page'        => 'get_front_page_template',
			'is_post_type_archive' => 'get_post_type_archive_template',
			'is_page'              => 'get_page_template',
		);
		foreach ( $getters as $is_shown => $get_template ) {
			if ( $is_shown() && $get_template() ) {
				break;
			}
		}
		return preg_replace( '#^.*//#', '', (string) $_wp_current_template_id );
	}

	/**
	 * Name the template the Site Editor opens for a page.
	 *
	 * @param int $page_id Page ID.
	 * @return string Slug of the template.
	 */
	private function edited_template( $page_id ) {
		$request = new WP_REST_Request( 'GET', '/wp/v2/templates/lookup' );
		$request->set_param( 'slug', 'page-' . get_post_field( 'post_name', $page_id ) );
		return rest_do_request( $request )->get_data()['slug'];
	}

	/**
	 * Name the template the Site Editor opens for the homepage: a listed front
	 * page template, or else the one of the page.
	 *
	 * @return string Slug of the template.
	 */
	private function edited_home_template() {
		$listed = rest_do_request( '/wp/v2/templates' )->get_data();
		if ( in_array( 'front-page', wp_list_pluck( $listed, 'slug' ), true ) ) {
			return 'front-page';
		}

		return $this->edited_template( get_option( 'page_on_front' ) );
	}

	/**
	 * Create a page.
	 *
	 * @param string $slug Slug.
	 * @return int
	 */
	private function create_page( $slug ) {
		return self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => $slug,
			)
		);
	}

	/**
	 * Save a template the way the Site Editor does.
	 *
	 * @param string $slug Slug.
	 */
	private function save_template( $slug ) {
		$id = self::factory()->post->create(
			array(
				'post_type'    => 'wp_template',
				'post_name'    => $slug,
				'post_content' => '<!-- wp:paragraph --><p>Edited</p><!-- /wp:paragraph -->',
			)
		);
		wp_set_object_terms( $id, get_stylesheet(), 'wp_theme' );
	}

	/**
	 * Make a page the homepage.
	 *
	 * @param int $page_id Page ID.
	 */
	private function set_home( $page_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_id );
	}

	/**
	 * Any page but the shop keeps the front page template.
	 */
	public function test_an_ordinary_homepage_uses_the_front_page_template() {
		$this->set_home( $this->create_page( 'welcome' ) );

		$this->assertSame( 'front-page', $this->visited_template( home_url( '/' ) ) );
		$this->assertSame( 'front-page', $this->edited_home_template() );
	}

	/**
	 * The front page template does not show products, so the catalog takes its place.
	 *
	 * @group shop
	 */
	public function test_the_shop_as_homepage_shows_the_catalog_to_visitors_and_in_the_editor() {
		$shop = $this->create_page( 'store' );
		update_option( 'woocommerce_shop_page_id', $shop );
		$this->set_home( $shop );

		$this->assertSame( 'archive-product', $this->visited_template( home_url( '/' ) ) );
		$this->assertSame( 'archive-product', $this->edited_home_template() );
	}

	/**
	 * A front page template the site owner edited wins over the catalog.
	 *
	 * @group shop
	 */
	public function test_an_edited_front_page_template_wins_when_the_shop_is_the_homepage() {
		$shop = $this->create_page( 'store' );
		update_option( 'woocommerce_shop_page_id', $shop );
		$this->set_home( $shop );
		$this->save_template( 'front-page' );

		$this->assertSame( 'front-page', $this->visited_template( home_url( '/' ) ) );
		$this->assertSame( 'front-page', $this->edited_home_template() );
	}

	/**
	 * The template is named after the default slug, which a store can change.
	 *
	 * @group shop
	 */
	public function test_the_account_page_gets_its_template_whatever_its_slug() {
		$account = $this->create_page( 'mein-konto' );
		update_option( 'woocommerce_myaccount_page_id', $account );

		$this->assertSame( 'page-my-account', $this->edited_template( $account ) );
		$this->assertSame( 'page', $this->edited_template( $this->create_page( 'about' ) ) );
		$this->assertSame( 'page-my-account', $this->visited_template( get_permalink( $account ) ) );
	}

	/**
	 * Without WooCommerce the cart template would show an empty page.
	 *
	 * @group no-shop
	 */
	public function test_a_page_called_cart_is_an_ordinary_page_without_a_shop() {
		$this->assertSame( 'page', $this->visited_template( get_permalink( $this->create_page( 'cart' ) ) ) );
	}

	/**
	 * What the site owner edited stays, also after WooCommerce is gone.
	 *
	 * @group no-shop
	 */
	public function test_only_edited_shop_templates_are_listed_without_a_shop() {
		$this->save_template( 'page-cart' );

		$listed = wp_list_pluck( get_block_templates(), 'slug' );
		$this->assertContains( 'page-cart', $listed );
		$this->assertNotContains( 'page-checkout', $listed );
		$this->assertNotContains( 'single-product', $listed );
	}

	/**
	 * Write a template out with the patterns and template parts it names, the way
	 * WordPress reads them on this site.
	 *
	 * @param string $markup Block markup.
	 * @return string
	 */
	private function with_patterns_and_parts( $markup ) {
		return preg_replace_callback(
			'#<!-- wp:(pattern|template-part) (\{.*?\}) /-->#',
			function ( $found ) {
				$slug = basename( json_decode( $found[2], true )['slug'] );
				ob_start();
				include get_theme_file_path( 'pattern' === $found[1] ? "patterns/$slug.php" : "parts/$slug.html" );
				return $this->with_patterns_and_parts( ob_get_clean() );
			},
			$markup
		);
	}

	/**
	 * Find the levels of the headings in block markup, titles of posts and lists included.
	 * A title with level 0 is a paragraph.
	 *
	 * @param string $markup Block markup.
	 * @return int[]
	 */
	private function heading_levels( $markup ) {
		preg_match_all( '#<!-- wp:(?:heading|post-title|query-title) (\{.*?\}) ?/?-->|<!-- wp:(?:heading|post-title|query-title) /?-->#', $markup, $found );
		$levels = array_map(
			static function ( $attributes ) {
				return json_decode( $attributes, true )['level'] ?? 2;
			},
			$found[1]
		);

		return array_values( array_filter( $levels ) );
	}

	/**
	 * A page needs one level 1 heading. These templates leave it to the content of the
	 * page, or to WooCommerce, which prints one in the status of an order.
	 */
	public function test_templates_print_one_title_at_most() {
		update_option( 'show_on_front', 'page' );

		$without_a_title = array();
		foreach ( glob( get_theme_file_path( 'templates/*.html' ) ) as $file ) {
			$titles = count( array_keys( $this->heading_levels( $this->with_patterns_and_parts( implode( '', file( $file ) ) ) ), 1, true ) );
			$this->assertLessThan( 2, $titles, basename( $file ) );
			if ( ! $titles ) {
				$without_a_title[] = basename( $file, '.html' );
			}
		}
		$this->assertSame( array( 'front-page', 'order-confirmation', 'page-no-title' ), $without_a_title );
	}

	/**
	 * These patterns open a page on a template without a title.
	 */
	public function test_patterns_that_open_a_page_bring_its_title() {
		$openers = array( 'hero', 'hero-split', 'page-home', 'page-about', 'page-services', 'page-work', 'page-pricing', 'page-contact', 'page-event' );
		if ( class_exists( 'WooCommerce' ) ) {
			array_push( $openers, 'shop-product-hero', 'shop-home', 'shop-home-story', 'shop-home-index', 'shop-home-letter', 'shop-home-price-list', 'shop-home-newest' );
		}

		foreach ( $openers as $opener ) {
			$levels = $this->heading_levels( $this->with_patterns_and_parts( '<!-- wp:pattern {"slug":"base-layr/' . $opener . '"} /-->' ) );
			$this->assertSame( 1, $levels[0], $opener );
			$this->assertNotContains( 1, array_slice( $levels, 1 ), $opener );
		}
	}

	/**
	 * A level left out sounds like a missing part to a screen reader.
	 */
	public function test_full_pages_skip_no_heading_level() {
		$pages = array( 'page-home', 'page-about', 'page-services', 'page-work', 'page-pricing', 'page-contact', 'page-event' );
		if ( class_exists( 'WooCommerce' ) ) {
			array_push( $pages, 'shop-home', 'shop-home-story', 'shop-home-index', 'shop-home-letter', 'shop-home-price-list', 'shop-home-newest' );
		}
		foreach ( $pages as $page ) {
			$above = 0;
			foreach ( $this->heading_levels( $this->with_patterns_and_parts( '<!-- wp:pattern {"slug":"base-layr/' . $page . '"} /-->' ) ) as $level ) {
				$this->assertLessThanOrEqual( $above + 1, $level, $page );
				$above = $level;
			}
		}
	}

	/**
	 * The markup of a full-width section.
	 *
	 * @param string $inside     What it holds, or nothing for a level 1 heading.
	 * @param string $attributes More attributes of the block, as JSON.
	 * @return string
	 */
	private function section( $inside = '', $attributes = '' ) {
		return '<!-- wp:group {"align":"full"' . $attributes . '} --><div class="wp-block-group alignfull">' . ( $inside ? $inside : $this->heading() ) . '</div><!-- /wp:group -->';
	}

	/**
	 * The markup of a heading.
	 *
	 * @param int    $level      Level of the heading.
	 * @param string $attributes More attributes of the block, as JSON.
	 * @return string
	 */
	private function heading( $level = 1, $attributes = '' ) {
		return sprintf( '<!-- wp:heading {"level":%1$d%2$s} --><h%1$d class="wp-block-heading">Words</h%1$d><!-- /wp:heading -->', $level, $attributes );
	}

	/**
	 * Create a page.
	 *
	 * @param string $content Its content.
	 * @param array  $more    More of the post.
	 * @return int Page ID.
	 */
	private function page_with( $content, $more = array() ) {
		return self::factory()->post->create(
			$more + array(
				'post_type'    => 'page',
				'post_title'   => 'The page',
				'post_content' => wp_slash( $content ),
			)
		);
	}

	/**
	 * Save a template with a main group, the way the Site Editor does.
	 *
	 * @param string $slug   Slug.
	 * @param string $inside What the main group holds.
	 */
	private function save_main( $slug, $inside ) {
		$saved = get_block_template( get_stylesheet() . '//' . $slug );
		if ( empty( $saved->wp_id ) ) {
			$this->save_template( $slug );
			$saved = get_block_template( get_stylesheet() . '//' . $slug );
		}
		wp_update_post(
			array(
				'ID'           => $saved->wp_id,
				'post_content' => wp_slash( '<!-- wp:paragraph --><p>Sidebar</p><!-- /wp:paragraph --><!-- wp:group {"tagName":"main"} --><main class="wp-block-group">' . $inside . '</main><!-- /wp:group -->' ),
			)
		);
	}

	/**
	 * Visit a page and return its markup.
	 *
	 * @param int|string $page Page ID, or an address.
	 * @return string
	 */
	private function visited_markup( $page ) {
		$this->visited_template( is_int( $page ) ? get_permalink( $page ) : $page );
		return get_the_block_template_html();
	}

	/**
	 * Check what becomes of the title of a page, and that it has a main heading.
	 *
	 * @param string     $title   Shown, left out, or for screen readers.
	 * @param int|string $page    Page ID, or an address.
	 * @param string     $message What is tested.
	 * @return string Markup of the page.
	 */
	private function assert_title( $title, $page, $message = '' ) {
		$html  = $this->visited_markup( $page );
		$found = 'left out';
		if ( preg_match( '#<h1([^>]*)>The page</h1>#', $html, $heading ) ) {
			$found = str_contains( $heading[1], 'screen-reader-text' ) ? 'for screen readers' : 'shown';
		}
		$this->assertSame( $title, $found, $message );
		$this->assertStringContainsString( '<h1', $html, $message );
		$this->assertSame( 'shown' !== $title, str_contains( $html, 'padding-top:0 !important' ), $message );
		return $html;
	}

	/**
	 * Data for test_the_title_goes_above_a_section_with_a_heading_of_its_own().
	 *
	 * @return array[]
	 */
	public function data_content_and_its_title() {
		$text   = '<!-- wp:paragraph --><p>Words</p><!-- /wp:paragraph -->';
		$hidden = ',"metadata":{"blockVisibility":false}';
		$phone  = ',"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}';
		$html   = static function ( $markup ) {
			return '<!-- wp:html -->' . $markup . '<!-- /wp:html -->';
		};

		$cover = '<!-- wp:cover {"url":"https://example.com/a.png","align":"full"} --><div class="wp-block-cover alignfull"><img class="wp-block-cover__image-background" alt="" src="https://example.com/a.png" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span><div class="wp-block-cover__inner-container">INSIDE</div></div><!-- /wp:cover -->';

		$fixed = '<div class="wp-block-cover WIDTH has-parallax"><div role="img" aria-label="Words" class="wp-block-cover__image-background has-parallax" style="background-image:url(https://example.com/a.png)"></div><div class="wp-block-cover__inner-container">INSIDE</div></div>';

		return array(
			'after an empty widget'           => array( $html( '<div id="widget" style="min-height:700px"></div>' ) . $this->section(), 'shown' ),
			'after a widget in a paragraph'   => array( $html( '<p><span id="widget"></span></p>' ) . $this->section(), 'shown' ),
			'after reviews that load later'   => array( $html( '<div class="wp-block-woocommerce-all-reviews wc-block-all-reviews" data-orderby="most-recent"></div>' ) . $this->section( $this->heading( 2 ) ), 'shown' ),
			'after a wide picture that stays' => array( $html( str_replace( array( 'WIDTH', 'INSIDE' ), array( 'alignwide', '' ), $fixed ) ) . $this->section(), 'shown' ),
			'after a full picture that stays' => array( $html( str_replace( array( 'WIDTH', 'INSIDE' ), array( 'alignfull', '' ), $fixed ) ) . $this->section(), 'shown' ),
			'a level 2 on a picture'          => array( $html( str_replace( array( 'WIDTH', 'INSIDE' ), array( 'alignfull', '<h2>Words</h2>' ), $fixed ) ), 'for screen readers' ),
			'a drawing above the level 2'     => array( $this->section( $html( '<div role="img" aria-label="Words"></div>' ) . $this->heading( 2 ) ), 'shown' ),
			'after a spacer'                  => array( '<!-- wp:spacer {"height":"40px"} --><div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->' . $this->section(), 'left out' ),
			'after a script'                  => array( $html( '<script>let words;</script>' ) . $this->section(), 'left out' ),
			'after a style'                   => array( $html( '<style>p { color: inherit; }</style>' ) . $this->section(), 'left out' ),
			'after a stylesheet'              => array( $html( '<link rel="preload" as="style" href="https://example.com/a.css">' ) . $this->section(), 'left out' ),
			'a section with the main heading' => array( $this->section(), 'left out' ),
			'text above the heading in it'    => array( $this->section( $text . $this->heading() ), 'left out' ),
			'after a part hidden on phones'   => array( $this->section( str_replace( 'wp:paragraph -->', 'wp:paragraph {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} -->', '<!-- wp:paragraph --><p>Words</p>' ) . '<!-- /wp:paragraph -->' . $this->heading() ), 'left out' ),
			'a pattern reference'             => array( '<!-- wp:pattern {"slug":"base-layr/hero"} /-->', 'left out' ),
			'after an empty paragraph'        => array( '<!-- wp:paragraph --><p></p><!-- /wp:paragraph -->' . $this->section(), 'left out' ),
			'after a space that never breaks' => array( '<!-- wp:paragraph --><p>&nbsp;</p><!-- /wp:paragraph -->' . $this->section(), 'left out' ),
			'after a comment'                 => array( $html( '<!-- Words -->' ) . $this->section(), 'left out' ),
			'after a hidden group'            => array( $this->section( $text, $hidden ) . $this->section(), 'left out' ),
			'after hidden markup'             => array( $html( '<div hidden><p>Words</p>Words</div>' ) . $this->section(), 'left out' ),
			'after markup without a display'  => array( $html( '<div style="display: none">Words</div>' ) . $this->section(), 'left out' ),
			'after a template element'        => array( $html( '<template><p>Words</p></template>' ) . $this->section(), 'left out' ),
			'a section with a level 2'        => array( $this->section( $this->heading( 2 ) ), 'for screen readers' ),
			'a badge above the level 2'       => array( $this->section( $text . $this->heading( 2 ) ), 'for screen readers' ),
			'text above the level 2'          => array( $this->section( str_replace( 'Words', str_repeat( 'Words ', 20 ), $text ) . $this->heading( 2 ) ), 'shown' ),
			'an image above the level 2'      => array( $this->section( $html( '<img src="a.png" alt="">' ) . $this->heading( 2 ) ), 'shown' ),
			'a level 3 above the level 2'     => array( $this->section( $this->heading( 3 ) . $this->heading( 2 ) ), 'shown' ),
			'a level 2 hidden on phones'      => array( $this->section( $this->heading( 2, $phone ) ), 'shown' ),
			'a level 2 in a list'             => array( $this->section( $html( '<ul><li><h2>Words</h2></li></ul>' ) ), 'shown' ),
			'a level 2 above a level 1'       => array( $this->section( $this->heading( 2 ) . $this->heading() ), 'left out' ),
			'a level 2 outside a section'     => array( $this->heading( 2 ), 'shown' ),
			'a level 2 in a later section'    => array( $this->section( $text ) . $this->section( $this->heading( 2 ) ), 'shown' ),
			'a level 1 in a later section'    => array( $this->section( $this->heading( 2 ) ) . $this->section(), 'for screen readers' ),
			'a cover with a level 2'          => array( str_replace( 'INSIDE', $this->heading( 2 ), $cover ), 'for screen readers' ),
			'a cover without a heading'       => array( str_replace( 'INSIDE', $text, $cover ), 'shown' ),
			'a full-width image'              => array( '<!-- wp:image {"align":"full"} --><figure class="wp-block-image alignfull"><img src="https://example.com/a.png" alt=""/></figure><!-- /wp:image -->', 'shown' ),
			'the heading in a later section'  => array( $this->section( $text ) . $this->section(), 'shown' ),
			'an empty heading'                => array( $this->section( '<!-- wp:heading {"level":1} --><h1 class="wp-block-heading"></h1><!-- /wp:heading -->' . $text ), 'shown' ),
			'text before the section'         => array( $text . $this->section(), 'shown' ),
			'loose text before the section'   => array( $html( 'Words' ) . $this->section(), 'shown' ),
			'an image before the section'     => array( $html( '<img src="a.png" alt="">' ) . $this->section(), 'shown' ),
			'a heading outside a section'     => array( $this->heading(), 'shown' ),
			'a section of normal width'       => array( str_replace( array( '"align":"full"', ' alignfull' ), '', $this->section() ), 'shown' ),
			'a hidden section'                => array( $this->section( '', $hidden ), 'shown' ),
			'a section hidden on phones'      => array( $this->section( '', $phone ), 'shown' ),
			'a heading hidden on phones'      => array( $this->section( $this->heading( 1, $phone ) ), 'shown' ),
			'a heading in hidden markup'      => array( $this->section( $html( '<div hidden><h1>Words</h1></div>' ) ), 'shown' ),
			'a list of posts without results' => array( $this->section( '<!-- wp:query {"query":{"perPage":1,"postType":"post","search":"nothing","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title {"level":1} /--><!-- /wp:post-template --></div><!-- /wp:query -->' ), 'shown' ),
			'plain text'                      => array( $text, 'shown' ),
			'nothing'                         => array( '', 'shown' ),
		);
	}

	/**
	 * A page needs one level 1 heading, and shows one title: its own, or that of the section.
	 *
	 * @dataProvider data_content_and_its_title
	 *
	 * @param string $content Content of a page.
	 * @param string $title   What becomes of its title.
	 */
	public function test_the_title_goes_above_a_section_with_a_heading_of_its_own( $content, $title ) {
		$this->assert_title( $title, $this->page_with( $content ) );
		$this->assertStringEndsWith( '//page', $GLOBALS['_wp_current_template_id'] );
	}

	/**
	 * The patterns of the theme, as a page saves them.
	 */
	public function test_pages_made_of_the_patterns_show_one_main_heading() {
		$patterns = array(
			'page-home'     => 'left out',
			'page-about'    => 'left out',
			'page-services' => 'left out',
			'page-work'     => 'left out',
			'page-pricing'  => 'left out',
			'page-contact'  => 'left out',
			'page-event'    => 'left out',
			'team'          => 'for screen readers',
			'pricing'       => 'for screen readers',
			'contact'       => 'for screen readers',
			'stats'         => 'for screen readers',
			'faq'           => 'for screen readers',
			'text-picture'  => 'for screen readers',
			'steps'         => 'for screen readers',
			'selected-work' => 'for screen readers',
			'latest-posts'  => 'for screen readers',
			'logo-cloud'    => 'shown',
		);
		if ( class_exists( 'WooCommerce' ) ) {
			// The shop is empty: Product Hero has nothing to show, and the section after it has a heading of level 2.
			$patterns += array(
				'shop-home'            => 'for screen readers',
				'shop-product-hero'    => 'shown',
				'shop-home-story'      => 'left out',
				'shop-home-index'      => 'left out',
				'shop-home-letter'     => 'left out',
				'shop-home-price-list' => 'left out',
				'shop-home-newest'     => 'left out',
			);
		}

		foreach ( $patterns as $pattern => $title ) {
			ob_start();
			include get_theme_file_path( "patterns/$pattern.php" );
			$html = $this->assert_title( $title, $this->page_with( ob_get_clean() ), $pattern );
			$this->assertSame( 1, substr_count( $html, '<h1' ), $pattern );
		}
	}

	/**
	 * The product hero brings the title only while it has a product, also through a
	 * pattern reference and a synced pattern.
	 *
	 * @group shop
	 */
	public function test_a_product_hero_takes_the_place_of_the_title_while_it_has_a_product() {
		ob_start();
		include get_theme_file_path( 'patterns/shop-product-hero.php' );
		$hero   = ob_get_clean();
		$synced = self::factory()->post->create(
			array(
				'post_type'    => 'wp_block',
				'post_content' => wp_slash( $hero ),
			)
		);
		$pages  = array(
			$this->page_with( $hero ),
			$this->page_with( '<!-- wp:pattern {"slug":"base-layr/shop-product-hero"} /-->' ),
			$this->page_with( '<!-- wp:block {"ref":' . $synced . '} /-->' ),
		);
		foreach ( $pages as $page ) {
			$this->assert_title( 'shown', $page, 'empty shop' );
		}

		$product = new WC_Product_Simple();
		$product->set_props(
			array(
				'name'          => 'Brass holder',
				'regular_price' => 32,
			)
		);
		$product->save();
		foreach ( $pages as $page ) {
			$this->assert_title( 'left out', $page, 'product' );
		}

		$product->set_status( 'draft' );
		$product->save();
		foreach ( $pages as $page ) {
			$this->assert_title( 'shown', $page, 'draft' );
		}
	}

	/**
	 * A synced pattern counts as the blocks it shows, where it shows them.
	 */
	public function test_a_synced_pattern_counts_as_what_it_shows() {
		$synced = array();
		foreach ( array( 1, 2 ) as $level ) {
			$synced[ $level ] = self::factory()->post->create(
				array(
					'post_type'    => 'wp_block',
					'post_content' => wp_slash( $this->section( $this->heading( $level ) ) ),
				)
			);
		}

		$this->assert_title( 'left out', $this->page_with( '<!-- wp:block {"ref":' . $synced[1] . '} /-->' ) );
		$this->assert_title( 'for screen readers', $this->page_with( '<!-- wp:block {"ref":' . $synced[2] . '} /-->' ) );
		$this->assert_title( 'shown', $this->page_with( '<!-- wp:block {"ref":' . $synced[1] . ',"metadata":{"blockVisibility":false}} /-->' ), 'hidden' );
		// WordPress shows a synced pattern on every screen size, whatever its setting says. Only the group inside can be hidden on one.
		$this->assert_title( 'left out', $this->page_with( '<!-- wp:block {"ref":' . $synced[1] . ',"metadata":{"blockVisibility":{"viewport":{"desktop":false}}}} /-->' ), 'not hidden on desktop' );
		wp_update_post(
			array(
				'ID'           => $synced[1],
				'post_content' => wp_slash( $this->section( '', ',"metadata":{"blockVisibility":{"viewport":{"desktop":false}}}' ) ),
			)
		);
		$this->assert_title( 'shown', $this->page_with( '<!-- wp:block {"ref":' . $synced[1] . '} /-->' ), 'hidden on desktop' );
	}

	/**
	 * Every part of a page with page breaks has a heading of its own.
	 */
	public function test_each_part_of_a_page_with_page_breaks_is_looked_at() {
		$page = $this->page_with( $this->section() . '<!-- wp:nextpage --><!--nextpage--><!-- /wp:nextpage --><!-- wp:paragraph --><p>Words</p><!-- /wp:paragraph -->' );

		$this->assert_title( 'left out', $page );
		$this->assert_title( 'shown', add_query_arg( 'page', 2, get_permalink( $page ) ) );
	}

	/**
	 * Plugins for members put a note in the place of the content.
	 */
	public function test_content_that_a_plugin_replaces_keeps_the_title() {
		$page = $this->page_with( $this->section() );
		$note = static function () {
			return '<p>Members only</p>';
		};
		add_filter( 'the_content', $note, 99 );

		$this->assert_title( 'shown', $page );
	}

	/**
	 * A preview shows what is not saved yet.
	 */
	public function test_a_preview_goes_by_what_it_shows() {
		$text = '<!-- wp:paragraph --><p>Words</p><!-- /wp:paragraph -->';
		foreach ( array( array( $text, $this->section(), 'shown', 'left out' ), array( $this->section(), $text, 'left out', 'shown' ) ) as list( $saved, $autosaved, $before, $after ) ) {
			$page = $this->page_with( $saved, array( 'post_author' => get_current_user_id() ) );
			wp_create_post_autosave(
				array(
					'post_ID'      => $page,
					'post_type'    => 'page',
					'post_title'   => 'The page',
					'post_content' => wp_slash( $autosaved ),
					'post_excerpt' => '',
				)
			);

			$this->assert_title( $before, $page );
			$_GET['preview_id']    = $page;
			$_GET['preview_nonce'] = wp_create_nonce( 'post_preview_' . $page );
			_show_post_preview();
			$this->assert_title( $after, add_query_arg( 'preview', 'true', get_permalink( $page ) ) );
			remove_filter( 'the_preview', '_set_preview' );
			unset( $_GET['preview_id'], $_GET['preview_nonce'] );
		}
	}

	/**
	 * Behind a password the content, and so its heading, is not there.
	 */
	public function test_a_page_behind_a_password_keeps_its_title() {
		$page = $this->page_with( $this->section(), array( 'post_password' => 'open' ) );
		$html = $this->visited_markup( $page );

		$this->assertMatchesRegularExpression( '#<h1[^>]*>[^<]*The page</h1>#', $html );
		$this->assertStringNotContainsString( 'padding-top:0 !important', $html );
	}

	/**
	 * A template that the owner changed or picked is the one that shows. Its title
	 * goes only where the content is right below it.
	 */
	public function test_templates_of_the_owner_are_kept() {
		$title   = '<!-- wp:post-title {"level":1} /-->';
		$content = '<!-- wp:post-content /-->';
		$text    = '<!-- wp:paragraph --><p>Between</p><!-- /wp:paragraph -->';
		$page    = $this->page_with( $this->section() );

		$this->save_main( 'page', $title . $content . $text );
		$html = $this->assert_title( 'left out', $page );
		$this->assertStringContainsString( 'Sidebar', $html );
		$this->assertStringContainsString( 'Between', $html );

		$picked = $this->page_with( $this->section() );
		update_post_meta( $picked, '_wp_page_template', 'wide' );
		foreach ( array(
			'text between'               => $title . $text . $content,
			'a heading between'          => $title . $this->heading() . $content,
			'text above'                 => $text . $title . $content,
			'the content in a group'     => $title . '<!-- wp:group --><div class="wp-block-group">' . $content . '</div><!-- /wp:group -->',
			'a page after empty content' => $title . '<!-- wp:post-content {"metadata":{"blockVisibility":false}} /-->' . $this->section(),
			'content hidden on phones'   => $title . '<!-- wp:post-content {"metadata":{"blockVisibility":{"viewport":{"mobile":false}}}} /-->',
		) as $message => $inside ) {
			$this->save_main( 'wide', $inside );
			$html = $this->assert_title( 'shown', $picked, $message );
			$this->assertStringContainsString( 'Sidebar', $html, $message );
		}

		$this->save_main( 'wide', $title . $content );
		$this->assert_title( 'left out', $picked, 'picked' );
	}

	/**
	 * Empty content leaves the title alone, whatever comes after it.
	 */
	public function test_what_follows_the_content_does_not_count() {
		$this->save_main( 'page', '<!-- wp:post-title {"level":1} /--><!-- wp:post-content /--><!-- wp:group --><div class="wp-block-group">' . $this->section() . '</div><!-- /wp:group -->' );

		$this->assert_title( 'shown', $this->page_with( '<!-- wp:paragraph --><p></p><!-- /wp:paragraph -->' ) );
	}

	/**
	 * Without a title, the first one in the content is the heading of the section.
	 */
	public function test_a_page_without_a_title_keeps_the_titles_in_its_content() {
		self::factory()->post->create( array( 'post_title' => 'A post' ) );
		$list = '<!-- wp:query {"query":{"perPage":1,"postType":"post","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title {"level":1} /--><!-- /wp:post-template --></div><!-- /wp:query -->';

		$this->assertMatchesRegularExpression( '#<h1[^>]*>A post</h1>#', $this->visited_markup( $this->page_with( $this->section( $list ), array( 'post_title' => '' ) ) ) );
	}

	/**
	 * A page without its title looks like one with Page, No Title: no space above
	 * the content, and its images load the same way.
	 */
	public function test_a_page_without_its_title_is_like_page_no_title() {
		$images = '';
		for ( $i = 1; $i < 6; $i++ ) {
			$images .= '<!-- wp:image --><figure class="wp-block-image"><img src="https://example.com/' . $i . '.png" alt="" width="900" height="600"/></figure><!-- /wp:image -->';
		}
		$page        = $this->page_with( $this->section( $this->heading() . $images ) );
		$start_again = static function () {
			wp_increase_content_media_count( -wp_increase_content_media_count( 0 ) );
			wp_high_priority_element_flag( true );
		};

		$start_again();
		$own = $this->assert_title( 'left out', $page );
		update_post_meta( $page, '_wp_page_template', 'page-no-title' );
		$start_again();
		$picked = $this->visited_markup( $page );
		$this->assertStringEndsWith( '//page-no-title', $GLOBALS['_wp_current_template_id'] );

		$this->assertMatchesRegularExpression( '#<main [^>]*style="margin-top:0;padding-top:var\(--wp--preset--spacing--60\);padding-top:0 !important"[^>]*><div [^>]*wp-block-post-content#', $own );
		preg_match_all( '#<img[^>]*>#', $own, $own_images );
		preg_match_all( '#<img[^>]*>#', $picked, $picked_images );
		$this->assertStringContainsString( 'loading="lazy"', implode( '', $picked_images[0] ) );
		$this->assertStringContainsString( 'fetchpriority="high"', implode( '', $picked_images[0] ) );
		$this->assertSame( $picked_images, $own_images );
	}

	/**
	 * The title that only screen readers get has no link, and a template whose
	 * title is not the main heading keeps it.
	 */
	public function test_the_title_for_screen_readers_is_a_main_heading_without_a_link() {
		$page = $this->page_with( $this->section( $this->heading( 2 ) ) );

		$this->save_main( 'page', '<!-- wp:post-title {"level":1,"isLink":true} /--><!-- wp:post-content /-->' );
		$this->assert_title( 'for screen readers', $page );

		$this->save_main( 'page', '<!-- wp:post-title {"level":2} /--><!-- wp:post-content /-->' );
		$html = $this->visited_markup( $page );
		$this->assertMatchesRegularExpression( '#<h2[^>]*>The page</h2>#', $html );
		$this->assertStringNotContainsString( 'padding-top:0 !important', $html );
	}

	/**
	 * Lists of pages, posts and feeds keep every title.
	 */
	public function test_only_the_page_itself_loses_its_title() {
		$template = '<!-- wp:group {"tagName":"%s"} --><%1$s class="wp-block-group"><!-- wp:post-title {"level":1} /--><!-- wp:post-content /--></%1$s><!-- /wp:group -->';
		$page     = $this->page_with( $this->section() );
		$other    = $this->page_with( $this->section(), array( 'post_title' => 'Another page' ) );
		$post     = $this->page_with( $this->section(), array( 'post_type' => 'post' ) );
		$list     = '<!-- wp:query {"query":{"perPage":9,"postType":"page","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template -->%s<!-- /wp:post-template --></div><!-- /wp:query -->';

		$this->go_to( get_permalink( $page ) );
		the_post();
		$this->assertStringNotContainsString( 'The page', do_blocks( sprintf( $template, 'main' ) ) );
		$this->assertStringContainsString( 'The page', do_blocks( sprintf( $list, sprintf( $template, 'div' ) ) ) );
		$this->assertStringContainsString( 'Another page', do_blocks( sprintf( $list, sprintf( $template, 'main' ) ) ) );

		$this->go_to( get_permalink( $post ) );
		the_post();
		$this->assertStringContainsString( 'The page', do_blocks( sprintf( $template, 'main' ) ) );

		$this->go_to( add_query_arg( 'feed', 'rss2', get_permalink( $page ) ) );
		the_post();
		$this->assertTrue( is_page() );
		$this->assertStringContainsString( 'The page', do_blocks( sprintf( $template, 'main' ) ) );
	}

	/**
	 * A static front page has its own template, without a title.
	 */
	public function test_the_front_page_keeps_its_template() {
		$this->set_home( $this->page_with( $this->section() ) );
		$html = $this->visited_markup( home_url( '/' ) );

		$this->assertStringEndsWith( '//front-page', $GLOBALS['_wp_current_template_id'] );
		$this->assertSame( 1, substr_count( $html, '<h1' ) );
		$this->assertStringNotContainsString( 'padding-top:0 !important', $html );
	}

	/**
	 * The Pages template of a child theme is the one that shows.
	 */
	public function test_a_child_theme_keeps_its_pages_template() {
		$with_section = $this->page_with( $this->section() );
		$with_text    = $this->page_with( '<!-- wp:paragraph --><p>Words</p><!-- /wp:paragraph -->' );
		register_theme_directory( __DIR__ . '/themes' );
		foreach ( array(
			'stylesheet'      => 'base-layr-child',
			'stylesheet_root' => __DIR__ . '/themes',
		) as $option => $value ) {
			add_filter(
				'pre_option_' . $option,
				static function () use ( $value ) {
					return $value;
				},
				20
			);
		}
		wp_set_template_globals();
		$this->assertTrue( is_child_theme() );

		$this->assertStringContainsString( 'From the child theme', $this->assert_title( 'left out', $with_section ) );
		$this->assertStringContainsString( 'From the child theme', $this->assert_title( 'shown', $with_text ) );

		remove_all_filters( 'pre_option_stylesheet', 20 );
		remove_all_filters( 'pre_option_stylesheet_root', 20 );
		wp_set_template_globals();
	}

	/**
	 * The window Choose a pattern of a new page lists these patterns.
	 */
	public function test_a_new_page_is_offered_full_pages() {
		$offered = array();
		foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
			if ( str_starts_with( $pattern['name'], 'base-layr/' ) && in_array( 'core/post-content', $pattern['blockTypes'] ?? array(), true ) && in_array( 'page', $pattern['postTypes'] ?? array(), true ) ) {
				$offered[] = $pattern['name'];
			}
		}

		$pages = array( 'base-layr/page-about', 'base-layr/page-contact', 'base-layr/page-event', 'base-layr/page-home', 'base-layr/page-pricing', 'base-layr/page-services', 'base-layr/page-work' );
		if ( class_exists( 'WooCommerce' ) ) {
			array_push( $pages, 'base-layr/shop-home', 'base-layr/shop-home-story', 'base-layr/shop-home-index', 'base-layr/shop-home-letter', 'base-layr/shop-home-price-list', 'base-layr/shop-home-newest' );
		}
		$this->assertEqualsCanonicalizing( $pages, $offered );
	}

	/**
	 * The shop templates are listed by name, so a new one is easy to forget. Only the
	 * account template has no block of WooCommerce: its content is the page's.
	 *
	 * @group no-shop
	 */
	public function test_every_template_made_for_a_shop_is_left_out_without_one() {
		$listed          = wp_list_pluck( array_merge( get_block_templates(), get_block_templates( array(), 'wp_template_part' ) ), 'slug' );
		$made_for_a_shop = array( 'page-my-account' );
		$left_out        = array();
		foreach ( array_merge( glob( get_theme_file_path( 'templates/*.html' ) ), glob( get_theme_file_path( 'parts/*.html' ) ) ) as $file ) {
			$slug = basename( $file, '.html' );
			if ( str_contains( $this->with_patterns_and_parts( implode( '', file( $file ) ) ), '<!-- wp:woocommerce/' ) ) {
				$made_for_a_shop[] = $slug;
			}
			if ( ! in_array( $slug, $listed, true ) ) {
				$left_out[] = $slug;
			}
		}
		$this->assertEqualsCanonicalizing( $made_for_a_shop, $left_out );
	}

	/**
	 * A post needs no title, and then its date is the only way in.
	 */
	public function test_a_post_without_a_title_can_be_opened_from_a_list() {
		$untitled = self::factory()->post->create( array( 'post_title' => '' ) );
		$this->go_to( home_url( '/' ) );

		$this->assertStringContainsString( 'href="' . get_permalink( $untitled ) . '"', do_blocks( '<!-- wp:pattern {"slug":"base-layr/hidden-posts-grid"} /-->' ) );
	}

	/**
	 * A blog without posts and an empty category have no word to change.
	 */
	public function test_an_empty_list_of_posts_suggests_another_word_to_a_search_only() {
		$shown = static function () {
			ob_start();
			include get_theme_file_path( 'patterns/hidden-posts-grid.php' );
			return do_blocks( ob_get_clean() );
		};

		$this->go_to( home_url( '/' ) );
		$this->assertStringContainsString( 'Nothing here yet', $shown() );
		$this->assertStringNotContainsString( 'another word', $shown() );

		$this->go_to( add_query_arg( 's', 'nothing', home_url( '/' ) ) );
		$this->assertStringContainsString( 'Try another word.', $shown() );
	}

	/**
	 * Show the pattern Latest Posts.
	 *
	 * @param string $link Address that the owner gave the button.
	 * @return string
	 */
	private function latest_posts( $link = '#' ) {
		ob_start();
		include get_theme_file_path( 'patterns/latest-posts.php' );
		return do_blocks( str_replace( 'href="#"', 'href="' . $link . '"', ob_get_clean() ) );
	}

	/**
	 * The newest three show, and a sticky post does not go before them.
	 */
	public function test_latest_posts_are_the_three_newest() {
		$posts = array();
		foreach ( array( 'Oldest', 'Second', 'Third', 'Newest' ) as $i => $title ) {
			$posts[] = self::factory()->post->create(
				array(
					'post_title' => $title,
					'post_date'  => '2026-01-0' . ( $i + 1 ) . ' 10:00:00',
				)
			);
		}
		stick_post( $posts[0] );
		$html = $this->latest_posts();

		preg_match_all( '#<h3[^>]*><a[^>]*>(.*?)</a></h3>#', $html, $titles );
		$this->assertSame( array( 'Newest', 'Third', 'Second' ), $titles[1] );
		$this->assertStringNotContainsString( 'Nothing here yet', $html );
	}

	/**
	 * Without posts there is a word about it, and no way to a page without any.
	 */
	public function test_latest_posts_say_so_when_there_are_none() {
		self::factory()->post->create( array( 'post_status' => 'draft' ) );
		$html = $this->latest_posts();

		$this->assertStringContainsString( 'Nothing here yet', $html );
		$this->assertStringNotContainsString( 'See all posts', $html );
	}

	/**
	 * The page for posts is often chosen, changed or deleted after the pattern is added.
	 */
	public function test_the_button_of_latest_posts_finds_the_page_for_posts() {
		self::factory()->post->create();
		$this->assertStringContainsString( 'href="' . home_url( '/' ) . '"', $this->latest_posts(), 'posts on the homepage' );

		$this->set_home( $this->create_page( 'welcome' ) );
		$this->assertStringNotContainsString( 'See all posts', $this->latest_posts(), 'no page for posts' );
		$this->assertStringContainsString( 'href="https://example.com/news"', $this->latest_posts( 'https://example.com/news' ), 'a link of the owner' );

		$blog = $this->create_page( 'journal' );
		update_option( 'page_for_posts', $blog );
		$this->assertStringContainsString( 'href="' . get_permalink( $blog ) . '"', $this->latest_posts(), 'a page for posts' );

		wp_update_post(
			array(
				'ID'          => $blog,
				'post_status' => 'draft',
			)
		);
		$this->assertStringNotContainsString( 'See all posts', $this->latest_posts(), 'a page that is not public' );
	}

	/**
	 * Other buttons keep the link they have, also one that leads nowhere yet.
	 */
	public function test_other_buttons_keep_their_link() {
		$button = '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Words</a></div>';

		$this->assertSame( $button, trim( do_blocks( '<!-- wp:button -->' . $button . '<!-- /wp:button -->' ) ) );
	}

	/**
	 * A picture in a pattern is a file of the theme, so a page loads nothing from another server.
	 *
	 * The first release of 1.1.0 had drawings. Pages made with it point to them, so they have to stay.
	 */
	public function test_pictures_in_patterns_are_files_of_the_theme() {
		$pictures = array();
		foreach ( glob( get_theme_file_path( 'patterns/*.php' ) ) as $file ) {
			preg_match_all( '#assets/pictures/[^\']+#', implode( '', file( $file ) ), $found );
			$pictures = array_merge( $pictures, $found[0] );
		}
		$files = array_map(
			static function ( $file ) {
				return 'assets/pictures/' . basename( $file );
			},
			glob( get_theme_file_path( 'assets/pictures/*' ) )
		);

		$drawings = array( 'arch', 'garden', 'hills', 'houses', 'plan', 'room' );
		foreach ( $drawings as $drawing ) {
			$pictures[] = 'assets/pictures/' . $drawing . '.svg';
		}

		$this->assertEqualsCanonicalizing( $files, array_values( array_unique( $pictures ) ) );
	}

	/**
	 * Shop patterns are made of blocks that only WooCommerce has.
	 *
	 * @group no-shop
	 */
	public function test_shop_patterns_are_not_offered_without_a_shop() {
		$names = wp_list_pluck( WP_Block_Patterns_Registry::get_instance()->get_all_registered(), 'name' );

		$this->assertContains( 'base-layr/hero', $names );
		$this->assertSame( array(), preg_grep( '#^base-layr/shop-#', $names ) );
	}

	/**
	 * Saved pages keep their shop blocks when WooCommerce is turned off. WordPress
	 * then prints the title of the page in the place of a product.
	 *
	 * @group no-shop
	 */
	public function test_saved_shop_pages_say_nothing_untrue_without_a_shop() {
		$name     = '<!-- wp:post-title {"level":2,"isLink":true} /-->';
		$list     = '<!-- wp:woocommerce/product-collection {"className":"base-layr-index"} --><div class="wp-block-woocommerce-product-collection base-layr-index"><!-- wp:woocommerce/product-template -->' . $name . '<!-- /wp:woocommerce/product-template --></div><!-- /wp:woocommerce/product-collection -->';
		$terms    = '<!-- wp:terms-query {"termQuery":{"perPage":4,"taxonomy":"product_cat","order":"desc","orderBy":"count","include":[7],"hideEmpty":true,"showNested":false,"inherit":false}} --><div class="wp-block-terms-query"><!-- wp:term-template --><!-- wp:term-name /-->' . $list . '<!-- /wp:term-template --></div><!-- /wp:terms-query -->';
		$words    = static function ( $text ) {
			return "<!-- wp:paragraph --><p>$text</p><!-- /wp:paragraph -->";
		};
		$group    = static function ( $inside, $class_name ) {
			return '<!-- wp:group {"align":"full","className":"' . $class_name . '"} --><div class="wp-block-group alignfull ' . $class_name . '">' . $inside . '</div><!-- /wp:group -->';
		};
		$sentence = $group( $words( 'What people buy most:' ) . $list, 'base-layr-letter-line base-layr-shop-section' );

		$latest = $group( $this->heading( 2 ) . $this->button_to( home_url( '/' ) ), 'base-layr-shop-heading' ) . $list;

		$html = $this->assert_title( 'left out', $this->page_with( $group( $this->heading() . $words( 'Owner' ) . $sentence . $terms . $latest, 'letter' ) ) );
		$this->assertStringNotContainsString( 'base-layr-shop-heading', $html );
		$this->assertStringContainsString( 'Owner', $html );
		$this->assertStringNotContainsString( 'What people buy most', $html );
		$this->assertStringNotContainsString( '<h2 class="wp-block-post-title', $html );
		$this->assertStringNotContainsString( 'wp-block-terms-query', $html );

		// The product hero of an earlier version, with the title of the product as the main heading.
		$hero = $group( '<!-- wp:woocommerce/single-product {"productId":5} --><div class="wp-block-woocommerce-single-product"><!-- wp:post-title {"level":1,"isLink":true} /-->' . $words( 'Buy it now' ) . '</div><!-- /wp:woocommerce/single-product -->', 'base-layr-shop-section' );
		$html = $this->assert_title( 'left out', $this->page_with( $hero ) );
		$this->assertSame( 1, substr_count( $html, '<h1' ) );
		$this->assertStringContainsString( 'Buy it now', $html );
	}

	/**
	 * The markup of a button.
	 *
	 * @param string $url        Address.
	 * @param string $class_name Class of the block around it.
	 * @return string
	 */
	private function button_to( $url, $class_name = '' ) {
		return '<!-- wp:buttons {"className":"' . $class_name . '"} --><div class="wp-block-buttons ' . $class_name . '"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . $url . '">See all products</a></div><!-- /wp:button --></div><!-- /wp:buttons -->';
	}

	/**
	 * Data for test_the_words_of_the_owner_stay_without_a_shop().
	 *
	 * @return array[]
	 */
	public function data_sections_without_a_shop() {
		$group   = static function ( $inside, $class_name ) {
			return '<!-- wp:group {"className":"' . $class_name . '"} --><div class="wp-block-group ' . $class_name . '">' . $inside . '</div><!-- /wp:group -->';
		};
		$text    = static function ( $words ) {
			return "<!-- wp:paragraph --><p>$words</p><!-- /wp:paragraph -->";
		};
		$list    = static function ( $collection = '' ) {
			$attributes = $collection ? ' {"collection":"woocommerce/product-collection/' . $collection . '"}' : '';
			return "<!-- wp:woocommerce/product-collection$attributes -->" . '<div class="wp-block-woocommerce-product-collection"><!-- wp:post-title {"level":3} /--></div><!-- /wp:woocommerce/product-collection -->';
		};
		$title   = $this->heading( 2 );
		$own     = $text( 'Owner' );
		$picture = '<!-- wp:image --><figure class="wp-block-image"><img src="https://example.com/oak.jpg" alt="Oak"/></figure><!-- /wp:image -->';
		$link    = $this->button_to( '/the-shop/' );
		$heading = $group( $title . $link, 'base-layr-shop-heading' );
		$letter  = 'base-layr-letter-line base-layr-shop-section';
		$hero    = '<!-- wp:woocommerce/single-product {"productId":5} --><div class="wp-block-woocommerce-single-product"><!-- wp:post-title {"level":1,"isLink":true} /-->' . $text( 'Buy it now' ) . '</div><!-- /wp:woocommerce/single-product -->';

		$typed   = '<!-- wp:heading --><h2 class="wp-block-heading">Turned by hand</h2><!-- /wp:heading -->' . $own . '<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>Oiled twice</li><!-- /wp:list-item --></ul><!-- /wp:list -->' . $picture . $this->button_to( '/visit/' ) . '<!-- wp:paragraph --><p><img class="wp-image-5" src="https://example.com/inline.jpg" alt=""/></p><!-- /wp:paragraph -->';
		$stays   = array( 'Turned by hand', 'Owner', 'Oiled twice', 'oak.jpg', 'inline.jpg', 'href="/visit/"' );
		$prints  = '<!-- wp:woocommerce/product-image /--><!-- wp:post-title {"level":3} /--><!-- wp:woocommerce/product-price /--><!-- wp:post-excerpt /-->';
		$column  = static function ( $inside, $class_name ) {
			return '<!-- wp:column --><div class="wp-block-column ' . $class_name . '">' . $inside . '</div><!-- /wp:column -->';
		};
		$product = static function ( $beside, $in_picture_column = '' ) use ( $column, $prints ) {
			return '<!-- wp:woocommerce/single-product {"productId":5} --><div class="wp-block-woocommerce-single-product"><!-- wp:columns --><div class="wp-block-columns">' . $column( '<!-- wp:woocommerce/product-image /-->' . $in_picture_column, 'picture-column' ) . $column( $prints . $beside, 'text-column' ) . '</div><!-- /wp:columns --></div><!-- /wp:woocommerce/single-product -->';
		};
		$loop    = static function ( $above ) {
			return '<!-- wp:woocommerce/product-collection --><div class="wp-block-woocommerce-product-collection">' . $above . '<!-- wp:woocommerce/product-template --><!-- wp:post-title {"level":3} /--><!-- wp:paragraph --><p>On each card</p><!-- /wp:paragraph --><!-- /wp:woocommerce/product-template --><!-- wp:query-pagination --><!-- wp:query-pagination-numbers /--><!-- /wp:query-pagination --><!-- wp:woocommerce/product-collection-no-results --><!-- wp:paragraph --><p>No products yet</p><!-- /wp:paragraph --><!-- /wp:woocommerce/product-collection-no-results --></div><!-- /wp:woocommerce/product-collection -->';
		};
		$posts   = '<!-- wp:query {"queryId":1,"query":{"perPage":3,"postType":"page","order":"desc","orderBy":"date","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title {"level":4} /--><!-- /wp:post-template --></div><!-- /wp:query -->';
		$badge   = '<!-- wp:paragraph {"className":"is-style-badge-secondary"} --><p class="is-style-badge-secondary">The one to start with</p><!-- /wp:paragraph -->';
		$photo   = '<!-- wp:group {"style":{"background":{"backgroundImage":{"url":"https://example.com/photo.jpg","source":"file"}}}} --><div class="wp-block-group"></div><!-- /wp:group -->';
		$only    = str_replace( '<div class="wp-block-group"></div>', '<div class="wp-block-group"><!-- wp:post-title {"level":3} /--></div>', $photo )
			. '<!-- wp:group --><div class="wp-block-group"><!-- wp:embed {"url":"https://video.example.com/1"} --><figure class="wp-block-embed"><div class="wp-block-embed__wrapper">https://video.example.com/1</div></figure><!-- /wp:embed --></div><!-- /wp:group -->'
			. '<!-- wp:social-links --><ul class="wp-block-social-links"><!-- wp:social-link {"url":"https://example.com/us","service":"chain"} /--></ul><!-- /wp:social-links -->'
			. '<!-- wp:group --><div class="wp-block-group"><!-- wp:search {"label":"Find"} /--></div><!-- /wp:group -->'
			. '<!-- wp:group --><div class="wp-block-group"><!-- wp:avatar {"userId":1} /--></div><!-- /wp:group -->';
		$printed = array( '<h3', 'No products yet', 'picture-column', 'wp-block-post-excerpt', 'wp-block-woocommerce' );
		$inside  = '<!-- wp:woocommerce/product-meta --><div class="wp-block-woocommerce-product-meta"><!-- wp:group --><div class="wp-block-group">SKU<!-- wp:post-terms {"term":"product_tag"} /--></div><!-- /wp:group --></div><!-- /wp:woocommerce/product-meta --><!-- wp:woocommerce/product-image --><!-- wp:woocommerce/product-sale-badge /-->' . $own . '<!-- /wp:woocommerce/product-image -->';
		$bound   = str_replace( '"className"', '"metadata":{"bindings":{"content":{"source":"core/pattern-overrides"}}},"className"', $badge );

		return array(
			'words beside a product'        => array( $product( $typed ), array_merge( $stays, array( 'text-column' ) ), $printed ),
			'words above products'          => array( $loop( $typed ), array_merge( $stays, array( 'On each card' ) ), $printed ),
			'what is only in attributes'    => array( $product( $only ), array( 'photo.jpg', 'https://video.example.com/1', 'wp-social-link', 'type="search"', 'avatar-' ), $printed ),
			'a box with a picture outside'  => array( str_replace( '<div class="wp-block-group"></div>', '<div class="wp-block-group">' . $list() . '</div>', $photo ), array( 'photo.jpg' ), array( '<h3' ) ),
			'words of ours on another page' => array( $product( $badge ), array( 'The one to start' ), $printed ),
			'words in blocks of a product'  => array( $product( $inside ), array( 'Owner', 'SKU' ), array( 'picture-column', 'wp-block-post-terms' ) ),
			'words of a pattern in a hero'  => array( $group( $product( $bound ), 'base-layr-shop-section' ), array( 'The one to start' ), $printed ),
			'words beside a hero'           => array( $group( $product( $badge . $typed ), 'base-layr-shop-section' ), array_merge( $stays, array( 'base-layr-shop-section', 'The one to start' ) ), $printed ),
			'words above a featured list'   => array( $group( $title . str_replace( '<!-- wp:woocommerce/product-collection -->', '<!-- wp:woocommerce/product-collection {"collection":"woocommerce/product-collection/featured"} -->', $loop( $typed ) ), 'base-layr-shop-section' ), $stays, $printed ),
			'a hero as it was'              => array( $group( $product( $badge ), 'base-layr-shop-section' ), array(), array( '<div', 'The one to start' ) ),
			'a product alone in boxes'      => array( $group( $group( $product( '' ), 'inner' ) . '<!-- wp:columns --><div class="wp-block-columns">' . $column( $product( '' ), 'first' ) . '</div><!-- /wp:columns -->', 'outer' ), array(), array( '<div' ) ),
			'a list of posts and a product' => array( $posts . $product( $posts ), array( '<h4 class="wp-block-post-title', 'text-column' ), $printed ),
			'products replaced'             => array( $group( $title . $text( 'Intro' ) . $title . $own . $picture, 'base-layr-shop-section' ), array( 'Words', 'Owner', 'oak.jpg' ), array() ),
			'a paragraph beside products'   => array( $group( $title . $text( 'Intro' ) . $list( 'featured' ) . $own, 'base-layr-shop-section' ), array( 'Words', 'Intro', 'Owner' ), array( '<h3' ) ),
			'a section as it was'           => array( $group( $title . $text( 'Intro' ) . $list( 'featured' ), 'base-layr-shop-section' ), array(), array( 'Words', 'Intro', '<h3' ) ),
			'the list below a letter'       => array( $group( $heading . $list(), 'base-layr-shop-section' ), array(), array( 'Words', 'See all products', '<h3' ) ),
			'a paragraph below a heading'   => array( $group( $heading . $list( 'best-sellers' ) . $own, 'base-layr-shop-section' ), array( 'Owner' ), array( 'Words', 'See all products', '<h3' ) ),
			'a heading without a list'      => array( $group( $heading . $own, 'more' ), array( 'Words', 'See all products', 'Owner' ), array() ),
			'a heading with another button' => array( $group( $group( $title . $this->button_to( '/visit/' ), 'base-layr-shop-heading' ) . $list(), 'more' ), array( 'Words', 'See all products' ), array( '<h3' ) ),
			'a heading without its button'  => array( $group( $group( $title, 'base-layr-shop-heading' ) . $list(), 'more' ), array( 'Words' ), array( '<h3' ) ),
			'a heading with a paragraph'    => array( $group( $group( $title . $link . $own, 'base-layr-shop-heading' ) . $list(), 'more' ), array( 'Words', 'Owner' ), array( '<h3' ) ),
			'a button below a list'         => array( $group( $group( $list(), 'columns' ) . $this->button_to( '/the-shop/', 'base-layr-shop-link' ) . $own, 'more' ), array( 'Owner' ), array( 'See all products', '<h3' ) ),
			'a sentence of a letter'        => array( $group( $text( 'What people buy most:' ) . $list( 'best-sellers' ), $letter ), array(), array( 'What people', '<h3' ) ),
			'a sentence with more words'    => array( $group( $text( 'What people buy most:' ) . $list( 'best-sellers' ) . $own, $letter ), array( 'Owner' ), array( 'What people', '<h3' ) ),
			'a hero with more words'        => array( $group( $hero . $own, 'base-layr-shop-section' ), array( '<h1', 'Owner', 'Buy it now' ), array() ),
		);
	}

	/**
	 * Only what the theme says about the shop goes with the shop.
	 *
	 * @group no-shop
	 * @dataProvider data_sections_without_a_shop
	 *
	 * @param string   $saved Saved markup.
	 * @param string[] $stays What shows.
	 * @param string[] $goes  What does not show.
	 */
	public function test_the_words_of_the_owner_stay_without_a_shop( $saved, $stays, $goes ) {
		$this->set_permalink_structure( '/%postname%/' );
		update_option( 'woocommerce_shop_page_id', $this->create_page( 'the-shop' ) );
		$this->go_to( get_permalink( $this->page_with( $saved ) ) );
		the_post();
		$html = do_blocks( $saved );

		foreach ( $stays as $words ) {
			$this->assertStringContainsString( $words, $html );
		}
		foreach ( $goes as $words ) {
			$this->assertStringNotContainsString( $words, $html );
		}
	}

	/**
	 * A synced pattern is looked into, also when it holds itself.
	 *
	 * @group no-shop
	 */
	public function test_the_words_in_a_synced_pattern_stay_without_a_shop() {
		$pattern = self::factory()->post->create( array( 'post_type' => 'wp_block' ) );
		wp_update_post(
			array(
				'ID'           => $pattern,
				'post_content' => wp_slash( '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph --><!-- wp:post-title {"level":3} /--><!-- wp:block {"ref":' . $pattern . '} /-->' ),
			)
		);
		$this->go_to( get_permalink( $this->page_with( 'Words' ) ) );
		the_post();
		$html = do_blocks( '<!-- wp:woocommerce/single-product --><div class="wp-block-woocommerce-single-product"><!-- wp:block {"ref":' . $pattern . '} /--></div><!-- /wp:woocommerce/single-product --><!-- wp:post-title {"level":4} /-->' );

		$this->assertStringContainsString( 'Owner', $html );
		$this->assertStringNotContainsString( '<h3', $html );
		$this->assertStringContainsString( '<h4', $html, 'What comes after the product is not in it.' );
	}

	/**
	 * What WordPress does not show elsewhere does not show in a product either.
	 *
	 * @group no-shop
	 * @testWith [{"post_status":"draft"}]
	 *           [{"post_status":"private"}]
	 *           [{"post_status":"trash"}]
	 *           [{"post_password":"secret"}]
	 *
	 * @param array $state What makes the pattern one that visitors may not see.
	 */
	public function test_a_synced_pattern_nobody_may_see_gives_nothing_without_a_shop( $state ) {
		$pattern = self::factory()->post->create(
			$state + array(
				'post_type'    => 'wp_block',
				'post_content' => '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->',
			)
		);

		foreach ( array( 'woocommerce/single-product', 'woocommerce/product-collection' ) as $name ) {
			$this->assertSame( '', do_blocks( "<!-- wp:$name --><div><!-- wp:block {\"ref\":$pattern} /--></div><!-- /wp:$name -->" ) );
		}
	}

	/**
	 * The title of the page stands in for the name of a product, once at most.
	 *
	 * @group no-shop
	 */
	public function test_a_page_has_one_main_heading_without_a_shop() {
		$hero = '<!-- wp:group {"align":"full","className":"base-layr-shop-section"} --><div class="wp-block-group alignfull base-layr-shop-section"><!-- wp:woocommerce/single-product {"productId":5} --><div class="wp-block-woocommerce-single-product"><!-- wp:post-title {"level":1,"isLink":true} /-->%s</div><!-- /wp:woocommerce/single-product --></div><!-- /wp:group -->';
		$own  = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';
		foreach ( array(
			'one'                      => sprintf( $hero, '' ),
			'two'                      => sprintf( $hero, '' ) . sprintf( $hero, $own ),
			'below the title'          => $own . sprintf( $hero, $own ),
			'below a heading'          => $this->section() . sprintf( $hero, '' ),
			'with a heading beside it' => sprintf( $hero, $this->heading() ),
		) as $name => $content ) {
			$html = $this->visited_markup( $this->page_with( $content ) );
			$this->assertSame( 1, substr_count( $html, '<h1' ), $name );
			$this->assertStringNotContainsString( 'data-base-layr-title', $html, $name );
			$this->assertSame( str_contains( $content, 'Owner' ), str_contains( $html, 'Owner' ), $name );
		}
	}

	/**
	 * Without the shop its pattern cannot be read, so the theme knows the start of
	 * each sentence by heart.
	 */
	public function test_the_sentences_of_a_letter_start_with_known_words() {
		$letter = file_get_contents( get_theme_file_path( 'patterns/shop-home-letter.php' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$code   = file_get_contents( get_theme_file_path( 'inc/no-woocommerce.php' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		preg_match_all( "#base-layr-letter-line[^\"]*\">.*?esc_html_e\( ('[^']+'), 'base-layr' \)#s", $letter, $starts );
		$this->assertCount( 3, $starts[1] );
		foreach ( $starts[1] as $start ) {
			$this->assertStringContainsString( "__( $start, 'base-layr' )", $code );
		}
	}
}
