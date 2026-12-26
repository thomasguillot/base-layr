<?php
/**
 * Title: Comparison Table
 * Slug: base-layr/comparison
 * Categories: base-layr, services
 * Keywords: compare, comparison, plans, table, features
 * Viewport width: 1280
 * Description: A table that compares three plans feature by feature, with the middle one highlighted.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom alignwide"><!-- wp:column {"verticalAlignment":"bottom","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:58%"><!-- wp:heading {"fontSize":"display-sm"} -->
<h2 class="wp-block-heading has-display-sm-font-size"><?php esc_html_e( 'Compare the plans', 'base-layr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:42%"><!-- wp:paragraph {"className":"is-style-lead","fontSize":"lg"} -->
<p class="is-style-lead has-lg-font-size"><?php esc_html_e( 'The same product throughout. The larger plans add people and the tools an office needs.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:table {"className":"is-style-comparison"} -->
<figure class="wp-block-table is-style-comparison"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Feature', 'base-layr' ); ?></th><th><?php esc_html_e( 'Solo', 'base-layr' ); ?></th><th><?php esc_html_e( 'Crew', 'base-layr' ); ?></th><th><?php esc_html_e( 'Company', 'base-layr' ); ?></th></tr></thead><tbody><tr><th scope="row"><?php esc_html_e( 'Price per month', 'base-layr' ); ?></th><td><?php esc_html_e( '$0', 'base-layr' ); ?></td><td><?php esc_html_e( '$39', 'base-layr' ); ?></td><td><?php esc_html_e( '$119', 'base-layr' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'People', 'base-layr' ); ?></th><td><?php esc_html_e( '1', 'base-layr' ); ?></td><td><?php esc_html_e( '10', 'base-layr' ); ?></td><td><?php esc_html_e( 'Unlimited', 'base-layr' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Jobs per month', 'base-layr' ); ?></th><td><?php esc_html_e( '20', 'base-layr' ); ?></td><td><?php esc_html_e( 'Unlimited', 'base-layr' ); ?></td><td><?php esc_html_e( 'Unlimited', 'base-layr' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Quotes and invoices', 'base-layr' ); ?></th><td><?php esc_html_e( 'Yes', 'base-layr' ); ?></td><td><?php esc_html_e( 'Yes', 'base-layr' ); ?></td><td><?php esc_html_e( 'Yes', 'base-layr' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Text message reminders', 'base-layr' ); ?></th><td><?php esc_html_e( 'No', 'base-layr' ); ?></td><td><?php esc_html_e( 'Yes', 'base-layr' ); ?></td><td><?php esc_html_e( 'Yes', 'base-layr' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Card payments', 'base-layr' ); ?></th><td><?php esc_html_e( 'No', 'base-layr' ); ?></td><td><?php esc_html_e( 'Yes', 'base-layr' ); ?></td><td><?php esc_html_e( 'Yes', 'base-layr' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Accounting sync', 'base-layr' ); ?></th><td><?php esc_html_e( 'No', 'base-layr' ); ?></td><td><?php esc_html_e( 'No', 'base-layr' ); ?></td><td><?php esc_html_e( 'Yes', 'base-layr' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Support', 'base-layr' ); ?></th><td><?php esc_html_e( 'Email', 'base-layr' ); ?></td><td><?php esc_html_e( 'Phone', 'base-layr' ); ?></td><td><?php esc_html_e( 'Named contact', 'base-layr' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
