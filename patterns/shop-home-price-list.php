<?php
/**
 * Title: Shop Home Page, Price List
 * Slug: base-layr/shop-home-price-list
 * Categories: base-layr-shop
 * Keywords: shop, store, home, front page, landing, full page, price list, order form, table, trade, wholesale
 * Block Types: core/post-content
 * Post Types: page
 * Viewport width: 1280
 * Description: A front page for a small store people come back to: what you have in stock on one sheet, by category, without pictures. Every line has the number, name and price of a product, and a way to buy it. A list holds up to 100 products, and a button leads to the whole shop. The text in brackets is a placeholder: put your own terms there before you publish.
 *
 * @package Base_Layr
 * @since Base Layr 1.1.0
 */

// The editor makes requests for every list, so only the largest categories get one.
$base_layr_families = base_layr_category_families( 8 );
$base_layr_listed   = array_merge( ...array_values( $base_layr_families ) );
$base_layr_rest     = $base_layr_listed ? array( 'exclude' => array( 'product_cat' => $base_layr_listed ) ) : (object) array();

?>
<!-- wp:group {"align":"full","className":"is-style-section-muted","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-muted" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","className":"is-style-card","style":{"spacing":{"padding":{"top":"clamp(1.25rem, 5vw, 4rem)","right":"clamp(1.25rem, 5vw, 4rem)","bottom":"clamp(1.25rem, 5vw, 4rem)","left":"clamp(1.25rem, 5vw, 4rem)"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-card" style="padding-top:clamp(1.25rem, 5vw, 4rem);padding-right:clamp(1.25rem, 5vw, 4rem);padding-bottom:clamp(1.25rem, 5vw, 4rem);padding-left:clamp(1.25rem, 5vw, 4rem)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":1,"fontSize":"display-lg"} -->
<h1 class="wp-block-heading has-display-lg-font-size"><?php esc_html_e( 'Price list', 'base-layr' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"sm"} -->
<p class="has-sm-font-size"><?php esc_html_e( '[Month and year]', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"base-layr-price-columns","layout":{"type":"default"}} -->
<div class="wp-block-group base-layr-price-columns"><?php foreach ( $base_layr_families as $base_layr_category => $base_layr_family ) : ?>
<!-- wp:terms-query {"termQuery":{"perPage":4,"taxonomy":"product_cat","order":"desc","orderBy":"count","include":[<?php echo (int) $base_layr_category; ?>],"hideEmpty":true,"showNested":false,"inherit":false}} -->
<div class="wp-block-terms-query"><!-- wp:term-template -->
<!-- wp:term-name {"level":2,"style":{"border":{"bottom":{"color":"var:preset|color|foreground","width":"2px"}},"spacing":{"padding":{"bottom":"0.75rem"}}},"fontSize":"lg"} /-->

<!-- wp:woocommerce/product-collection {"metadata":{"name":<?php echo serialize_block_attributes( __( 'First 2 products, up to 100 on the site', 'base-layr' ) ); ?>},"query":{"perPage":2,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":false,"taxQuery":{"product_cat":<?php echo wp_json_encode( $base_layr_family ); ?>},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false},"tagName":"div","displayLayout":{"type":"flex","columns":1,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"className":"base-layr-price-list"} -->
<div class="wp-block-woocommerce-product-collection base-layr-price-list"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"base-layr-price-row base-layr-linked","layout":{"type":"default"}} -->
<div class="wp-block-group base-layr-price-row base-layr-linked"><!-- wp:woocommerce/product-sku {"prefix":<?php echo serialize_block_attributes( _x( 'No.', 'Before the number (SKU) of a product', 'base-layr' ) ); ?>,"fontSize":"xs"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"base","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:woocommerce/product-price /-->

<!-- wp:woocommerce/product-button {"className":"is-style-outline"} /--></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection -->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query -->
<?php endforeach; ?>

<!-- wp:group {"className":"base-layr-price-rest base-layr-shop-section","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group base-layr-price-rest base-layr-shop-section"><!-- wp:heading {"style":{"border":{"bottom":{"color":"var:preset|color|foreground","width":"2px"}},"spacing":{"padding":{"bottom":"0.75rem"}}},"fontSize":"lg"} -->
<h2 class="wp-block-heading has-lg-font-size" style="border-bottom-color:var(--wp--preset--color--foreground);border-bottom-width:2px;padding-bottom:0.75rem"><?php echo esc_html( $base_layr_families ? __( 'Everything else', 'base-layr' ) : __( 'Products', 'base-layr' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-collection {"metadata":{"name":<?php echo serialize_block_attributes( __( 'First 2 products, up to 100 on the site', 'base-layr' ) ); ?>},"query":{"perPage":2,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":false,"taxQuery":<?php echo wp_json_encode( $base_layr_rest ); ?>,"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"product_cat_exclude":<?php echo wp_json_encode( $base_layr_listed ); ?>},"tagName":"div","displayLayout":{"type":"flex","columns":1,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"className":"base-layr-price-list base-layr-product-list"} -->
<div class="wp-block-woocommerce-product-collection base-layr-price-list base-layr-product-list"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"base-layr-price-row base-layr-linked","layout":{"type":"default"}} -->
<div class="wp-block-group base-layr-price-row base-layr-linked"><!-- wp:woocommerce/product-sku {"prefix":<?php echo serialize_block_attributes( _x( 'No.', 'Before the number (SKU) of a product', 'base-layr' ) ); ?>,"fontSize":"xs"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"base","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:woocommerce/product-price /-->

<!-- wp:woocommerce/product-button {"className":"is-style-outline"} /--></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->

<!-- wp:woocommerce/product-collection-no-results -->
<!-- wp:group {"className":"is-style-alert","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-alert"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing to order right now', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Products show here once they are in stock.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-collection-no-results --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"style":{"border":{"bottom":{"color":"var:preset|color|foreground","width":"2px"}},"spacing":{"padding":{"bottom":"0.75rem"}}},"fontSize":"lg"} -->
<h2 class="wp-block-heading has-lg-font-size" style="border-bottom-color:var(--wp--preset--color--foreground);border-bottom-width:2px;padding-bottom:0.75rem"><?php esc_html_e( 'Before you order', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"sm"} -->
<p class="has-sm-font-size"><?php esc_html_e( '[What shipping costs, and when orders leave.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"sm"} -->
<p class="has-sm-font-size"><?php esc_html_e( '[How long somebody can return something.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"sm"} -->
<p class="has-sm-font-size"><?php esc_html_e( '[Where to ask, and how soon you answer.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"base-layr-shop-link","layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons base-layr-shop-link"><!-- wp:button {"className":"is-style-ghost"} -->
<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'See all products', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
