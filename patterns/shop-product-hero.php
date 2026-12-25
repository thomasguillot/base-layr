<?php
/**
 * Title: Product Hero
 * Slug: base-layr/shop-product-hero
 * Categories: base-layr, base-layr-shop
 * Keywords: product, hero, single product, buy, featured
 * Viewport width: 1280
 * Description: One product at full size: a large picture beside its name, price, summary and add to cart. Shows your newest featured product until you pick another.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

$base_layr_product = wc_get_products(
	array(
		'limit'    => 1,
		'status'   => 'publish',
		'featured' => true,
		'return'   => 'ids',
	)
);
if ( ! $base_layr_product ) {
	$base_layr_product = wc_get_products(
		array(
			'limit'  => 1,
			'status' => 'publish',
			'return' => 'ids',
		)
	);
}
$base_layr_product = $base_layr_product ? $base_layr_product[0] : 0;

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:woocommerce/single-product {"productId":<?php echo (int) $base_layr_product; ?>,"align":"wide"} -->
<div class="wp-block-woocommerce-single-product woocommerce alignwide"><!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"base-layr-product-main","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide base-layr-product-main"><!-- wp:column {"verticalAlignment":"center","width":"54%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:54%"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"aspectRatio":"1"} -->
<!-- wp:woocommerce/product-sale-badge {"align":"left"} /-->
<!-- /wp:woocommerce/product-image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"46%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%"><!-- wp:paragraph {"className":"is-style-badge-secondary"} -->
<p class="is-style-badge-secondary"><?php esc_html_e( 'The one to start with', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"display","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:woocommerce/product-rating /-->

<!-- wp:woocommerce/product-price {"fontSize":"xxl"} /-->

<!-- wp:woocommerce/product-summary {"showDescriptionIfEmpty":true,"summaryLength":40} /-->

<!-- wp:woocommerce/add-to-cart-with-options /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:woocommerce/single-product --></div>
<!-- /wp:group -->
