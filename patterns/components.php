<?php
/**
 * Title: Component Showcase
 * Slug: base-layr/components
 * Categories: base-layr
 * Keywords: styles, kitchen sink, buttons, badges, cards, table
 * Viewport width: 1280
 * Description: The theme's block styles, side by side: buttons, badges, cards, alerts, frames, icons, text styles, lists, quotes, separators, tables, search and details.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

$base_layr_buttons = array(
	''                     => __( 'Default', 'base-layr' ),
	'is-style-secondary'   => __( 'Secondary', 'base-layr' ),
	'is-style-outline'     => __( 'Outline', 'base-layr' ),
	'is-style-ghost'       => __( 'Ghost', 'base-layr' ),
	'is-style-destructive' => __( 'Destructive', 'base-layr' ),
	'is-style-link'        => __( 'Link', 'base-layr' ),
);

$base_layr_badges = array(
	'is-style-badge'             => __( 'Badge', 'base-layr' ),
	'is-style-badge-secondary'   => __( 'Secondary', 'base-layr' ),
	'is-style-badge-outline'     => __( 'Outline', 'base-layr' ),
	'is-style-badge-destructive' => __( 'Destructive', 'base-layr' ),
);

$base_layr_rows = array(
	array( 'A-108', __( 'Paid', 'base-layr' ), __( 'Card', 'base-layr' ), '$84.00' ),
	array( 'A-109', __( 'Sent', 'base-layr' ), __( 'Bank transfer', 'base-layr' ), '$126.50' ),
	array( 'A-110', __( 'Overdue', 'base-layr' ), __( 'Check', 'base-layr' ), '$310.00' ),
	array( 'A-111', __( 'Paid', 'base-layr' ), __( 'Cash', 'base-layr' ), '$59.50' ),
);

$base_layr_tables = array(
	''                  => __( 'Default table, with a caption and a footer.', 'base-layr' ),
	'is-style-stripes'  => __( 'Stripes.', 'base-layr' ),
	'is-style-bordered' => __( 'Bordered.', 'base-layr' ),
);

$base_layr_icons = array( 'calendar', 'envelope', 'map-marker', 'people', 'shield' );
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Buttons', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><?php foreach ( $base_layr_buttons as $base_layr_class => $base_layr_label ) : ?>
<!-- wp:button<?php echo $base_layr_class ? ' {"className":"' . esc_attr( $base_layr_class ) . '"}' : ''; ?> -->
<div class="wp-block-button<?php echo $base_layr_class ? ' ' . esc_attr( $base_layr_class ) : ''; ?>"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html( $base_layr_label ); ?></a></div>
<!-- /wp:button -->

<?php endforeach; ?></div>
<!-- /wp:buttons -->

<!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Badges', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><?php foreach ( $base_layr_badges as $base_layr_class => $base_layr_label ) : ?>
<!-- wp:paragraph {"className":"<?php echo esc_attr( $base_layr_class ); ?>"} -->
<p class="<?php echo esc_attr( $base_layr_class ); ?>"><?php echo esc_html( $base_layr_label ); ?></p>
<!-- /wp:paragraph -->

<?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Cards and alerts', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"base"} -->
<h3 class="wp-block-heading has-base-font-size"><?php esc_html_e( 'Find a page', 'base-layr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><?php esc_html_e( 'A Group block with the Card style, holding a Search block.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Keyword', 'base-layr' ) ); ?>,"placeholder":<?php echo serialize_block_attributes( __( 'Type a word…', 'base-layr' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'base-layr' ) ); ?>} /-->

<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Keyword, with the Outline Button style', 'base-layr' ) ); ?>,"placeholder":<?php echo serialize_block_attributes( __( 'Type a word…', 'base-layr' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'base-layr' ) ); ?>,"className":"is-style-outline-button"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-alert","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-alert"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Heads up', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A Group block with the Alert style. The first line is the title.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-alert-destructive","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-alert-destructive"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Something went wrong', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The Alert, Destructive style, for errors and warnings.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-muted","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-muted"><!-- wp:paragraph {"fontSize":"sm"} -->
<p class="has-sm-font-size"><?php esc_html_e( 'A Group block with the Panel, Muted style: a soft panel without a border.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Frames, icons and lists', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"is-style-frame","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-frame"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"className":"is-style-card"} -->
<div class="wp-block-column is-style-card"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><?php foreach ( $base_layr_icons as $base_layr_icon ) : ?>
<!-- wp:icon {"icon":"core/<?php echo esc_attr( $base_layr_icon ); ?>","className":"is-style-tile"} /-->

<?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><?php esc_html_e( 'Icon blocks with the Tile style, in a card, on a Group with the Frame style.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"is-style-card-highlighted"} -->
<div class="wp-block-column is-style-card-highlighted"><!-- wp:list {"className":"is-style-check"} -->
<ul class="wp-block-list is-style-check"><!-- wp:list-item -->
<li><?php esc_html_e( 'A List block with the Check style', 'base-layr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'In a Column with the Card, Highlighted style', 'base-layr' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Text', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'The Lead style: a larger, quieter paragraph to open a page.', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'A regular paragraph with a <a href="#">link</a>, some <code>inline code</code>, a <kbd>⌘K</kbd> shortcut and <mark>highlighted</mark> words.', 'base-layr' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><?php esc_html_e( 'The Muted style: small secondary text.', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php esc_html_e( 'The van was packed by seven, and the kettle was the last thing in and the first thing out.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Default quote', 'base-layr' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote {"className":"is-style-card"} -->
<blockquote class="wp-block-quote is-style-card"><!-- wp:paragraph -->
<p><?php esc_html_e( 'We replaced three plugins with a handful of block styles, and nobody noticed anything except the speed.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Quote with the Card style', 'base-layr' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Separators', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:separator {"className":"is-style-dashed"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-dashed"/>
<!-- /wp:separator -->

<!-- wp:separator {"className":"is-style-dots"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-dots"/>
<!-- /wp:separator -->

<!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Tables', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<?php foreach ( $base_layr_tables as $base_layr_class => $base_layr_caption ) : ?>
<!-- wp:table<?php echo $base_layr_class ? ' {"className":"' . esc_attr( $base_layr_class ) . '"}' : ''; ?> -->
<figure class="wp-block-table<?php echo $base_layr_class ? ' ' . esc_attr( $base_layr_class ) : ''; ?>"><table class="has-fixed-layout"><thead><tr><th><?php esc_html_e( 'Invoice', 'base-layr' ); ?></th><th><?php esc_html_e( 'Status', 'base-layr' ); ?></th><th><?php esc_html_e( 'Method', 'base-layr' ); ?></th><th><?php esc_html_e( 'Amount', 'base-layr' ); ?></th></tr></thead><tbody><?php foreach ( $base_layr_rows as $base_layr_row ) : ?>
<tr><?php foreach ( $base_layr_row as $base_layr_cell ) : ?>
<td><?php echo esc_html( $base_layr_cell ); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody><tfoot><tr><td><?php esc_html_e( 'Total', 'base-layr' ); ?></td><td></td><td></td><td><?php echo esc_html_x( '$580.00', 'Sample table total', 'base-layr' ); ?></td></tr></tfoot></table><figcaption class="wp-element-caption"><?php echo esc_html( $base_layr_caption ); ?></figcaption></figure>
<!-- /wp:table -->

<?php endforeach; ?>
<!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Details and code', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can a keyboard open this?', 'base-layr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. Press Enter or Space on the question. It needs no script.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can more than one answer be open?', 'base-layr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. Each Details block opens and closes on its own.', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->

<!-- wp:code -->
<pre class="wp-block-code"><code>wp theme activate base-layr</code></pre>
<!-- /wp:code --></div>
<!-- /wp:group -->
