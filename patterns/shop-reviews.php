<?php
/**
 * Title: Customer Reviews
 * Slug: base-layr/shop-reviews
 * Categories: base-layr, base-layr-shop
 * Keywords: reviews, ratings, testimonials, customers, stars, shop
 * Viewport width: 1280
 * Description: The three latest product reviews as cards, with the product each one is about. Shows once there is a review.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"base-layr-shop-section","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull base-layr-shop-section" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom alignwide"><!-- wp:column {"verticalAlignment":"bottom","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:58%"><!-- wp:heading {"fontSize":"display-sm"} -->
<h2 class="wp-block-heading has-display-sm-font-size"><?php esc_html_e( 'What customers say', 'base-layr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:42%"><!-- wp:paragraph {"className":"is-style-lead","fontSize":"lg"} -->
<p class="is-style-lead has-lg-font-size"><?php esc_html_e( 'The latest reviews, straight from the product pages.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:woocommerce/all-reviews {"editMode":false,"reviewsOnPageLoad":3,"showLoadMore":false,"showOrderby":false,"className":"base-layr-reviews"} -->
<div class="wp-block-woocommerce-all-reviews wc-block-all-reviews has-image has-name has-date has-rating has-content has-product-name base-layr-reviews" data-image-type="reviewer" data-orderby="most-recent" data-reviews-on-page-load="3" data-reviews-on-load-more="10" data-show-load-more="false" data-show-orderby="false"></div>
<!-- /wp:woocommerce/all-reviews --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
