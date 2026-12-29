<?php
/**
 * Base Layr functions and definitions.
 *
 * @package Base_Layr
 * @since Base Layr 1.0.0
 */

if ( ! function_exists( 'base_layr_setup' ) ) :
	/**
	 * Loads the theme stylesheets in the editors too.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @return void
	 */
	function base_layr_setup() {
		add_editor_style( array( 'style.css', 'assets/css/search.css' ) );
	}
endif;
add_action( 'after_setup_theme', 'base_layr_setup' );

if ( ! function_exists( 'base_layr_asset_version' ) ) :
	/**
	 * Returns a version for a stylesheet that changes when the file does.
	 *
	 * With the theme version alone, browsers keep an edited file from their
	 * cache until the next release.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @param string $file Path of the file, from the theme folder.
	 * @return string The theme version, followed by when the file last changed.
	 */
	function base_layr_asset_version( $file ) {
		$version = wp_get_theme( get_template() )->get( 'Version' );
		$path    = get_parent_theme_file_path( $file );

		return is_readable( $path ) ? $version . '-' . filemtime( $path ) : $version;
	}
endif;

if ( ! function_exists( 'base_layr_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @return void
	 */
	function base_layr_enqueue_styles() {
		wp_enqueue_style(
			'base-layr-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			base_layr_asset_version( 'style.css' )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'base_layr_enqueue_styles' );

if ( ! function_exists( 'base_layr_register_pattern_categories' ) ) :
	/**
	 * Registers the pattern category the theme's patterns share.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @return void
	 */
	function base_layr_register_pattern_categories() {
		register_block_pattern_category(
			'base-layr',
			array(
				'label'       => _x( 'Base Layr', 'Block pattern category', 'base-layr' ),
				'description' => __( 'Sections and full pages. Replace the sample texts with your own.', 'base-layr' ),
			)
		);
	}
endif;
add_action( 'init', 'base_layr_register_pattern_categories' );

if ( ! function_exists( 'base_layr_name_search_landmark' ) ) :
	/**
	 * Names each search landmark after its own label.
	 *
	 * A page often has more than one search form: the one in the header and
	 * another in the content. Each is a landmark, and landmarks of one kind
	 * need names to be told apart by people who move between them. The landmark
	 * is the search element when the block has one, the form otherwise.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @param string $block_content Markup of the Search block.
	 * @param array  $block         The parsed block.
	 * @return string Markup with the landmark named.
	 */
	function base_layr_name_search_landmark( $block_content, $block ) {
		$label = isset( $block['attrs']['label'] ) && is_string( $block['attrs']['label'] ) ? html_entity_decode( wp_strip_all_tags( $block['attrs']['label'] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) : '';
		if ( '' === $label ) {
			$label = __( 'Search', 'base-layr' );
		}

		$tags = new WP_HTML_Tag_Processor( $block_content );
		while ( $tags->next_tag() ) {
			if ( ! in_array( $tags->get_tag(), array( 'SEARCH', 'FORM' ), true ) ) {
				continue;
			}
			if ( null === $tags->get_attribute( 'aria-label' ) ) {
				$tags->set_attribute( 'aria-label', $label );
			}
			break;
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/search', 'base_layr_name_search_landmark', 10, 2 );

if ( ! function_exists( 'base_layr_make_table_scrollable_by_keyboard' ) ) :
	/**
	 * Lets the keyboard reach a table that scrolls sideways.
	 *
	 * On a narrow screen a wide table scrolls inside its figure. Without a
	 * tab stop there, some browsers give keyboard users no way to scroll it.
	 * The stop needs a name, which a table without a caption does not have.
	 *
	 * @since Base Layr 1.0.0
	 *
	 * @param string $block_content Markup of the Table block.
	 * @return string Markup with the figure focusable and named.
	 */
	function base_layr_make_table_scrollable_by_keyboard( $block_content ) {
		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( 'figure' ) && null === $tags->get_attribute( 'tabindex' ) ) {
			$tags->set_attribute( 'tabindex', '0' );
			if ( false === stripos( $block_content, '<figcaption' ) && null === $tags->get_attribute( 'aria-label' ) ) {
				$tags->set_attribute( 'aria-label', __( 'Table', 'base-layr' ) );
			}
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/table', 'base_layr_make_table_scrollable_by_keyboard' );

if ( ! function_exists( 'base_layr_enqueue_back_to_top' ) ) :
	/**
	 * Enqueues the script for a Back to top link, on a page whose footer has one.
	 *
	 * @since Base Layr 1.0.2
	 *
	 * @param string $block_content Markup of the template part.
	 * @return string The same markup.
	 */
	function base_layr_enqueue_back_to_top( $block_content ) {
		if ( preg_match( '/^\s*<footer\b.*?<a\b[^>]*\shref="#(?:top)?"/s', $block_content ) ) {
			wp_enqueue_script_module(
				'base-layr-back-to-top',
				get_parent_theme_file_uri( 'assets/js/back-to-top.js' ),
				array(),
				base_layr_asset_version( 'assets/js/back-to-top.js' )
			);
		}

		return $block_content;
	}
endif;
add_filter( 'render_block_core/template-part', 'base_layr_enqueue_back_to_top' );

if ( ! function_exists( 'base_layr_posts_url' ) ) :
	/**
	 * Returns the address of the page with all posts.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @return string The address, or nothing when no page shows them or there are no posts.
	 */
	function base_layr_posts_url() {
		if ( ! wp_count_posts()->publish ) {
			return '';
		}
		if ( 'page' !== get_option( 'show_on_front' ) ) {
			return home_url( '/' );
		}
		$page = (int) get_option( 'page_for_posts' );

		return $page && 'publish' === get_post_status( $page ) ? (string) get_permalink( $page ) : '';
	}
endif;

if ( ! function_exists( 'base_layr_link_to_posts' ) ) :
	/**
	 * Links the button of the pattern Latest Posts to the page with all posts,
	 * or leaves it out while there is none.
	 *
	 * The page is often chosen after the pattern is added, so the link is not
	 * saved in the pattern. A button with a link of its own keeps it.
	 *
	 * @since Base Layr 1.1.0
	 *
	 * @param string $block_content Markup of the Button block.
	 * @return string Markup with the link, or nothing.
	 */
	function base_layr_link_to_posts( $block_content ) {
		if ( ! str_contains( $block_content, 'base-layr-all-posts' ) ) {
			return $block_content;
		}

		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( ! $tags->next_tag( array( 'class_name' => 'base-layr-all-posts' ) ) || ! $tags->next_tag( 'a' ) || ! in_array( $tags->get_attribute( 'href' ), array( null, true, '', '#' ), true ) ) {
			return $block_content;
		}

		$url = base_layr_posts_url();
		$tags->set_attribute( 'href', $url );

		return $url ? $tags->get_updated_html() : '';
	}
endif;
add_filter( 'render_block_core/button', 'base_layr_link_to_posts' );

require get_parent_theme_file_path( 'inc/page-title.php' );
require get_parent_theme_file_path( 'inc/search.php' );

if ( ! function_exists( 'base_layr_block_has_class' ) ) :
	/**
	 * Says whether a block was given a class.
	 *
	 * @since Base Layr 1.1.1
	 *
	 * @param array  $block      The parsed block.
	 * @param string $class_name Class.
	 * @return bool
	 */
	function base_layr_block_has_class( $block, $class_name ) {
		$classes = $block['attrs']['className'] ?? '';

		return is_string( $classes ) && in_array( $class_name, explode( ' ', $classes ), true );
	}
endif;

if ( class_exists( 'WooCommerce' ) ) {
	require get_parent_theme_file_path( 'inc/shop-sections.php' );
	require get_parent_theme_file_path( 'inc/woocommerce.php' );
} else {
	require get_parent_theme_file_path( 'inc/no-woocommerce.php' );
}
