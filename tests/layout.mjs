/**
 * Checks in a browser that names and words of any length fit on the screen, next to
 * a logo as well: the search field, the account, the cart and the menu of both headers stay in reach,
 * with and without WooCommerce, and no page scrolls sideways.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/layout.mjs
 */

/* eslint-disable no-console -- command-line script. */
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { chromium } from 'playwright';
import { SITE, SLUG, serve, signIn, wp } from './site.mjs';

// 640 pixels is a window of 1280 at 200% zoom, 320 the same window at 400%.
const WIDTHS = [ 320, 390, 599, 600, 640, 782, 959, 960, 1280, 1440 ];
const LONG_WORD = 'Straßenbahnhaltestellenverzeichnis'.repeat( 2 );
const NAMES = [
	'Base Layr',
	'The Millfield and Lower Marlow Community Gazette and Herald',
	LONG_WORD.slice( 0, 60 ),
];
const HEADERS = [ 'header', 'header-action' ];

const SENTENCE =
	'<!-- wp:paragraph --><p>Two texts of the same length share the row in equal parts, whatever the width of the screen.</p><!-- /wp:paragraph -->';
const CONTENT = `
<!-- wp:heading --><h2 class="wp-block-heading">${ LONG_WORD }</h2><!-- /wp:heading -->
<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>https://example.test/${ LONG_WORD }</li><!-- /wp:list-item --></ul><!-- /wp:list -->
<!-- wp:details --><details class="wp-block-details"><summary>${ LONG_WORD }</summary></details><!-- /wp:details -->
<!-- wp:preformatted --><pre class="wp-block-preformatted">${ LONG_WORD }</pre><!-- /wp:preformatted -->
<!-- wp:paragraph {"className":"is-style-badge"} --><p class="is-style-badge">${ LONG_WORD }</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">${ LONG_WORD }</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} --><div class="wp-block-group"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">${ LONG_WORD }</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"is-style-badge"} --><p class="is-style-badge">Most popular</p><!-- /wp:paragraph --></div><!-- /wp:group -->
<!-- wp:group {"className":"even","layout":{"type":"flex","flexWrap":"nowrap"}} --><div class="wp-block-group even">${ SENTENCE.repeat( 2 ) }</div><!-- /wp:group -->`;

// An order of a file with a long name. Prints its address and the IDs to delete.
const ORDER = `
update_option( 'wc_downloads_approved_directories_mode', 'disabled' );
$file = new WC_Product_Download();
$file->set_id( 'file' );
$file->set_name( 'All files' );
$file->set_file( 'https://example.test/file.zip' );
$product = new WC_Product_Simple();
$product->set_name( '${ LONG_WORD }' );
$product->set_regular_price( 5 );
$product->set_virtual( true );
$product->set_downloadable( true );
$product->set_downloads( array( $file ) );
$product->save();
$order = wc_create_order( array( 'customer_id' => 1 ) );
$order->add_product( $product );
$order->calculate_totals();
$order->update_status( 'completed' );
echo wp_json_encode( array( $order->get_checkout_order_received_url(), $order->get_view_order_url(), $order->get_id(), $product->get_id() ) );`;

const problems = [];

// Runs in the page. Names what is not where a visitor can see and press it.
const outOfReach = () => {
	const header = document.querySelector( '.wp-site-blocks > header' );
	const { clientWidth, scrollWidth } = document.documentElement;
	const found = [
		'.wp-block-site-logo a',
		'.wp-block-site-title a',
		'.wp-block-navigation__responsive-container-open',
		'.wp-block-page-list > li:last-child > a',
		'.wp-block-search__input',
		'.wp-block-button__link',
		'.wc-block-customer-account__link',
		'.wc-block-mini-cart__button',
	].filter( ( selector ) => {
		const element = header.querySelector( selector );
		if ( ! element?.checkVisibility() ) {
			return false;
		}
		const { left, right, top, height } = element.getBoundingClientRect();
		const front = document.elementFromPoint(
			( left + right ) / 2,
			top + height / 2
		);
		return left < 0 || right > clientWidth || ! element.contains( front );
	} );
	return scrollWidth > clientWidth
		? [ ...found, `the page, ${ scrollWidth }px wide` ]
		: found;
};

// Runs in the page. Names what is not even: two equal texts in a row, or the space around the menu icon.
const uneven = () => {
	const box = ( selector ) =>
		document.querySelector( selector ).getBoundingClientRect();
	const [ first, last ] = [ 'first', 'last' ].map( ( place ) =>
		box( `.even > p:${ place }-child` )
	);
	const menu = '.wp-block-navigation__responsive-container-open';
	const button = box( menu );
	const icon = box( `${ menu } svg` );
	const pairs = {
		'the widths of two equal texts': [ first.width, last.width ],
		'the sides of the menu icon': [
			icon.left - button.left,
			button.right - icon.right,
		],
	};
	return Object.entries( pairs )
		.filter( ( [ , [ a, b ] ] ) => Math.abs( a - b ) > 1 )
		.map( ( [ name, values ] ) => `${ name }: ${ values.join( ', ' ) }` );
};

