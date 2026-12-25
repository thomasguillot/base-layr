<?php
/**
 * Title: Index
 * Slug: base-layr/hidden-index
 * Template Types: index, home
 * Inserter: no
 * Description: The posts page: a heading, then the latest posts as a grid of cards.
 *
 * @package Base_Layr
 * @since Base Layr 0.1.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60)">
<!-- wp:heading {"level":1,"align":"wide","fontSize":"xxxl"} -->
<h1 class="wp-block-heading alignwide has-xxxl-font-size"><?php echo esc_html_x( 'Latest posts', 'Heading of the posts page', 'base-layr' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"base-layr/hidden-posts-grid"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
