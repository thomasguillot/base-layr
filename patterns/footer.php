<?php
/**
 * Title: Footer
 * Slug: base-layr/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: A single quiet row with the site title and a credit line.
 *
 * @package Base_Layr
 * @since Base Layr 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:site-title {"level":0,"fontSize":"sm"} /-->

<!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted">
<?php
printf(
	/* translators: %s: WordPress link. */
	esc_html__( 'Built with %s', 'base-layr' ),
	'<a href="' . esc_url( __( 'https://wordpress.org', 'base-layr' ) ) . '" rel="nofollow">WordPress</a>'
);
?>
</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
