<?php
/**
 * Seeds the Base Layr demo site, a fictional web agency.
 *
 * Run with `wp eval-file` on a site that has Base Layr active. Running it again
 * puts the demo content back as written here, without creating duplicates.
 *
 * @package Base_Layr
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( 'base-layr' !== get_stylesheet() ) {
	WP_CLI::error( 'Activate the base-layr theme first.' );
}

require_once __DIR__ . '/helpers.php';

/**
 * Activates Simple Local Avatars when it is installed.
 *
 * @return Simple_Local_Avatars|null The plugin instance, or null when it is not available.
 */
function base_layr_demo_avatar_plugin() {
	global $simple_local_avatars;

	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	$plugin = 'simple-local-avatars/simple-local-avatars.php';
	if ( ! file_exists( WP_PLUGIN_DIR . '/' . $plugin ) ) {
		WP_CLI::warning( 'Simple Local Avatars is not installed. Skipping avatars.' );
		return null;
	}
	$activated = activate_plugin( $plugin );
	if ( is_wp_error( $activated ) ) {
		WP_CLI::error( $activated );
	}
	return $simple_local_avatars;
}

/**
 * Gives a user the photo in media/avatars/.
 *
 * @param Simple_Local_Avatars $plugin  Plugin instance.
 * @param int                  $user_id User ID.
 * @param string               $file    File name without extension.
 */
function base_layr_demo_avatar( $plugin, $user_id, $file ) {
	$id     = base_layr_demo_image( 'avatars/' . $file, get_userdata( $user_id )->display_name );
	$hash   = get_post_meta( $id, '_base_layr_demo_hash', true );
	$avatar = get_user_meta( $user_id, 'simple_local_avatar', true );

	if ( ! isset( $avatar['media_id'] ) || (int) $avatar['media_id'] !== $id || get_user_meta( $user_id, '_base_layr_demo_avatar_hash', true ) !== $hash ) {
		$plugin->assign_new_user_avatar( $id, $user_id );
		update_user_meta( $user_id, '_base_layr_demo_avatar_hash', $hash );
	}
}

/**
 * Reads a content file and fills in its {{url:}}, {{image_url:}} and {{image_id:}} placeholders.
 *
 * @param string $path   Path relative to demo/content/.
 * @param array  $urls   Page URLs by slug.
 * @param array  $images Attachment IDs by image name.
 * @return string Block markup.
 */
function base_layr_demo_content( $path, $urls = array(), $images = array() ) {
	$file = __DIR__ . '/content/' . $path;
	if ( ! is_readable( $file ) ) {
		return '';
	}

	$replace = array();
	foreach ( $urls as $slug => $url ) {
		$replace[ '{{url:' . $slug . '}}' ] = $url;
	}
	foreach ( $images as $name => $id ) {
		$replace[ '{{image_id:' . $name . '}}' ]  = $id;
		$replace[ '{{image_url:' . $name . '}}' ] = wp_get_attachment_url( $id );
	}

	$content = strtr( trim( file_get_contents( $file ) ), $replace );

	return preg_replace_callback(
		'/\{\{pattern:([a-z-]+)\}\}/',
		static function ( $found ) {
			return base_layr_demo_pattern( $found[1] );
		},
		$content
	);
}

/**
 * Returns what the demo says in the Event Page pattern: a workshop on the next
 * four second Fridays, the first of them full.
 *
 * @param string $contact Contact page URL.
 * @return array Texts of the pattern and their replacements.
 */
