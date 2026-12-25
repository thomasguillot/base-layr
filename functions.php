<?php
/**
 * Base Layr functions and definitions.
 *
 * @package Base_Layr
 * @since Base Layr 0.1.0
 */

if ( ! function_exists( 'base_layr_setup' ) ) :
	/**
	 * Loads the theme stylesheet in the editors too.
	 *
	 * @since Base Layr 0.1.0
	 *
	 * @return void
	 */
	function base_layr_setup() {
		add_editor_style( 'style.css' );
	}
endif;
add_action( 'after_setup_theme', 'base_layr_setup' );

if ( ! function_exists( 'base_layr_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet.
	 *
	 * @since Base Layr 0.1.0
	 *
	 * @return void
	 */
	function base_layr_enqueue_styles() {
		wp_register_style(
			'base-layr-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			wp_get_theme( get_template() )->get( 'Version' )
		);

		// Let WordPress inline the stylesheet, so it is not a render-blocking request.
		wp_style_add_data( 'base-layr-style', 'path', get_parent_theme_file_path( 'style.css' ) );

		wp_enqueue_style( 'base-layr-style' );
	}
endif;
add_action( 'wp_enqueue_scripts', 'base_layr_enqueue_styles' );

if ( ! function_exists( 'base_layr_register_pattern_categories' ) ) :
	/**
	 * Registers the pattern category the theme's patterns share.
	 *
	 * @since Base Layr 0.1.0
	 *
	 * @return void
	 */
	function base_layr_register_pattern_categories() {
		register_block_pattern_category(
			'base-layr',
			array(
				'label'       => _x( 'Base Layr', 'Block pattern category', 'base-layr' ),
				'description' => __( 'Sections built from the theme’s cards, badges and buttons.', 'base-layr' ),
			)
		);
	}
endif;
add_action( 'init', 'base_layr_register_pattern_categories' );
