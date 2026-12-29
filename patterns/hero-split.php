<?php
/**
 * Title: Hero, Split
 * Slug: base-layr/hero-split
 * Categories: base-layr, banner, featured
 * Keywords: hero, split, product shot, screenshot, intro
 * Viewport width: 1280
 * Description: Text and buttons on one side, a framed product shot on the other. Swap the cards in the frame for an image of your own. Its heading is the title of the page. The text is a sample. Replace all of it before you publish, above all what is in brackets.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide"><!-- wp:column {"verticalAlignment":"center","width":"46%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%"><!-- wp:paragraph {"className":"is-style-badge-secondary"} -->
<p class="is-style-badge-secondary"><?php esc_html_e( 'For trades and home services', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"display-lg"} -->
<h1 class="wp-block-heading has-display-lg-font-size"><?php esc_html_e( 'Quotes out by lunch, paid by Friday', 'base-layr' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'Turn a site visit into a quote before you leave the driveway. When the customer accepts, the job is already in the calendar.', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Start a free trial', 'base-layr' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-ghost"} -->
<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Book a demo', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:list {"className":"is-style-check"} -->
<ul class="wp-block-list is-style-check"><!-- wp:list-item -->
<li><?php esc_html_e( 'Free for 30 days, no card needed', 'base-layr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Import customers from a spreadsheet', 'base-layr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Cancel [from the settings page]', 'base-layr' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"54%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:54%"><!-- wp:group {"className":"is-style-frame","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-frame"><!-- wp:group {"className":"is-style-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-card"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","lineHeight":"1.4"}},"fontSize":"sm"} -->
<p class="has-sm-font-size" style="font-weight:500;line-height:1.4"><?php esc_html_e( 'Invoice 1042', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><?php esc_html_e( 'Kitchen wiring, Hale Street', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-badge"} -->
<p class="is-style-badge"><?php esc_html_e( 'Paid', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"fontSize":"display-sm"} -->
<p class="has-display-sm-font-size" style="font-weight:600"><?php esc_html_e( '$1,840.00', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"base-layr-name-value","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group base-layr-name-value"><!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><?php esc_html_e( 'Labor, 14 hours', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","lineHeight":"1.4"}},"fontSize":"sm"} -->
<p class="has-sm-font-size" style="font-weight:500;line-height:1.4"><?php esc_html_e( '$1,330.00', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"base-layr-name-value","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group base-layr-name-value"><!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><?php esc_html_e( 'Breaker panel', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","lineHeight":"1.4"}},"fontSize":"sm"} -->
<p class="has-sm-font-size" style="font-weight:500;line-height:1.4"><?php esc_html_e( '$410.00', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"base-layr-name-value","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group base-layr-name-value"><!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><?php esc_html_e( 'Outlets and cable', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","lineHeight":"1.4"}},"fontSize":"sm"} -->
<p class="has-sm-font-size" style="font-weight:500;line-height:1.4"><?php esc_html_e( '$100.00', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline","style":{"dimensions":{"width":"100%"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Send receipt', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-alert","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-alert" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Payment received', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '$1,840.00 from Mrs. Hale, by card.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
