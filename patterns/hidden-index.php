<?php
/**
 * Title: Index
 * Slug: base-layr/hidden-index
 * Template Types: index, home
 * Inserter: no
 * Description: The posts page: its title, then the latest posts as a grid of cards.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

$base_layr_posts_page = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_for_posts' ) : 0;
$base_layr_heading    = $base_layr_posts_page ? get_the_title( $base_layr_posts_page ) : '';
if ( '' === $base_layr_heading ) {
	$base_layr_heading = _x( 'Latest posts', 'Heading of the posts page', 'base-layr' );
}
?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60)">
<!-- wp:heading {"level":1,"align":"wide","fontSize":"xxxl"} -->
<h1 class="wp-block-heading alignwide has-xxxl-font-size"><?php echo esc_html( $base_layr_heading ); ?></h1>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"base-layr/hidden-posts-grid"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
