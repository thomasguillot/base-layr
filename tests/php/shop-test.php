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
