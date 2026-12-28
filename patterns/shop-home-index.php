<?php
/**
 * Title: Shop Home Page, Index
 * Slug: base-layr/shop-home-index
 * Categories: base-layr-shop
 * Keywords: shop, store, home, front page, landing, full page, index, names, list, large text
 * Block Types: core/post-content
 * Post Types: page
 * Viewport width: 1280
 * Description: A front page for a store whose names speak for themselves: every product from A to Z in very large letters, with its price and a small picture. The text in brackets is a placeholder: put your own words there before you publish.
 *
 * @package Base_Layr
 * @since Base Layr 1.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1,"fontSize":"lg"} -->
<h1 class="wp-block-heading has-lg-font-size"><?php esc_html_e( 'Everything in the shop, A to Z', 'base-layr' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><?php esc_html_e( '[What you make, in one line.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"metadata":{"name":<?php echo serialize_block_attributes( __( 'First 10 products, 30 a page on the site', 'base-layr' ) ); ?>},"queryId":0,"query":{"perPage":10,"pages":0,"offset":0,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder","outofstock"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false},"tagName":"div","displayLayout":{"type":"flex","columns":1,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"align":"wide","className":"base-layr-index base-layr-index-list base-layr-product-list"} -->
<div class="wp-block-woocommerce-product-collection alignwide base-layr-index base-layr-index-list base-layr-product-list"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"base-layr-index-row base-layr-linked","style":{"border":{"top":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"top":"0.75rem","bottom":"0.75rem"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group base-layr-index-row base-layr-linked" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;padding-top:0.75rem;padding-bottom:0.75rem"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":2,"isLink":true,"style":{"typography":{"fontSize":"clamp(2.25rem, 7vw, 5.75rem)","lineHeight":"1"}},"__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:woocommerce/product-stock-indicator {"fontSize":"sm"} /-->

<!-- wp:woocommerce/product-price {"fontSize":"sm"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-image {"showProductLink":false,"showSaleBadge":false,"imageSizing":"thumbnail","width":"clamp(3.5rem, 6vw, 5rem)","aspectRatio":"1","className":"base-layr-small-picture"} /--></div>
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
<p><?php esc_html_e( 'No products yet', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The first ones will show here.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-collection-no-results --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group -->
