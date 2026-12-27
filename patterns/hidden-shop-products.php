<?php
/**
 * Title: Shop Products
 * Slug: base-layr/hidden-shop-products
 * Inserter: no
 * Description: The products of the current shop page: filters on one side, sorting and a grid of cards on the other.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

$base_layr_attributes = function_exists( 'wc_get_attribute_taxonomies' ) ? array_slice( wc_get_attribute_taxonomies(), 0, 3 ) : array();

$base_layr_no_results = array( __( 'No products yet', 'base-layr' ), __( 'The first ones will show here.', 'base-layr' ) );
if ( function_exists( 'base_layr_newest_product_id' ) && base_layr_newest_product_id() ) {
	$base_layr_filtered = base_layr_is_product_list_filtered();
	if ( is_search() ) {
		$base_layr_no_results = array( __( 'No products found', 'base-layr' ), $base_layr_filtered ? __( 'Try another word or fewer filters.', 'base-layr' ) : __( 'Try another word.', 'base-layr' ) );
	} elseif ( $base_layr_filtered ) {
		$base_layr_no_results = array( __( 'No products found', 'base-layr' ), __( 'Try fewer filters.', 'base-layr' ) );
	}
}
?>
<!-- wp:columns {"align":"wide","className":"base-layr-shop","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide base-layr-shop"><!-- wp:column {"width":"14rem"} -->
<div class="wp-block-column" style="flex-basis:14rem"><!-- wp:woocommerce/product-filters {"overlayMode":"mobile"} -->
<div class="wp-block-woocommerce-product-filters wc-block-product-filters"><!-- wp:heading {"fontSize":"base"} -->
<h2 class="wp-block-heading has-base-font-size"><?php esc_html_e( 'Filters', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-active -->
<div class="wp-block-woocommerce-product-filter-active"><!-- wp:woocommerce/product-filter-removable-chips -->
<div class="wp-block-woocommerce-product-filter-removable-chips wc-block-product-filter-removable-chips"></div>
<!-- /wp:woocommerce/product-filter-removable-chips -->

<!-- wp:woocommerce/product-filter-clear-button -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"wc-block-product-filter-clear-button is-style-ghost"} -->
<div class="wp-block-button wc-block-product-filter-clear-button is-style-ghost"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Clear filters', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:woocommerce/product-filter-clear-button --></div>
<!-- /wp:woocommerce/product-filter-active -->

<!-- wp:woocommerce/product-filter-taxonomy -->
<div class="wp-block-woocommerce-product-filter-taxonomy"><!-- wp:heading {"level":3,"fontSize":"sm"} -->
<h3 class="wp-block-heading has-sm-font-size"><?php esc_html_e( 'Category', 'base-layr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-taxonomy -->

<!-- wp:woocommerce/product-filter-price -->
<div class="wp-block-woocommerce-product-filter-price"><!-- wp:heading {"level":3,"fontSize":"sm"} -->
<h3 class="wp-block-heading has-sm-font-size"><?php esc_html_e( 'Price', 'base-layr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-price-slider -->
<div class="wp-block-woocommerce-product-filter-price-slider wc-block-product-filter-price-slider"></div>
<!-- /wp:woocommerce/product-filter-price-slider --></div>
<!-- /wp:woocommerce/product-filter-price -->

<?php foreach ( $base_layr_attributes as $base_layr_attribute ) : ?>
<!-- wp:woocommerce/product-filter-attribute {"attributeId":<?php echo (int) $base_layr_attribute->attribute_id; ?>} -->
<div class="wp-block-woocommerce-product-filter-attribute"><!-- wp:heading {"level":3,"fontSize":"sm"} -->
<h3 class="wp-block-heading has-sm-font-size"><?php echo esc_html( $base_layr_attribute->attribute_label ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-attribute -->

<?php endforeach; ?>
<!-- wp:woocommerce/product-filter-rating -->
<div class="wp-block-woocommerce-product-filter-rating"><!-- wp:heading {"level":3,"fontSize":"sm"} -->
<h3 class="wp-block-heading has-sm-font-size"><?php esc_html_e( 'Rating', 'base-layr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-rating -->

<!-- wp:woocommerce/product-filter-status -->
<div class="wp-block-woocommerce-product-filter-status"><!-- wp:heading {"level":3,"fontSize":"sm"} -->
<h3 class="wp-block-heading has-sm-font-size"><?php esc_html_e( 'Availability', 'base-layr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-status --></div>
<!-- /wp:woocommerce/product-filters --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"base-layr-shop-bar","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group base-layr-shop-bar"><!-- wp:woocommerce/product-results-count /-->

<!-- wp:woocommerce/catalog-sorting /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":0,"query":{"perPage":12,"pages":0,"offset":0,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":true,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":true,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":3,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"]} -->
<div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"is-style-card base-layr-product","style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card base-layr-product" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","aspectRatio":"1"} -->
<!-- wp:woocommerce/product-sale-badge {"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:group {"className":"base-layr-product-text","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group base-layr-product-text" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:post-title {"level":2,"isLink":true,"fontSize":"base","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:woocommerce/product-rating /-->

<!-- wp:group {"className":"base-layr-product-buy","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group base-layr-product-buy"><!-- wp:woocommerce/product-price /-->

<!-- wp:woocommerce/product-button {"className":"is-style-outline"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:woocommerce/product-collection-no-results -->
<!-- wp:group {"className":"is-style-alert","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-alert"><!-- wp:paragraph -->
<p><?php echo esc_html( $base_layr_no_results[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $base_layr_no_results[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-collection-no-results --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
