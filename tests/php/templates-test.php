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
	 *
	 * @param string $markup Block markup.
	 * @return int[]
	 */
	private function heading_levels( $markup ) {
		preg_match_all( '#<!-- wp:(?:heading|post-title|query-title) (\{.*?\}) ?/?-->|<!-- wp:(?:heading|post-title|query-title) /?-->#', $markup, $found );
		return array_map(
			static function ( $attributes ) {
				return json_decode( $attributes, true )['level'] ?? 2;
			},
			$found[1]
		);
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
		$openers = array( 'hero', 'hero-split', 'page-home' );
		if ( class_exists( 'WooCommerce' ) ) {
			array_push( $openers, 'shop-product-hero', 'shop-home', 'shop-home-categories' );
		}

		foreach ( $openers as $opener ) {
			$levels = $this->heading_levels( $this->with_patterns_and_parts( '<!-- wp:pattern {"slug":"base-layr/' . $opener . '"} /-->' ) );
			$this->assertSame( 1, $levels[0], $opener );
			$this->assertNotContains( 1, array_slice( $levels, 1 ), $opener );
		}
	}

	/**
	 * These pages are shown under their title, which is the level 1 heading.
	 */
	public function test_pages_under_a_title_carry_on_from_it() {
		foreach ( array( 'page-about', 'page-pricing', 'page-contact' ) as $page ) {
			$levels = $this->heading_levels( $this->with_patterns_and_parts( '<!-- wp:pattern {"slug":"base-layr/' . $page . '"} /-->' ) );
			$this->assertNotContains( 1, $levels, $page );
			$above = 1;
			foreach ( $levels as $level ) {
				$this->assertLessThanOrEqual( $above + 1, $level, $page );
				$above = $level;
			}
		}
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

		$pages = array( 'base-layr/page-about', 'base-layr/page-contact', 'base-layr/page-home', 'base-layr/page-pricing' );
		if ( class_exists( 'WooCommerce' ) ) {
			array_push( $pages, 'base-layr/shop-home', 'base-layr/shop-home-categories' );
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
	 * Shop patterns are made of blocks that only WooCommerce has.
	 *
	 * @group no-shop
	 */
	public function test_shop_patterns_are_not_offered_without_a_shop() {
		$names = wp_list_pluck( WP_Block_Patterns_Registry::get_instance()->get_all_registered(), 'name' );

		$this->assertContains( 'base-layr/hero', $names );
		$this->assertSame( array(), preg_grep( '#^base-layr/shop-#', $names ) );
	}
}
