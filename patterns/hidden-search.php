<?php
/**
 * Title: Search
 * Slug: base-layr/hidden-search
 * Template Types: search
 * Inserter: no
 * Description: Search title and field, then the results as a grid of cards.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--60)">
<!-- wp:query-title {"type":"search","level":1,"align":"wide"} /-->

<!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"28rem","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Search again', 'base-layr' ) ); ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'Search…', 'base-layr' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'base-layr' ) ); ?>} /--></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"base-layr/hidden-posts-grid"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
