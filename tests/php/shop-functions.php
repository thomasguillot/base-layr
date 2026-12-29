<?php
/**
 * Stands in for the functions that the shop patterns call and that are there with WooCommerce only.
 *
 * @package Base_Layr
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals
if ( ! function_exists( 'wc_get_page_permalink' ) ) {
	/**
	 * Returns the address of the shop.
	 *
	 * @return string
	 */
	function wc_get_page_permalink() {
		return home_url( '/shop/' );
	}

	/**
	 * Returns a product.
	 *
	 * @return int
	 */
	function base_layr_newest_product_id() {
		return 5;
	}

	/**
	 * Says that nobody chose a filter.
	 *
	 * @return bool
	 */
	function base_layr_is_product_list_filtered() {
		return false;
	}

	/**
	 * Returns two categories.
	 *
	 * @return int[]
	 */
	function base_layr_top_category_ids() {
		return array( 7, 8 );
	}

	/**
	 * Returns two categories, one with another below it.
	 *
	 * @return array[]
	 */
	function base_layr_category_families() {
		return array(
			7 => array( 7, 9 ),
			8 => array( 8 ),
		);
	}
}
