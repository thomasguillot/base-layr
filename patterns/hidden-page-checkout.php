<?php
/**
 * Title: Checkout
 * Slug: base-layr/hidden-page-checkout
 * Template Types: page-checkout
 * Inserter: no
 * Description: The checkout page: a short header without a menu, notices, title and the checkout.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:template-part {"slug":"checkout-header","tagName":"header"} /-->

<!-- wp:woocommerce/page-content-wrapper {"page":"checkout"} -->
<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--50)">
<!-- wp:woocommerce/store-notices /-->

<!-- wp:post-title {"level":1,"align":"wide"} /-->

<!-- wp:post-content {"align":"wide"} /-->
</main>
<!-- /wp:group -->
<!-- /wp:woocommerce/page-content-wrapper -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
