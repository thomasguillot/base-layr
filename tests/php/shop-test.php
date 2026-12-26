<?php
/**
 * Tests what the theme changes in a store.
 *
 * @package Base_Layr
 */

/**
 * Store tests.
 *
 * @group shop
 */
class Base_Layr_Shop_Test extends WP_UnitTestCase {

	/**
	 * Leave the tests out on a site without a store.
	 */
	public function set_up() {
		parent::set_up();
		if ( ! class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs WooCommerce.' );
		}
	}

	/**
	 * The header already links to these pages. A Navigation block without a menu
	 * renders the list on its own, past the filters that run before a block.
	 */
	public function test_page_lists_leave_out_the_cart_checkout_and_account() {
		foreach ( array( 'cart', 'checkout', 'myaccount' ) as $name ) {
			$page = self::factory()->post->create(
				array(
					'post_type'  => 'page',
					'post_title' => "Utility $name",
				)
			);
			update_option( "woocommerce_{$name}_page_id", $page );
		}
		self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'About us',
			)
		);

		foreach ( array( '<!-- wp:page-list /-->', '<!-- wp:navigation /-->' ) as $block ) {
			$html = do_blocks( $block );
			$this->assertStringContainsString( 'About us', $html );
			$this->assertStringNotContainsString( 'Utility', $html );
		}
	}

	/**
	 * A list prints a page under its parent, so a page under a hidden one would vanish with it.
	 */
	public function test_pages_under_the_account_stay_in_page_lists() {
		$create_page = static function ( $title, $parent_id ) {
			return self::factory()->post->create(
				array(
					'post_type'   => 'page',
					'post_title'  => $title,
					'post_parent' => $parent_id,
				)
			);
		};
		$account     = $create_page( 'Utility account', 0 );
		update_option( 'woocommerce_myaccount_page_id', $account );
		$create_page( 'Opening hours', $create_page( 'Help', $account ) );

		$html = do_blocks( '<!-- wp:page-list /-->' );
		$this->assertStringContainsString( 'Help', $html );
		$this->assertStringContainsString( 'Opening hours', $html );
		$this->assertStringNotContainsString( 'Utility', $html );

		$below_account = do_blocks( sprintf( '<!-- wp:page-list {"parentPageID":%d} /-->', $account ) );
		$this->assertStringContainsString( 'Help', $below_account );
	}

	/**
	 * Data for test_pages_load_the_shop_stylesheets_they_use().
	 *
	 * @return array[]
	 */
	public function data_pages_and_stylesheets() {
		return array(
			'an ordinary page'          => array( '', 'Hello', array( 'woocommerce' ) ),
			'the cart'                  => array( 'woocommerce_is_cart', '', array( 'woocommerce', 'woocommerce-checkout', 'woocommerce-account' ) ),
			'the checkout'              => array( 'woocommerce_is_checkout', '', array( 'woocommerce', 'woocommerce-checkout', 'woocommerce-account' ) ),
			'the account'               => array( 'woocommerce_is_account_page', '', array( 'woocommerce', 'woocommerce-account' ) ),
			'a second page with a cart' => array( '', '<!-- wp:woocommerce/cart /-->', array( 'woocommerce', 'woocommerce-checkout', 'woocommerce-account' ) ),
			'a page to track an order'  => array( '', '[woocommerce_order_tracking]', array( 'woocommerce', 'woocommerce-account' ) ),
		);
	}

	/**
	 * Each stylesheet comes after the one before it, because the later ones build on the first.
	 *
	 * @dataProvider data_pages_and_stylesheets
	 *
	 * @param string   $filter   WooCommerce filter that says which page this is, or nothing.
	 * @param string   $content  Content of the page.
	 * @param string[] $expected Stylesheets, in order.
	 */
	public function test_pages_load_the_shop_stylesheets_they_use( $filter, $content, $expected ) {
		$page = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => $content,
			)
		);
		if ( $filter ) {
			add_filter( $filter, '__return_true' );
		}
		$this->go_to( get_permalink( $page ) );

		unset( $GLOBALS['wp_styles'] );
		base_layr_enqueue_woocommerce_styles();

		$handles = array_map(
			static function ( $name ) {
				return 'base-layr-' . $name;
			},
			$expected
		);
		$this->assertSame( $handles, wp_styles()->queue );
	}

	/**
	 * Create a product.
	 *
	 * @param array $props Properties besides the name and the price.
	 * @return int Product ID.
	 */
	private function create_product( $props = array() ) {
		$product = new WC_Product_Simple();
		$product->set_props(
			array_merge(
				array(
					'name'          => 'Brass holder',
					'regular_price' => 32,
				),
				$props
			)
		);
		$product->save();
		delete_transient( 'wc_products_onsale' );

		return $product->get_id();
	}

	/**
	 * Show a pattern the way it was saved, or as it is inserted now.
	 *
	 * @param string $slug  Slug of the pattern, without the name of the theme.
	 * @param string $saved Saved markup, when there is some.
	 * @return string
	 */
	private function shown_pattern( $slug, $saved = '' ) {
		return trim( do_blocks( $saved ? $saved : $this->inserted_pattern( $slug ) ) );
	}

	/**
	 * Read the markup a pattern has when it is inserted.
	 *
	 * @param string $slug Slug of the pattern, without the name of the theme.
	 * @return string
	 */
	private function inserted_pattern( $slug ) {
		ob_start();
		include get_theme_file_path( "patterns/$slug.php" );
		return ob_get_clean();
	}

	/**
	 * Data for test_sections_wait_until_the_shop_has_something_for_them().
	 *
	 * @return array[]
	 */
	public function data_sections_and_what_they_need() {
		return array(
			'a featured product'   => array( 'shop-featured', array( 'featured' => true ) ),
			'a sold product'       => array( 'shop-best-sellers', array( 'total_sales' => 3 ) ),
			'a product on sale'    => array( 'shop-sale-banner', array( 'sale_price' => 20 ) ),
			'a category grid'      => array( 'shop-categories', array( 'category_ids' => 'Candles' ) ),
			'a category to choose' => array( 'shop-category-band', array( 'category_ids' => 'Candles' ) ),
			'a review'             => array( 'shop-reviews', array( 'review' => true ) ),
		);
	}

	/**
	 * A heading such as "On sale" over nothing is a promise the shop does not keep.
	 *
	 * @dataProvider data_sections_and_what_they_need
	 *
	 * @param string $slug  Slug of the pattern, without the name of the theme.
	 * @param array  $props What the product needs.
	 */
	public function test_sections_wait_until_the_shop_has_something_for_them( $slug, $props ) {
		$this->create_product();
		$this->assertSame( '', $this->shown_pattern( $slug ) );

		if ( isset( $props['category_ids'] ) ) {
			$props['category_ids'] = array( self::factory()->term->create( array( 'taxonomy' => 'product_cat' ) ) );
		}
		$product = $this->create_product( array_diff_key( $props, array( 'review' => true ) ) );
		if ( isset( $props['review'] ) ) {
			self::factory()->comment->create(
				array(
					'comment_post_ID' => $product,
					'comment_type'    => 'review',
				)
			);
		}

		$this->assertStringContainsString( '<h2', $this->shown_pattern( $slug ) );
	}

	/**
	 * A home page is often made before the first product, and is saved without one.
	 */
	public function test_a_home_page_made_in_an_empty_shop_fills_up_later() {
		$saved = $this->inserted_pattern( 'shop-home' );
		$empty = $this->shown_pattern( 'shop-home', $saved );
		$this->assertStringContainsString( 'No products yet', $empty );
		$this->assertStringNotContainsString( 'Shop by category', $empty );

		$this->create_product();

		$filled = $this->shown_pattern( 'shop-home', $saved );
		preg_match( '#<h1.*?</h1>#s', $filled, $title );
		$this->assertStringContainsString( 'Brass holder', $title[0] ?? '' );
		$this->assertStringNotContainsString( 'No products yet', $filled );
	}

	/**
	 * In a shop without products there are no filters to blame.
	 */
	public function test_an_empty_shop_does_not_ask_for_fewer_filters() {
		$this->go_to( get_post_type_archive_link( 'product' ) );
		$this->assertStringContainsString( 'No products yet', $this->shown_pattern( 'hidden-shop-products' ) );

		$this->create_product();
		$this->go_to( add_query_arg( 'min_price', 900, get_post_type_archive_link( 'product' ) ) );
		$this->assertStringContainsString( 'Try another word or fewer filters.', $this->shown_pattern( 'hidden-shop-products' ) );
	}

	/**
	 * A page a store takes out of the account menu must not come back as a card.
	 */
	public function test_account_cards_follow_the_account_menu() {
		add_filter(
			'woocommerce_account_menu_items',
			static function ( $items ) {
				unset( $items['edit-address'] );
				return $items;
			}
		);

		$cards = get_echo( 'do_action', array( 'woocommerce_account_dashboard' ) );
		$this->assertStringContainsString( wc_get_account_endpoint_url( 'orders' ), $cards );
		$this->assertStringNotContainsString( wc_get_account_endpoint_url( 'edit-address' ), $cards );
	}
}