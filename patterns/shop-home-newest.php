<?php
/**
 * Title: Shop Home Page, Newest Largest
 * Slug: base-layr/shop-home-newest
 * Categories: base-layr-shop
 * Keywords: shop, store, home, front page, landing, full page, new, pictures, wall, edge to edge
 * Block Types: core/post-content
 * Post Types: page
 * Viewport width: 1280
 * Description: A front page for a store with something new every few weeks. The newest product fills the window, and the ones before it get smaller row by row, from edge to edge.
 *
 * @package Base_Layr
 * @since Base Layr 1.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0"><!-- wp:group {"align":"wide","className":"base-layr-shop-heading","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide base-layr-shop-heading" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:heading {"level":1,"fontSize":"lg"} -->
<h1 class="wp-block-heading has-lg-font-size"><?php esc_html_e( 'The newest is the largest', 'base-layr' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-ghost"} -->
<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'See all products', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"query":{"perPage":10,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"align":"full","className":"base-layr-newest base-layr-product-list"} -->
<div class="wp-block-woocommerce-product-collection alignfull base-layr-newest base-layr-product-list"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"base-layr-newest-tile base-layr-linked","layout":{"type":"default"}} -->
<div class="wp-block-group base-layr-newest-tile base-layr-linked"><!-- wp:woocommerce/product-image {"showProductLink":false,"showSaleBadge":false} -->
<!-- wp:woocommerce/product-sale-badge {"align":"right"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:group {"className":"base-layr-newest-label","style":{"border":{"radius":"var:preset|border-radius|md"},"spacing":{"padding":{"top":"0.375rem","right":"0.75rem","bottom":"0.375rem","left":"0.75rem"},"blockGap":"0 0.75rem"}},"backgroundColor":"background","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group base-layr-newest-label has-background-background-color has-background" style="border-radius:var(--wp--preset--border-radius--md);padding-top:0.375rem;padding-right:0.75rem;padding-bottom:0.375rem;padding-left:0.75rem"><!-- wp:post-title {"level":2,"isLink":true,"fontSize":"sm","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:woocommerce/product-price {"fontSize":"sm"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->

<!-- wp:woocommerce/product-collection-no-results -->
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"align":"wide","className":"is-style-alert","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-alert"><!-- wp:paragraph -->
<p><?php esc_html_e( 'No products yet', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The first ones will show here.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-collection-no-results --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group -->
