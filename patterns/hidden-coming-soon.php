<?php
/**
 * Title: Coming Soon
 * Slug: base-layr/hidden-coming-soon
 * Template Types: coming-soon
 * Inserter: no
 * Description: What visitors see before a shop opens: the site title, a line of news and a way to log in. When only the shop is closed, the header and the footer stay.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

$base_layr_store_only = 'yes' === get_option( 'woocommerce_store_pages_only', 'no' );
?>
<!-- wp:woocommerce/coming-soon {"className":"base-layr-coming-soon"} -->
<div class="wp-block-woocommerce-coming-soon base-layr-coming-soon">
<?php
if ( $base_layr_store_only ) :
	?>
	<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<?php endif; ?><!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0"><!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|30"},"dimensions":{"minHeight":"<?php echo $base_layr_store_only ? '60vh' : '100vh'; ?>"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide" style="min-height:<?php echo $base_layr_store_only ? '60vh' : '100vh'; ?>;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:paragraph {"className":"is-style-badge-outline"} -->
<p class="is-style-badge-outline"><?php esc_html_e( 'Coming soon', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center"}},"fontSize":"display-lg"} -->
<h1 class="wp-block-heading has-text-align-center has-display-lg-font-size"><?php echo $base_layr_store_only ? esc_html__( 'The shop opens soon', 'base-layr' ) : esc_html( get_bloginfo( 'name' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center is-style-lead"><?php esc_html_e( 'We are putting the last things in place. Please come back later.', 'base-layr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( wp_login_url() ); ?>"><?php esc_html_e( 'Log in', 'base-layr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></main>
<!-- /wp:group --><?php if ( $base_layr_store_only ) : ?>

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /--><?php endif; ?></div>
<!-- /wp:woocommerce/coming-soon -->
