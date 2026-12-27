<?php
/**
 * Title: Shipping and Returns
 * Slug: base-layr/shop-help
 * Categories: base-layr, base-layr-shop
 * Keywords: shipping, returns, faq, questions, delivery, help, shop
 * Viewport width: 1280
 * Description: Three promises about shipping and returns above a list of questions that open to show their answers. The text in brackets is a placeholder: put your own terms there before you publish.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"is-style-hairline-grid","style":{"spacing":{"blockGap":"1px"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide is-style-hairline-grid"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/payment","className":"is-style-tile"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"base"} -->
<h3 class="wp-block-heading has-base-font-size"><?php esc_html_e( 'Free over [amount]', 'base-layr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><?php esc_html_e( '[What standard shipping costs below that amount.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/calendar","className":"is-style-tile"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"base"} -->
<h3 class="wp-block-heading has-base-font-size"><?php esc_html_e( 'Out the door in [time]', 'base-layr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><?php esc_html_e( '[Which orders leave within that time.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/shield","className":"is-style-tile"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"base"} -->
<h3 class="wp-block-heading has-base-font-size"><?php esc_html_e( '[Number] days to change your mind', 'base-layr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><?php esc_html_e( '[The state an item has to come back in, and what you refund.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"display-sm"} -->
<h2 class="wp-block-heading has-display-sm-font-size"><?php esc_html_e( 'Shipping and returns', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead","fontSize":"base"} -->
<p class="is-style-lead has-base-font-size"><?php esc_html_e( '[Who answers other questions, and how soon.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Contact us', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary><?php esc_html_e( 'How long does shipping take?', 'base-layr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( '[How long delivery takes at home and abroad, and whether there is a tracking link.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'How do I return something?', 'base-layr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( '[How to start a return, who pays for it, and when the refund arrives.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can I change an order?', 'base-layr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( '[Until when an order can be changed, and how to ask.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Which ways to pay do you take?', 'base-layr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( '[The ways to pay you accept.]', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