function base_layr_demo_event( $contact ) {
	$today = new DateTimeImmutable( 'today', wp_timezone() );
	$dates = array();
	$month = $today->modify( 'first day of this month' );
	do {
		$date = $month->modify( 'second friday of this month' );
		if ( $date > $today ) {
			$dates[] = $date;
		}
		$month = $month->modify( '+1 month' );
	} while ( ! isset( $dates[3] ) );

	$replace = array(
		'Open Workshop' => 'Website Workshop',
		'Come in, look around and try a tool. [Place and town]' => 'Bring a laptop and a question about your website. 214 Mill Street, Marlow Falls',
		'Bring something that is broken. We look at it together, and some of it goes home mended.' => 'Bring the page that gives you trouble. We look at it together, and some of it is fixed before you leave.',
		'>Tickets<'     => '>Seats<',
		'[Price], or [price] for children. [Until when people can return a ticket, and how.]' => 'Free. Save a seat so that we have enough chairs, and tell us if you cannot come.',
		'Doors open at [time]. Stay for ten minutes or until we close. There is [coffee, music, a table for children].' => 'Doors open at 12:45. Stay for ten minutes or until we close. There is coffee and a long table for laptops.',
		'[Street and number], near [stop or parking]. The way in is [without steps]. Questions? Call [phone number].' => '214 Mill Street, second floor, near the Route 4 bus stop. Take the freight elevator. Questions? Call (555) 010-0142.',
		'>Sold out<'    => '>Full<',
		'href="#"'      => 'href="' . esc_url( $contact ) . '"',
	);

	// The pattern's four dates, in its order. The first one is crossed out.
	foreach ( array( array( 'Friday, March <strong><s>12</s></strong>', '2 PM to 6 PM' ), array( 'Saturday, March <strong>13</strong>', '10 AM to 4 PM' ), array( 'Sunday, March <strong>14</strong>', '10 AM to 4 PM' ), array( 'Friday, March <strong>19</strong>', '2 PM to 9 PM' ) ) as $index => list( $heading, $hours ) ) {
		$day = $dates[ $index ]->format( 'j' );

		$replace[ $heading ] = $dates[ $index ]->format( 'l, F' ) . ' <strong>' . ( $index ? $day : "<s>{$day}</s>" ) . '</strong>';
		$replace[ $hours ]   = '1 PM to 4 PM';

		if ( $index ) {
			preg_match( '/(\w+), March <strong>(\d+)/', $heading, $old );
			$replace[ "Tickets for {$old[1]}, March {$old[2]}" ] = 'Save a seat for ' . $dates[ $index ]->format( 'l, F j' );
		}
	}

	return $replace;
}

$data = require __DIR__ . '/content/data.php';

$admins = get_users(
	array(
		'role'    => 'administrator',
		'orderby' => 'ID',
		'number'  => 1,
		'fields'  => 'ID',
	)
);
wp_set_current_user( (int) $admins[0] );

foreach ( $data['site'] as $option => $value ) {
	update_option( $option, $value );
}
update_option( 'timezone_string', 'America/New_York' );
update_option( 'date_format', 'F j, Y' );
update_option( 'posts_per_page', 6 );
update_option( 'default_comment_status', 'open' );
update_option( 'thread_comments', 1 );
update_option( 'page_comments', 0 );

global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );

foreach ( array(
	'post' => 'hello-world',
	'page' => 'sample-page',
) as $type => $slug ) {
	$default = get_page_by_path( $slug, OBJECT, $type );
	if ( $default && 'publish' === $default->post_status ) {
		wp_update_post(
			array(
				'ID'          => $default->ID,
				'post_status' => 'draft',
			)
		);
	}
}

$images = array();
foreach ( $data['images'] as $name => $title ) {
	$images[ $name ] = base_layr_demo_image( $name, $title );
}

$authors = array();
foreach ( $data['authors'] as $login => list( $first, $last, $bio ) ) {
	$user = get_user_by( 'login', $login );
	$args = array(
		'user_login'   => $login,
		'user_email'   => $login . '@yourgroovydomain.com',
		'first_name'   => $first,
		'last_name'    => $last,
		'display_name' => $first . ' ' . $last,
		'nickname'     => $first . ' ' . $last,
		'description'  => $bio,
	);
	if ( $user ) {
		$args['ID'] = $user->ID;
		$id         = wp_update_user( $args );
	} else {
		$args['user_pass'] = wp_generate_password( 32 );
		$args['role']      = 'author';
		$id                = wp_insert_user( $args );
	}
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $login . ': ' . $id->get_error_message() );
	}
	$authors[ $login ] = $id;
}

$avatar_plugin = base_layr_demo_avatar_plugin();
if ( $avatar_plugin ) {
	foreach ( $data['authors'] as $login => list( $first, $last ) ) {
		base_layr_demo_avatar( $avatar_plugin, $authors[ $login ], sanitize_title( $first . ' ' . $last ) );
	}
}

// WordPress leaves a draft of a privacy page, which WooCommerce links to. It becomes the demo's.
$draft = get_page_by_path( 'privacy-policy' );
if ( $draft && ! base_layr_demo_find( 'page', 'page-privacy-policy' ) ) {
	update_post_meta( $draft->ID, BASE_LAYR_DEMO_META, 'page-privacy-policy' );
}

$pages = array();
$urls  = array();
foreach ( $data['pages'] as $slug => $title ) {
	$pages[ $slug ] = base_layr_demo_post(
		'page-' . $slug,
		array(
			'post_type'      => 'page',
			'post_title'     => $title,
			'post_name'      => $slug,
			'comment_status' => 'closed',
			'post_author'    => $authors['dana'],
		)
	);
	$urls[ $slug ]  = wp_make_link_relative( home_url( '/' . ( 'home' === $slug ? '' : $slug . '/' ) ) );
}
foreach ( $pages as $slug => $id ) {
	wp_update_post(
		wp_slash(
			array(
				'ID'           => $id,
				'post_content' => 'workshops' === $slug
					? base_layr_demo_pattern( 'page-event', base_layr_demo_event( $urls['contact'] ) )
					: base_layr_demo_content( 'pages/' . $slug . '.html', $urls, $images ),
			)
		)
	);
	if ( ! in_array( $slug, array( 'home', 'blog' ), true ) ) {
		update_post_meta( $id, '_wp_page_template', 'page-no-title' );
	}
}

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $pages['home'] );
update_option( 'page_for_posts', $pages['blog'] );
update_option( 'wp_page_for_privacy_policy', $pages['privacy-policy'] );

