<?php
/**
 * Title: Posts Grid
 * Slug: base-layr/hidden-posts-grid
 * Inserter: no
 * Description: The posts of the current query as a grid of cards, with pagination.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

$base_layr_no_posts = array( __( 'Nothing here yet', 'base-layr' ), __( 'New posts will show here.', 'base-layr' ) );
if ( is_search() ) {
	$base_layr_no_posts = array( __( 'Nothing found', 'base-layr' ), __( 'No posts matched. Try another word.', 'base-layr' ) );
}
?>
<!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"layout":{"type":"grid","columnCount":null,"minimumColumnWidth":"18rem"}} -->
<!-- wp:group {"className":"is-style-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->

<!-- wp:post-date {"isLink":true} /-->

<!-- wp:post-title {"isLink":true,"fontSize":"lg"} /-->

<!-- wp:post-excerpt {"excerptLength":24} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:group {"className":"is-style-alert","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-alert"><!-- wp:paragraph -->
<p><?php echo esc_html( $base_layr_no_posts[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $base_layr_no_posts[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