// A wide picture, the shape that takes most of the row.
const importLogo = async ( page ) => {
	const file = path.join( os.tmpdir(), `${ SLUG }-logo.png` );
	await page.screenshot( {
		path: file,
		clip: { x: 0, y: 0, width: 600, height: 80 },
	} );
	const id = wp( 'media', 'import', file, '--porcelain' ).trim();
	fs.rmSync( file );
	return id;
};

const stop = await serve();
const browser = await chromium.launch();
try {
	const admin = await signIn( browser );
	const request = ( options ) =>
		admin.evaluate( ( args ) => window.wp.apiFetch( args ), options );
	const visitor = await ( await browser.newContext() ).newPage();
	const logo = await importLogo( admin );
	const check = async ( name, url, page = visitor ) => {
		await page.goto( url );
		for ( const width of WIDTHS ) {
			await page.setViewportSize( { width, height: 800 } );
			const found = await page.evaluate( outOfReach );
			if ( found.length ) {
				problems.push(
					`${ name } at ${ width }: ${ found.join( ', ' ) }`
				);
			}
		}
	};
	const pressTab = async ( times ) => {
		const stops = [];
		for ( let i = 0; i < times; i++ ) {
			await visitor.keyboard.press( 'Tab' );
			const { x } = await visitor.locator( ':focus' ).boundingBox();
			stops.push( Math.round( x ) );
		}
		return stops;
	};

	for ( const store of [ false, true ] ) {
		wp( 'plugin', store ? 'activate' : 'deactivate', 'woocommerce' );
		if ( store ) {
			wp( 'option', 'update', 'woocommerce_coming_soon', 'no' );
		}
		await admin.goto( `${ SITE }/wp-admin/site-editor.php` );
		await admin.waitForFunction( () => window.wp?.apiFetch );
		const { title } = await request( { path: '/wp/v2/settings' } );
		const page = await request( {
			path: '/wp/v2/pages',
			method: 'POST',
			data: { title: LONG_WORD, content: CONTENT, status: 'publish' },
		} );

		for ( const header of HEADERS ) {
			const part = `/wp/v2/template-parts/${ SLUG }//header`;
			await request( {
				path: part,
				method: 'POST',
				data: {
					content: `<!-- wp:pattern {"slug":"${ SLUG }/${ header }"} /-->`,
				},
			} );
			for ( const siteLogo of [ 0, Number( logo ) ] ) {
				for ( const name of NAMES ) {
					await request( {
						path: '/wp/v2/settings',
						method: 'POST',
						data: { title: name, site_logo: siteLogo },
					} );
					await check(
						`"${ name }", ${ header }, ${ siteLogo ? 'with' : 'without' } a logo, ${ store ? 'with' : 'without' } a store,`,
						page.link
					);
				}
			}
			await request( {
				path: '/wp/v2/settings',
				method: 'POST',
				data: { site_logo: 0 },
			} );

			// Below 960 pixels the menu button is last on the screen, but not in the markup.
			await visitor.setViewportSize( { width: 700, height: 800 } );
			await visitor.goto( page.link );
			problems.push( ...( await visitor.evaluate( uneven ) ) );
			await visitor
				.locator( '.wp-site-blocks > header .wp-block-site-title a' )
				.first()
				.focus();
			const stops = await pressTab( store ? 3 : 2 );
			if ( stops.some( ( left, i ) => left < stops[ i - 1 ] ) ) {
				problems.push(
					`${ header }: the Tab key goes to ${ stops.join( ', ' ) }`
				);
			}
			await request( { path: `${ part }?force=true`, method: 'DELETE' } );
		}

		await request( {
			path: '/wp/v2/settings',
			method: 'POST',
			data: { title },
		} );
		await request( {
			path: `/wp/v2/pages/${ page.id }?force=true`,
			method: 'DELETE',
		} );

		if ( store ) {
			const [ received, view, orderId, productId ] = JSON.parse(
				wp( 'eval', ORDER ).trim().split( '\n' ).pop()
			);
			await check( 'The order confirmation', received, admin );
			await check( 'An order in the account', view, admin );
			wp(
				'eval',
				`wc_get_order( ${ orderId } )->delete( true ); wc_get_product( ${ productId } )->delete( true );`
			);
		}
	}
	wp( 'post', 'delete', logo, '--force' );
} finally {
	await browser.close();
	stop();
}

console.log( problems.join( '\n' ) || 'Everything fits' );
process.exitCode = problems.length ? 1 : 0;
