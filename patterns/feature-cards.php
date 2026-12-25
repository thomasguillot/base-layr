<?php
/**
 * Title: Feature Cards
 * Slug: base-layr/feature-cards
 * Categories: base-layr, featured, text
 * Keywords: features, cards, columns
 * Viewport width: 1280
 * Description: A heading and three cards in a row, each with a badge, a title and a short description.
 *
 * @package Base_Layr
 * @since Base Layr 0.1.0
 */

$base_layr_features = array(
	array(
		__( 'Tokens', 'base-layr' ),
		__( 'One palette, everywhere', 'base-layr' ),
		__( 'Background, foreground, muted, accent and border are presets, so every block draws from the same handful of colours.', 'base-layr' ),
	),
	array(
		__( 'Blocks', 'base-layr' ),
		__( 'Styles, not custom blocks', 'base-layr' ),
		__( 'Cards, badges and alerts are block styles on Group and Paragraph. Your content stays portable.', 'base-layr' ),
	),
	array(
		__( 'Modes', 'base-layr' ),
		__( 'Light and dark', 'base-layr' ),
		__( 'Switch the whole site to the dark style in one click. Every component follows.', 'base-layr' ),
	),
);
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"40rem","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Everything in its place', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead","fontSize":"lg"} -->
<p class="is-style-lead has-lg-font-size"><?php esc_html_e( 'A small set of decisions, applied consistently.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns -->
<div class="wp-block-columns"><?php foreach ( $base_layr_features as $base_layr_feature ) : ?><!-- wp:column {"className":"is-style-card"} -->
<div class="wp-block-column is-style-card"><!-- wp:paragraph {"className":"is-style-badge-secondary"} -->
<p class="is-style-badge-secondary"><?php echo esc_html( $base_layr_feature[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"lg"} -->
<h3 class="wp-block-heading has-lg-font-size"><?php echo esc_html( $base_layr_feature[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><?php echo esc_html( $base_layr_feature[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
