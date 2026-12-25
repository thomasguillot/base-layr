<?php
/**
 * Title: Call to Action
 * Slug: base-layr/cta
 * Categories: base-layr, call-to-action
 * Keywords: cta, newsletter, banner
 * Viewport width: 1280
 * Description: A muted panel with a heading, a line of text and two buttons.
 *
 * @package Base_Layr
 * @since Base Layr 0.1.0
 */

?>
<!-- wp:group {"align":"wide","className":"is-style-muted","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"36rem"}} -->
<div class="wp-block-group alignwide is-style-muted" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Ready when you are', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"},"elements":{"link":{"color":{"text":"var:preset|color|muted-foreground"}}}},"textColor":"muted-foreground"} -->
<p class="has-text-align-center has-muted-foreground-color has-text-color has-link-color"><?php esc_html_e( 'Start with a pattern, change the words, publish. No build step and no scripts to maintain.', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Get started', 'base-layr' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-ghost"} -->
<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Read the docs', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
