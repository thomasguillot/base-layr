/**
 * The WordPress site that bin/install-wordpress.sh sets up, for the tests that
 * need a browser. BASE_LAYR_TESTS_DIR is the folder it is in, and
 * BASE_LAYR_TESTS_PORT the port it answers on.
 */

import net from 'node:net';
import path from 'node:path';
import { execFileSync, spawn } from 'node:child_process';

export const SLUG = 'base-layr';
export const PORT = Number( process.env.BASE_LAYR_TESTS_PORT ?? 8889 );
export const SITE = `http://127.0.0.1:${ PORT }`;

const wordpress = path.join(
	process.env.BASE_LAYR_TESTS_DIR ?? `/tmp/${ SLUG }-tests`,
	'wordpress'
);

// Ctrl+C also reaches the commands that a script started. WP-CLI ignores it, so the
// script itself can end what it began.
export const wp = ( ...args ) =>
	execFileSync(
		'sh',
		[
			'-c',
			'trap "" HUP INT TERM; exec wp "$@"',
			'wp',
			`--path=${ wordpress }`,
			...args,
		],
		{
			encoding: 'utf8',
			stdio: [ 'ignore', 'pipe', 'inherit' ],
		}
	);

// Puts back what startOver() wrote down: what is newer than the last post and the last
// term goes, and the options get their old value.
const PUT_BACK = `
global $wpdb;
$before = get_option( 'base_layr_before_test' );
if ( $before ) {
	$orders = function_exists( 'wc_get_orders' ) ? wc_get_orders( array( 'limit' => -1, 'return' => 'ids' ) ) : array();
	foreach ( $orders as $id ) {
		if ( $id > $before['post'] ) {
			wc_get_order( $id )->delete( true );
		}
	}
	foreach ( $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM $wpdb->posts WHERE ID > %d", $before['post'] ) ) as $id ) {
		wp_delete_post( $id, true );
	}
	foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT term_id, taxonomy FROM $wpdb->term_taxonomy WHERE term_id > %d", $before['term'] ) ) as $term ) {
		wp_delete_term( $term->term_id, $term->taxonomy );
	}
	foreach ( $before['options'] as $name => $value ) {
		null === $value ? delete_option( $name ) : update_option( $name, $value );
	}
	delete_option( 'base_layr_before_test' );
}`;

const WRITE_DOWN = `
global $wpdb;
$options = array();
foreach ( array( 'blogname', 'site_logo', 'wc_downloads_approved_directories_mode', 'woocommerce_calc_taxes', 'woocommerce_cod_settings', 'woocommerce_coming_soon', 'woocommerce_price_display_suffix' ) as $name ) {
	$options[ $name ] = get_option( $name, null );
}
update_option(
	'base_layr_before_test',
	array(
		'post'    => (int) $wpdb->get_var( "SELECT MAX( ID ) FROM $wpdb->posts" ),
		'term'    => (int) $wpdb->get_var( "SELECT MAX( term_id ) FROM $wpdb->terms" ),
		'options' => $options,
	)
);`;

/**
 * Starts a test that adds something to the site. When the script ends, also with
 * Ctrl+C, the site is as it was. After a script that was killed, the next one
 * that calls this does it first.
 */
export function startOver() {
	const putBack = () => {
		wp( 'plugin', 'activate', 'woocommerce', '--quiet' );
		wp( 'eval', PUT_BACK );
	};
	putBack();
	wp( 'eval', WRITE_DOWN );
	process.once( 'exit', putBack );
}

const answers = ( port ) =>
	new Promise( ( resolve ) => {
		const socket = net.connect( port, '127.0.0.1' );
		socket.once( 'connect', () => {
			socket.destroy();
			resolve( true );
		} );
		socket.once( 'error', () => resolve( false ) );
	} );

/**
 * Serves a folder with PHP until the returned function is called, or this
 * script ends.
 *
 * PHP leaves its workers running when only the first process is stopped, so the
 * server gets a process group of its own, and the whole group is stopped.
 *
 * @param {string} folder Folder to serve.
 * @param {number} port   Port, which has to be free: a server left there would answer for another folder.
 * @return {Promise<() => void>} Stops the server.
 */
export async function serve( folder = wordpress, port = PORT ) {
	if ( await answers( port ) ) {
		throw new Error(
			`Port ${ port } is in use. Stop what runs there first.`
		);
	}

	const server = spawn(
		'php',
		[ '-S', `127.0.0.1:${ port }`, '-t', folder ],
		{
			detached: true,
			env: { ...process.env, PHP_CLI_SERVER_WORKERS: '4' },
			stdio: 'ignore',
		}
	);
	let running = true;
	server.once( 'error', () => ( running = false ) );
	server.once( 'exit', () => ( running = false ) );

	const stop = () => {
		if ( running ) {
			running = false;
			process.kill( -server.pid );
		}
	};
	process.once( 'exit', stop );
	// Stays in place after the first signal: without it, a second one would end the
	// script in the middle of what runs on exit.
	for ( const signal of [ 'SIGINT', 'SIGTERM', 'SIGHUP' ] ) {
		process.on( signal, () => process.exit( 1 ) );
	}

	while ( ! ( await answers( port ) ) ) {
		if ( ! running ) {
			throw new Error( `PHP could not serve ${ folder }.` );
		}
		await new Promise( ( resolve ) => setTimeout( resolve, 50 ) );
	}
	return stop;
}

// Playwright would end the script itself, before the server is stopped.
export const LAUNCH = { handleSIGINT: false, handleSIGTERM: false };

/**
 * Starts a browser with a scrollbar that takes room from the page, as on Windows and
 * Linux. Without it a page can fit here and not there. Chromium only.
 *
 * @param {Object} chromium Chromium of Playwright.
 * @return {Promise<Object>} Browser.
 */
export async function launchWithScrollbar( chromium ) {
	const browser = await chromium.launch( {
		...LAUNCH,
		ignoreDefaultArgs: [ '--hide-scrollbars' ],
	} );
	const newPage = browser.newPage.bind( browser );
	browser.newPage = async ( options ) => {
		const page = await newPage( options );
		await page.addInitScript( () => {
			document.addEventListener( 'DOMContentLoaded', () => {
				const style = document.createElement( 'style' );
				style.textContent =
					'html { overflow-y: scroll } ::-webkit-scrollbar { width: 16px }';
				document.head.append( style );
			} );
		} );
		return page;
	};
	return browser;
}

/**
 * Sets the size of text in the settings of the browser, as people do who need
 * larger text. Chromium only.
 *
 * @param {Object} page    Page.
 * @param {number} percent Size, 100 is the usual one.
 */
export async function setTextSize( page, percent ) {
	const session = await page.context().newCDPSession( page );
	await session.send( 'Page.setFontSizes', {
		fontSizes: { standard: ( 16 * percent ) / 100 },
	} );
}

/**
 * Signs in as the administrator of the site.
 *
 * @param {Object} browser Browser.
 * @return {Promise<Object>} A page of the dashboard.
 */
export async function signIn( browser ) {
	const page = await browser.newPage();
	await page.goto( `${ SITE }/wp-login.php` );
	await page.fill( '#user_login', 'admin' );
	await page.fill( '#user_pass', 'password' );
	await page.click( '#wp-submit' );
	await page.waitForURL( /wp-admin/ );
	return page;
}
