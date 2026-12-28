<?php
/**
 * Title: Shop Home Page, Letter
 * Slug: base-layr/shop-home-letter
 * Categories: base-layr-shop
 * Keywords: shop, store, home, front page, landing, full page, letter, story, text, personal
 * Block Types: core/post-content
 * Post Types: page
 * Viewport width: 1280
 * Description: A front page that is a letter from you. Your newest products, the one that sells most and your categories are words in it and stay up to date, with prices below. The text in brackets is a placeholder: put your own words there before you publish.
 *
 * @package Base_Layr
 * @since Base Layr 1.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained","contentSize":"60rem"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"className":"base-layr-letter","style":{"spacing":{"blockGap":"var:preset|spacing|40"},"typography":{"fontWeight":"600"}},"textColor":"muted-foreground","fontSize":"display","layout":{"type":"default"}} -->
<div class="wp-block-group base-layr-letter has-muted-foreground-color has-text-color has-display-font-size" style="font-weight:600"><!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'Hello, and come in.', 'base-layr' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '[Who you are, what you make, and why you started.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"base-layr-letter-line base-layr-shop-section","layout":{"type":"default"}} -->
<div class="wp-block-group base-layr-letter-line base-layr-shop-section"><!-- wp:paragraph -->
<p><?php esc_html_e( 'The latest to come in:', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:woocommerce/product-collection {"query":{"perPage":3,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false},"tagName":"div","displayLayout":{"type":"flex","columns":1,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"collection":"woocommerce/product-collection/new-arrivals"} -->
<div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-template -->
<!-- wp:woocommerce/product-image {"showProductLink":false,"showSaleBadge":false,"imageSizing":"thumbnail","width":"1.05em","aspectRatio":"1","className":"base-layr-small-picture"} /-->

<!-- wp:post-title {"level":0,"isLink":true,"fontSize":"display","__woocommerceNamespace":"woocommerce/product-title"} /-->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"base-layr-letter-line base-layr-shop-section","layout":{"type":"default"}} -->
<div class="wp-block-group base-layr-letter-line base-layr-shop-section"><!-- wp:paragraph -->
<p><?php esc_html_e( 'What people buy most:', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:woocommerce/product-collection {"query":{"perPage":1,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"popularity","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false},"tagName":"div","displayLayout":{"type":"flex","columns":1,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"collection":"woocommerce/product-collection/best-sellers"} -->
<div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-template -->
<!-- wp:woocommerce/product-image {"showProductLink":false,"showSaleBadge":false,"imageSizing":"thumbnail","width":"1.05em","aspectRatio":"1","className":"base-layr-small-picture"} /-->

<!-- wp:post-title {"level":0,"isLink":true,"fontSize":"display","__woocommerceNamespace":"woocommerce/product-title"} /-->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"base-layr-letter-line base-layr-shop-section","layout":{"type":"default"}} -->
<div class="wp-block-group base-layr-letter-line base-layr-shop-section"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Only looking? Start with', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:terms-query {"termQuery":{"perPage":4,"taxonomy":"product_cat","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false},"className":"base-layr-category-words"} -->
<div class="wp-block-terms-query base-layr-category-words"><!-- wp:term-template -->
<!-- wp:term-name {"isLink":true} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '[Your name], [your town]', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"is-style-section-muted base-layr-shop-section","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"60rem"}} -->
<div class="wp-block-group alignfull is-style-section-muted base-layr-shop-section" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"className":"base-layr-shop-heading","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group base-layr-shop-heading"><!-- wp:heading {"fontSize":"lg"} -->
<h2 class="wp-block-heading has-lg-font-size"><?php esc_html_e( 'From the shop', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-ghost"} -->
<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'See all products', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"query":{"perPage":4,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false},"tagName":"div","displayLayout":{"type":"flex","columns":2,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"className":"base-layr-enclosed base-layr-product-list"} -->
<div class="wp-block-woocommerce-product-collection base-layr-enclosed base-layr-product-list"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"base-layr-linked","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group base-layr-linked"><!-- wp:woocommerce/product-image {"showProductLink":false,"showSaleBadge":false,"imageSizing":"thumbnail","width":"4.5rem","aspectRatio":"1","className":"base-layr-small-picture"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"base","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:woocommerce/product-price {"fontSize":"sm"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->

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
