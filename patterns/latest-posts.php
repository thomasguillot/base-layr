<?php
/**
 * Title: Latest Posts
 * Slug: base-layr/latest-posts
 * Categories: base-layr, posts
 * Keywords: posts, blog, news, latest, articles, recent
 * Viewport width: 1280
 * Description: Your three newest posts as cards, with a button to all of them. The button finds the page of your posts by itself, and does not show while there is none.
 *
 * @package Base_Layr
 * @since Base Layr 1.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"display-sm"} -->
<h2 class="wp-block-heading has-display-sm-font-size"><?php esc_html_e( 'Latest posts', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline base-layr-all-posts"} -->
<div class="wp-block-button is-style-outline base-layr-all-posts"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'See all posts', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false},"align":"wide","className":"base-layr-latest-posts","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide base-layr-latest-posts"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<!-- wp:group {"className":"is-style-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->

<!-- wp:post-date {"isLink":true} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"lg"} /-->

<!-- wp:post-excerpt {"excerptLength":24} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:group {"className":"is-style-alert","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-alert"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing here yet', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'New posts will show here.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
