<?php
/**
 * Title: Product Search Results
 * Slug: base-layr/hidden-shop-search
 * Template Types: product-search-results
 * Inserter: no
 * Description: Product search: the search title and field, then the products that match.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"},"padding":{"top":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;padding-top:var(--wp--preset--spacing--50)">
<!-- wp:woocommerce/breadcrumbs /-->

<!-- wp:woocommerce/store-notices /-->

<!-- wp:query-title {"type":"search","level":1,"align":"wide"} /-->

<!-- wp:group {"align":"wide","className":"base-layr-shop-intro","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide base-layr-shop-intro"><!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Search products', 'base-layr' ) ); ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'Search products…', 'base-layr' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'base-layr' ) ); ?>,"query":{"post_type":"product"}} /--></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"base-layr/hidden-shop-products"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
