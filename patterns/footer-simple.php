<?php
/**
 * Title: Footer, Single Row
 * Slug: base-layr/footer-simple
 * Categories: footer
 * Block Types: core/template-part/footer
 * Keywords: footer, simple, minimal, credit
 * Viewport width: 1280
 * Description: A single quiet row with the site title, a credit line and a link back to the top.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:site-title {"level":0,"fontSize":"sm"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted">
<?php
printf(
	/* translators: %s: WordPress link. */
	esc_html__( 'Built with %s', 'base-layr' ),
	'<a href="' . esc_url( __( 'https://wordpress.org', 'base-layr' ) ) . '" rel="nofollow">WordPress</a>'
);
?>
</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><a href="#"><?php esc_html_e( 'Back to top', 'base-layr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
