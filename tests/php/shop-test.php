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
