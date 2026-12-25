<?php
/**
 * Title: Archive
 * Slug: base-layr/hidden-archive
 * Template Types: archive
 * Inserter: no
 * Description: Archive title and description, then the posts as a grid of cards.
 *
 * @package Base_Layr
 * @since Base Layr 0.1.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60)">
<!-- wp:query-title {"type":"archive","level":1,"align":"wide"} /-->

<!-- wp:term-description {"align":"wide"} /-->

<!-- wp:pattern {"slug":"base-layr/hidden-posts-grid"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
