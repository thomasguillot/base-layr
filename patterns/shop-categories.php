<?php
/**
 * Title: Category Grid
 * Slug: base-layr/shop-categories
 * Categories: base-layr, base-layr-shop
 * Keywords: categories, departments, grid, pictures, shop
 * Viewport width: 1280
 * Description: Your largest product categories as pictures with their names, two or four in a row.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

$base_layr_categories = get_terms(
	array(
		'taxonomy' => 'product_cat',
		'fields'   => 'ids',
		'number'   => 4,
		'orderby'  => 'count',
		'order'    => 'DESC',
		'parent'   => 0,
		'exclude'  => array( (int) get_option( 'default_product_cat' ) ),
	)
);
if ( ! $base_layr_categories || is_wp_error( $base_layr_categories ) ) {
	$base_layr_categories = array( 0 );
}

?>
<!-- wp:group {"align":"full","className":"base-layr-shop-section","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull base-layr-shop-section" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"base-layr-shop-heading","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide base-layr-shop-heading"><!-- wp:heading {"fontSize":"xxxl"} -->
<h2 class="wp-block-heading has-xxxl-font-size"><?php esc_html_e( 'Find your way around', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-ghost"} -->
<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'See everything', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"base-layr-categories","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"9rem"}} -->
<div class="wp-block-group alignwide base-layr-categories"><?php foreach ( $base_layr_categories as $base_layr_category ) : ?>
<!-- wp:woocommerce/featured-category {"categoryId":<?php echo (int) $base_layr_category; ?>,"dimRatio":0,"contentAlign":"left","imageFit":"cover","className":"base-layr-category"} -->
<!-- wp:woocommerce/category-title {"level":3,"isLink":true,"backgroundColor":"background","textColor":"foreground","fontSize":"sm"} /-->
<!-- /wp:woocommerce/featured-category -->
<?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
