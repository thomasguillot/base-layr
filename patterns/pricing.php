<?php
/**
 * Title: Pricing Cards
 * Slug: base-layr/pricing
 * Categories: base-layr, call-to-action
 * Keywords: pricing, plans, cards
 * Viewport width: 1280
 * Description: Three plans as cards, each with a name, a price, a list of what is included and a button.
 *
 * @package Base_Layr
 * @since Base Layr 0.1.0
 */

$base_layr_plans = array(
	array(
		'name'   => __( 'Starter', 'base-layr' ),
		'badge'  => '',
		'price'  => __( '$0', 'base-layr' ),
		'note'   => __( 'For trying things out.', 'base-layr' ),
		'items'  => array( __( 'One site', 'base-layr' ), __( 'Core components', 'base-layr' ), __( 'Community support', 'base-layr' ) ),
		'button' => __( 'Start for free', 'base-layr' ),
		'style'  => 'is-style-outline',
	),
	array(
		'name'   => __( 'Studio', 'base-layr' ),
		'badge'  => __( 'Popular', 'base-layr' ),
		'price'  => __( '$19', 'base-layr' ),
		'note'   => __( 'For freelancers and small studios.', 'base-layr' ),
		'items'  => array( __( 'Five sites', 'base-layr' ), __( 'All components and patterns', 'base-layr' ), __( 'Email support', 'base-layr' ) ),
		'button' => __( 'Choose Studio', 'base-layr' ),
		'style'  => '',
	),
	array(
		'name'   => __( 'Agency', 'base-layr' ),
		'badge'  => '',
		'price'  => __( '$49', 'base-layr' ),
		'note'   => __( 'For teams shipping every week.', 'base-layr' ),
		'items'  => array( __( 'Unlimited sites', 'base-layr' ), __( 'Shared libraries', 'base-layr' ), __( 'Priority support', 'base-layr' ) ),
		'button' => __( 'Contact sales', 'base-layr' ),
		'style'  => 'is-style-secondary',
	),
);
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Simple pricing', 'base-layr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns"><?php foreach ( $base_layr_plans as $base_layr_plan ) : ?><!-- wp:column {"className":"is-style-card"} -->
<div class="wp-block-column is-style-card"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"base"} -->
<h3 class="wp-block-heading has-base-font-size"><?php echo esc_html( $base_layr_plan['name'] ); ?></h3>
<!-- /wp:heading --><?php if ( $base_layr_plan['badge'] ) : ?>

<!-- wp:paragraph {"className":"is-style-badge"} -->
<p class="is-style-badge"><?php echo esc_html( $base_layr_plan['badge'] ); ?></p>
<!-- /wp:paragraph --><?php endif; ?></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","letterSpacing":"-0.025em","lineHeight":"1.1"}},"fontSize":"display-sm"} -->
<p class="has-display-sm-font-size" style="font-weight:600;letter-spacing:-0.025em;line-height:1.1"><?php echo esc_html( $base_layr_plan['price'] ); ?> <span class="has-sm-font-size" style="font-weight:400;letter-spacing:0"><?php esc_html_e( '/ month', 'base-layr' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-muted"} -->
<p class="is-style-muted"><?php echo esc_html( $base_layr_plan['note'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:list {"fontSize":"sm"} -->
<ul class="wp-block-list has-sm-font-size"><?php foreach ( $base_layr_plan['items'] as $base_layr_item ) : ?><!-- wp:list-item -->
<li><?php echo esc_html( $base_layr_item ); ?></li>
<!-- /wp:list-item -->

<?php endforeach; ?></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"width":100<?php echo $base_layr_plan['style'] ? ',"className":"' . esc_attr( $base_layr_plan['style'] ) . '"' : ''; ?>} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100<?php echo $base_layr_plan['style'] ? ' ' . esc_attr( $base_layr_plan['style'] ) : ''; ?>"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html( $base_layr_plan['button'] ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
