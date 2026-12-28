<?php
/**
 * Title: Logo Cloud
 * Slug: base-layr/logo-cloud
 * Categories: base-layr, featured
 * Keywords: logos, customers, clients, brands, partners
 * Viewport width: 1280
 * Description: A line of text over a row of customer names with small marks. Replace them with your customers' logos.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

$base_layr_logos = array(
	array(
		'url' => get_theme_file_uri( 'assets/logos/hale-and-sons.svg' ),
		'alt' => __( 'Hale & Sons', 'base-layr' ),
		'w'   => 1.724,
		'h'   => 0.543,
		'dy'  => 0.057,
	),
	array(
		'url' => get_theme_file_uri( 'assets/logos/brightside.svg' ),
		'alt' => __( 'Brightside', 'base-layr' ),
		'w'   => 2.516,
		'h'   => 0.429,
		'dy'  => -0.023,
	),
	array(
		'url' => get_theme_file_uri( 'assets/logos/millworks.svg' ),
		'alt' => __( 'Millworks', 'base-layr' ),
		'w'   => 2.989,
		'h'   => 0.328,
		'dy'  => 0.037,
	),
	array(
		'url' => get_theme_file_uri( 'assets/logos/crosswire.svg' ),
		'alt' => __( 'Crosswire', 'base-layr' ),
		'w'   => 2.587,
		'h'   => 0.404,
		'dy'  => 0.052,
	),
	array(
		'url' => get_theme_file_uri( 'assets/logos/keystone.svg' ),
		'alt' => __( 'Keystone', 'base-layr' ),
		'w'   => 1.402,
		'h'   => 0.9,
	),
	array(
		'url'  => get_theme_file_uri( 'assets/logos/fernhill.svg' ),
		'alt'  => __( 'Fernhill', 'base-layr' ),
		'w'    => 2.246,
		'h'    => 0.471,
		'crop' => array( 0, 0.0403, 1, 0.8306 ),
		'dy'   => 0.103,
	),
);

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-muted","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-muted"><?php esc_html_e( 'Used every day by crews at', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<?php if ( WP_Block_Type_Registry::get_instance()->is_registered( 'simple-logo-gallery/logo' ) ) : ?>
<!-- wp:simple-logo-gallery/logo-gallery {"layout":"wrap","gap":32,"marqueePauseButton":false,"align":"wide"} --><?php foreach ( $base_layr_logos as $base_layr_logo ) : ?>

<!-- wp:simple-logo-gallery/logo <?php echo serialize_block_attributes( $base_layr_logo ); ?> /-->
<?php endforeach; ?>
<!-- /wp:simple-logo-gallery/logo-gallery --><?php else : ?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"textColor":"muted-foreground","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide has-muted-foreground-color has-text-color"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/home","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","lineHeight":"1.4"}},"fontSize":"xl"} -->
<p class="has-xl-font-size" style="font-weight:600;line-height:1.4"><?php esc_html_e( 'Hale & Sons', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/star-filled","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","lineHeight":"1.4"}},"fontSize":"xl"} -->
<p class="has-xl-font-size" style="font-weight:600;line-height:1.4"><?php esc_html_e( 'Brightside', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/store","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","lineHeight":"1.4"}},"fontSize":"xl"} -->
<p class="has-xl-font-size" style="font-weight:600;line-height:1.4"><?php esc_html_e( 'Millworks', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/shuffle","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","lineHeight":"1.4"}},"fontSize":"xl"} -->
<p class="has-xl-font-size" style="font-weight:600;line-height:1.4"><?php esc_html_e( 'Crosswire', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/shield","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","lineHeight":"1.4"}},"fontSize":"xl"} -->
<p class="has-xl-font-size" style="font-weight:600;line-height:1.4"><?php esc_html_e( 'Keystone', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/asterisk","style":{"dimensions":{"width":"1.5rem"}}} /-->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","lineHeight":"1.4"}},"fontSize":"xl"} -->
<p class="has-xl-font-size" style="font-weight:600;line-height:1.4"><?php esc_html_e( 'Fernhill', 'base-layr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><?php endif; ?></div>
<!-- /wp:group -->
