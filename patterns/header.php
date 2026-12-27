<?php
/**
 * Title: Header
 * Slug: base-layr/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Site logo and title on the left, navigation and icons on the right: search, and with WooCommerce the account and the cart.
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

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:navigation {"overlay":"navigation-overlay","icon":"menu","layout":{"type":"flex","justifyContent":"right"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"ariaLabel":<?php echo serialize_block_attributes( _x( 'Primary', 'Accessible name of the main site navigation', 'base-layr' ) ); ?>} /-->

<!-- wp:group {"className":"base-layr-header-icons","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group base-layr-header-icons">
<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon"} /-->

<!-- wp:woocommerce/mini-cart {"miniCartIcon":"bag","cartAndCheckoutRenderStyle":"removed"} /-->

<?php endif; ?>
<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Site search', 'base-layr' ) ); ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'Search…', 'base-layr' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'base-layr' ) ); ?>,"buttonPosition":"button-only","buttonUseIcon":true,"className":"is-style-icon"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
