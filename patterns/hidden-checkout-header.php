<?php
/**
 * Title: Checkout Header
 * Slug: base-layr/hidden-checkout-header
 * Inserter: no
 * Description: The site title and a link back to the cart, with nothing else to click.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"0.625rem","bottom":"0.625rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:0.625rem;padding-bottom:0.625rem"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:site-title {"level":0} /-->

<!-- wp:woocommerce/cart-link {"cartIcon":"bag","content":<?php echo serialize_block_attributes( __( 'Back to cart', 'base-layr' ) ); ?>} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
