<?php
/**
 * Title: Hero
 * Slug: base-layr/hero
 * Categories: base-layr, banner, featured
 * Keywords: hero, intro, call to action
 * Viewport width: 1280
 * Description: A centred introduction with a badge, a large heading, a lead paragraph and two buttons.
 *
 * @package Base_Layr
 * @since Base Layr 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"48rem"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:paragraph {"className":"is-style-badge-secondary","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-badge-secondary"><?php esc_html_e( 'New — version 2 is here', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center","fontWeight":"800","lineHeight":"1.1"}},"fontSize":"display"} -->
<h2 class="wp-block-heading has-text-align-center has-display-font-size" style="font-weight:800;line-height:1.1"><?php esc_html_e( 'Build your site from quiet, well-made parts', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-lead"><?php esc_html_e( 'Cards, badges, buttons and forms that share one restrained visual language. Open the editor, pick a block style, and start writing.', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Get started', 'base-layr' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Browse components', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
