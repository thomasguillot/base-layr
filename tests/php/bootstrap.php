<?php
/**
 * Loads the WordPress test library with the theme, and with WooCommerce when WITH_WOOCOMMERCE is 1.
 *
 * @package Base_Layr
 */

$base_layr_tests_dir  = getenv( 'BASE_LAYR_TESTS_DIR' ) ? getenv( 'BASE_LAYR_TESTS_DIR' ) : '/tmp/base-layr-tests';
$base_layr_tests_dir .= '/wordpress-develop/tests/phpunit';
if ( ! file_exists( $base_layr_tests_dir . '/includes/functions.php' ) ) {
	echo 'WordPress test library not found. Run bin/install-wordpress.sh.' . PHP_EOL;
	exit( 1 );
}

require_once dirname( __DIR__, 2 ) . '/vendor/autoload.php';
require_once $base_layr_tests_dir . '/includes/functions.php';

// The roots keep the tests off the copy in wp-content/themes, which is the last archive.
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- The test library reads it.
$GLOBALS['wp_tests_options'] = array(
	'template'        => basename( dirname( __DIR__, 2 ) ),
	'template_root'   => dirname( __DIR__, 3 ),
	'stylesheet'      => basename( dirname( __DIR__, 2 ) ),
	'stylesheet_root' => dirname( __DIR__, 3 ),
);

tests_add_filter(
	'muplugins_loaded',
	static function () {
		register_theme_directory( dirname( __DIR__, 3 ) );
		if ( getenv( 'WITH_WOOCOMMERCE' ) ) {
			require WP_PLUGIN_DIR . '/woocommerce/woocommerce.php';
			tests_add_filter( 'setup_theme', array( 'WC_Install', 'install' ) );
			// A new shop has this option. WooCommerce reads it once, so it has to be there before the first test.
			tests_add_filter(
				'pre_option_woocommerce_hooked_blocks_version',
				static function () {
					return WC()->version;
				}
			);
			// Every test makes the terms for featured and sold out products again. With this class
			// WooCommerce looks their IDs up each time, as in its own tests.
			class_alias( Yoast\PHPUnitPolyfills\Autoload::class, 'WC_Unit_Tests_Bootstrap' );
		}
	}
);

require $base_layr_tests_dir . '/includes/bootstrap.php';
