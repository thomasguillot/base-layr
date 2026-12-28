<?php
/**
 * Title: Checkout Header
 * Slug: base-layr/hidden-checkout-header
 * Inserter: no
 * Description: The site logo and title, and a link back to the cart, with nothing else to click.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"0.625rem","bottom":"0.625rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:0.625rem;padding-bottom:0.625rem"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"base-layr-brand","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group base-layr-brand"><!-- wp:site-logo /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/cart-link {"cartIcon":"bag","content":<?php echo serialize_block_attributes( __( 'Return to Cart', 'base-layr' ) ); ?>} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
