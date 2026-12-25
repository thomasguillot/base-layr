<?php
/**
 * Title: Front Page
 * Slug: base-layr/hidden-front-page
 * Template Types: front-page
 * Inserter: no
 * Description: A static front page shows its content without a title. Latest posts show as on the posts page.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

if ( 'page' !== get_option( 'show_on_front' ) ) {
	echo '<!-- wp:pattern {"slug":"base-layr/hidden-index"} /-->';
	return;
}
?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0">
<!-- wp:post-content {"align":"full","layout":{"type":"constrained"}} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
