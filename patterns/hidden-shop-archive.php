<?php
/**
 * Title: Product Archives
 * Slug: base-layr/hidden-shop-archive
 * Template Types: archive-product, taxonomy-product_cat, taxonomy-product_tag, taxonomy-product_brand, taxonomy-product_attribute
 * Inserter: no
 * Description: A shop page: breadcrumbs, title and description, then the products.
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

<!-- wp:group {"align":"wide","className":"base-layr-shop-intro","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide base-layr-shop-intro"><!-- wp:query-title {"type":"archive","level":1,"showPrefix":false} /-->

<!-- wp:term-description /--></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"base-layr/hidden-shop-products"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
