<?php
/**
 * Title: Header with a Button
 * Slug: base-layr/header-action
 * Categories: header
 * Block Types: core/template-part/header
 * Keywords: header, menu, button, call to action, announcement
 * Viewport width: 1280
 * Description: A line of news above the site logo and title, the menu next to it, and a button and icons at the far end.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"base-layr-announcement","style":{"spacing":{"padding":{"top":"0.5rem","bottom":"0.5rem"}}},"backgroundColor":"primary","textColor":"primary-foreground","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull base-layr-announcement has-primary-foreground-color has-primary-background-color has-text-color has-background" style="padding-top:0.5rem;padding-bottom:0.5rem"><!-- wp:paragraph {"align":"wide","style":{"typography":{"textAlign":"center","lineHeight":"1.4"},"elements":{"link":{"color":{"text":"var:preset|color|primary-foreground"}}}},"fontSize":"sm"} -->
<p class="has-text-align-center alignwide has-link-color has-sm-font-size" style="line-height:1.4"><?php echo wp_kses_post( __( 'Spring booking is open. <a href="#">See the free dates</a>', 'base-layr' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"0.625rem","bottom":"0.625rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;padding-top:0.625rem;padding-bottom:0.625rem"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"base-layr-brand","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group base-layr-brand"><!-- wp:site-logo /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"base-layr-header-menu","style":{"spacing":{"blockGap":"var:preset|spacing|30"},"layout":{"selfStretch":"fill","flexSize":null}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group base-layr-header-menu"><!-- wp:navigation {"overlay":"navigation-overlay","icon":"menu","ariaLabel":<?php echo serialize_block_attributes( _x( 'Primary', 'Accessible name of the main site navigation', 'base-layr' ) ); ?>,"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","justifyContent":"left"}} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Get in touch', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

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
