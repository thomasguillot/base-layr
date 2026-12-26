<?php
/**
 * Title: 404
 * Slug: base-layr/hidden-404
 * Template Types: 404
 * Inserter: no
 * Description: The page shown when nothing is found: a badge, a heading, a search field and a way home.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60)">
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"28rem"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:paragraph {"className":"is-style-badge-outline","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-badge-outline"><?php echo esc_html_x( '404', 'Error code shown on the not-found page', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center"}}} -->
<h1 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Page not found', 'base-layr' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead","style":{"typography":{"textAlign":"center"}},"fontSize":"base"} -->
<p class="has-text-align-center is-style-lead has-base-font-size"><?php esc_html_e( 'The page you are looking for has moved or never existed. Try a search instead.', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Search', 'base-layr' ) ); ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'Search…', 'base-layr' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'base-layr' ) ); ?>} /-->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-ghost"} -->
<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
