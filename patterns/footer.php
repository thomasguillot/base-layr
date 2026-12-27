<?php
/**
 * Title: Footer, Columns
 * Slug: base-layr/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Keywords: footer, columns, menu, categories, latest posts
 * Viewport width: 1280
 * Description: The site title and tagline beside three columns: the menu, the categories and the latest posts. A credit line and a link back to the top sit below.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"base-layr-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull base-layr-footer" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%","style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:site-title {"level":0,"fontSize":"lg"} /-->

<!-- wp:site-tagline /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"18%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:18%"><!-- wp:heading {"fontSize":"sm"} -->
<h2 class="wp-block-heading has-sm-font-size"><?php esc_html_e( 'Menu', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","ariaLabel":<?php echo serialize_block_attributes( _x( 'Footer', 'Accessible name of the navigation in the footer', 'base-layr' ) ); ?>,"style":{"spacing":{"blockGap":"0.625rem"}},"layout":{"type":"flex","orientation":"vertical"}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"18%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:18%"><!-- wp:heading {"fontSize":"sm"} -->
<h2 class="wp-block-heading has-sm-font-size"><?php esc_html_e( 'Topics', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:categories {"showOnlyTopLevel":true} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"24%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:24%"><!-- wp:heading {"fontSize":"sm"} -->
<h2 class="wp-block-heading has-sm-font-size"><?php esc_html_e( 'Latest posts', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:latest-posts {"postsToShow":4} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|border","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;padding-top:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"is-style-muted"} -->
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
<!-- /wp:group -->