$posts = array();
foreach ( $data['posts'] as $slug => $post ) {
	$category = term_exists( $post['category'], 'category' );
	if ( ! $category ) {
		$category = wp_insert_term( $post['category'], 'category' );
	}

	$posts[ $slug ] = base_layr_demo_post(
		'post-' . $slug,
		array(
			'post_type'      => 'post',
			'comment_status' => 'open',
			'post_title'     => $post['title'],
			'post_name'      => $slug,
			'post_date'      => base_layr_demo_date( $post['date'] ),
			'post_author'    => $authors[ $post['author'] ],
			'post_excerpt'   => $post['excerpt'],
			'post_content'   => base_layr_demo_content( 'posts/' . $slug . '.html', $urls, $images ),
			'post_category'  => array( (int) $category['term_id'] ),
		)
	);
	wp_set_post_terms( $posts[ $slug ], $post['tags'], 'post_tag' );
	set_post_thumbnail( $posts[ $slug ], $images[ $post['image'] ] );
}

$comments = array();
foreach ( $data['comments'] as $key => list( $slug, $parent, $name, $date, $text ) ) {
	$found  = get_comments(
		array(
			'meta_key'   => BASE_LAYR_DEMO_META,
			'meta_value' => $key,
			'status'     => 'all',
		)
	);
	$date   = base_layr_demo_date( $date );
	$author = isset( $authors[ $name ] ) ? get_userdata( $authors[ $name ] ) : null;
	$args   = array(
		'comment_post_ID'      => $posts[ $slug ],
		'comment_parent'       => $parent ? $comments[ $parent ] : 0,
		'comment_author'       => $author ? $author->display_name : $name,
		'comment_author_email' => $author ? $author->user_email : sanitize_title( $name ) . '@yourgroovydomain.com',
		'user_id'              => $author ? $author->ID : 0,
		'comment_content'      => $text,
		'comment_date'         => $date,
		'comment_date_gmt'     => get_gmt_from_date( $date ),
		'comment_approved'     => 1,
	);
	if ( $found ) {
		$args['comment_ID'] = $found[0]->comment_ID;
		wp_update_comment( wp_slash( $args ) );
		$comments[ $key ] = (int) $found[0]->comment_ID;
	} else {
		$comments[ $key ] = wp_insert_comment( wp_slash( $args ) );
		add_comment_meta( $comments[ $key ], BASE_LAYR_DEMO_META, $key );
	}
}

// Without the shop, its pages would show blocks that do not work.
if ( ! base_layr_demo_has_shop() ) {
	foreach ( array_keys( ( require __DIR__ . '/content/shop/data.php' )['pages'] ) as $key ) {
		$shop_page = base_layr_demo_find( 'page', 'page-' . $key );
		if ( $shop_page ) {
			wp_update_post(
				array(
					'ID'          => $shop_page,
					'post_status' => 'draft',
				)
			);
		}
	}
}

$menu = base_layr_demo_navigation();

// The theme's Navigation blocks name no menu, so this has to be the only published one.
$others = get_posts(
	array(
		'post_type'   => 'wp_navigation',
		'post_status' => 'publish',
		'exclude'     => array( $menu ),
		'fields'      => 'ids',
		'numberposts' => -1,
	)
);
foreach ( $others as $other ) {
	wp_update_post(
		array(
			'ID'          => $other,
			'post_status' => 'draft',
		)
	);
}

// export-static.py needs the switch to leave out the shop or choose a style.
foreach ( array( 'static-export-switch', 'demo-site' ) as $plugin ) {
	if ( ! wp_mkdir_p( WPMU_PLUGIN_DIR ) || ! copy( __DIR__ . '/' . $plugin . '.php', WPMU_PLUGIN_DIR . '/base-layr-' . $plugin . '.php' ) ) {
		WP_CLI::warning( 'Could not install ' . $plugin . '.php in ' . WPMU_PLUGIN_DIR );
	}
}

$wp_rewrite->flush_rules();
wp_cache_flush();

WP_CLI::success(
	sprintf(
		'Seeded %d pages, %d posts, %d comments, %d images and %d authors.',
		count( $pages ),
		count( $posts ),
		count( $comments ),
		count( $images ),
		count( $authors )
	)
);
