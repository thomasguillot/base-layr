/**
 * Checks in a browser that names and words of any length fit on the screen, next to
 * a logo as well: the search, the account, the cart and the menu of both
 * headers stay in reach, with and without WooCommerce, and no page scrolls
 * sideways. A logo of any shape stays large enough to read, and takes the same room
 * in the Site Editor, where a drag saves the width on the screen. With text at 200%
 * the title and the rest of every header stay in reach on a phone. The lines of three
 * shop home pages keep their columns with a long name, a long number and no picture.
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
import {
	LAUNCH,
	SITE,
	SLUG,
	serve,
	setTextSize,
	signIn,
	startOver,
	wp,
} from './site.mjs';

// 640 pixels is a window of 1280 at 200% zoom, 320 the same window at 400%.
const WIDTHS = [ 320, 390, 599, 600, 640, 782, 959, 960, 1280, 1440 ];
const LONG_WORD = 'Straßenbahnhaltestellenverzeichnis'.repeat( 2 );
const NAMES = [
	'Base Layr',
	'The Millfield and Lower Marlow Community Gazette and Herald',
	LONG_WORD.slice( 0, 60 ),
];
const HEADERS = [ 'header', 'header-action' ];

// The logo is 36 pixels high at most. A wide one may take less, so that the rest of the header fits.
const LOGO_HEIGHT = 36;
const LOGOS = {
	wide: { width: 600, height: 80, alone: 20, titled: 15 },
	square: {
		width: 400,
		height: 400,
		alone: LOGO_HEIGHT,
		titled: LOGO_HEIGHT,
	},
	tall: { width: 80, height: 400, alone: LOGO_HEIGHT, titled: LOGO_HEIGHT },
};

const SENTENCE =
	'<!-- wp:paragraph --><p>Two texts of the same length share the row in equal parts, whatever the width of the screen.</p><!-- /wp:paragraph -->';
const CELL =
	'A sentence in a table cell wraps in its column instead of running off to the side.';
const TABLE = `<!-- wp:table --><figure class="wp-block-table is-fitting"><table><tbody><tr><td>${ CELL }</td><td>${ CELL }</td></tr></tbody></table></figure><!-- /wp:table -->`;
const ROW = '<td>M</td><td>18</td><td>20</td><td>22</td>';
const SIZES = `<!-- wp:table --><figure class="wp-block-table is-fitting"><table><tbody><tr>${ ROW }</tr></tbody></table></figure><!-- /wp:table -->`;
const CONTENT = `
<!-- wp:heading --><h2 class="wp-block-heading">${ LONG_WORD }</h2><!-- /wp:heading -->
<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>https://example.test/${ LONG_WORD }</li><!-- /wp:list-item --></ul><!-- /wp:list -->
<!-- wp:details --><details class="wp-block-details"><summary>${ LONG_WORD }</summary></details><!-- /wp:details -->
<!-- wp:preformatted --><pre class="wp-block-preformatted">${ LONG_WORD }</pre><!-- /wp:preformatted -->
<!-- wp:paragraph {"className":"is-style-badge"} --><p class="is-style-badge">${ LONG_WORD }</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">${ LONG_WORD }</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} --><div class="wp-block-group"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">${ LONG_WORD }</h3><!-- /wp:heading --><!-- wp:paragraph {"className":"is-style-badge"} --><p class="is-style-badge">Most popular</p><!-- /wp:paragraph --></div><!-- /wp:group -->
<!-- wp:group {"className":"even","layout":{"type":"flex","flexWrap":"nowrap"}} --><div class="wp-block-group even">${ SENTENCE.repeat( 2 ) }</div><!-- /wp:group -->
${ TABLE }
${ SIZES }`;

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

// Pages of three shop patterns with four products, and what to delete. All but the last product are in a category.
const SHOP_PAGES = `
$file = wp_upload_bits( 'square.png', null, base64_decode( 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==' ) );
$picture = wp_insert_attachment( array( 'post_mime_type' => 'image/png', 'post_status' => 'inherit' ), $file['file'] );
wp_update_attachment_metadata( $picture, array( 'width' => 1, 'height' => 1, 'file' => _wp_relative_upload_path( $file['file'] ) ) );
$category = wp_insert_term( 'Candles', 'product_cat' )['term_id'];
$products = array();
foreach ( array( array( 'Taper', 'T-1', $picture ), array( 'Holder', '', 0 ), array( '${ 'Beeswax dinner candle '.repeat(
	4
) }', 'BEESWAX-DINNER-CANDLE-0001-EU-RECYCLED', $picture ), array( 'Match box', 'M-1', $picture ) ) as $i => $line ) {
	$product = new WC_Product_Simple();
	$product->set_props( array( 'name' => $line[0], 'sku' => $line[1], 'image_id' => $line[2], 'regular_price' => 32, 'category_ids' => $i < 3 ? array( $category ) : array() ) );
	$products[] = $product->save();
}
$pages = array();
foreach ( array( 'index', 'letter', 'price-list' ) as $name ) {
	$content = WP_Block_Patterns_Registry::get_instance()->get_registered( "${ SLUG }/shop-home-$name" )['content'];
	$pages[ $name ] = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $name, 'post_content' => $content ) ) );
}
echo wp_json_encode( array( 'pages' => array_map( 'get_permalink', $pages ), 'products' => $products, 'category' => $category, 'posts' => array_merge( array_values( $pages ), array( $picture ) ) ) );`;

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
		'.wp-block-search__button',
		'.wp-block-button__link',
		'.wc-block-customer-account__link',
		'.wc-block-mini-cart__button',
		'.wc-block-cart-link',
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
	for ( const table of document.querySelectorAll(
		'.wp-block-table.is-fitting'
	) ) {
		if ( table.scrollWidth > table.clientWidth ) {
			found.push( `a table, ${ table.scrollWidth }px wide` );
		}
	}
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

// Runs in the page. Measures the lines of a shop home page, from the start of the page.
const measureLines = () => {
	const boxes = ( selector ) =>
		[ ...document.querySelectorAll( selector ) ]
			.filter( ( element ) => element.checkVisibility() )
			.map( ( element ) => element.getBoundingClientRect() );
	const round = ( values ) => [ ...new Set( values.map( Math.round ) ) ];
	return {
		pictures: round(
			boxes( '.base-layr-enclosed img' ).map( ( { width } ) => width )
		),
		names: round(
			boxes( '.base-layr-enclosed h3' ).map( ( { left } ) => left )
		),
		prices: round(
			boxes( '.base-layr-index .wc-block-components-product-price' )
				.map( ( { right } ) => right )
				.sort( ( a, b ) => b - a )
				.slice( 0, 3 )
		),
		narrowest: Math.min(
			...boxes( '.base-layr-price-row > h3' ).map(
				( { width } ) => width
			)
		),
		gaps: round(
			[
				...document.querySelectorAll(
					'.base-layr-price-columns .wc-block-product-template'
				),
			].map(
				( list ) =>
					list.getBoundingClientRect().top -
					list
						.closest( '.wp-block-term, .base-layr-price-rest' )
						.querySelector( 'h2' )
						.getBoundingClientRect().bottom
			)
		),
		headings: [
			...document.querySelectorAll( '.base-layr-price-columns h2' ),
		]
			.filter( ( heading ) => heading.checkVisibility() )
			.map( ( heading ) => heading.textContent.trim() ),
		buttons: boxes( '.base-layr-shop-link a' ).length,
	};
};

const importLogo = async ( page, { width, height } ) => {
	const file = path.join( os.tmpdir(), `${ SLUG }-logo.png` );
	await page.screenshot( {
		path: file,
		clip: { x: 0, y: 0, width, height },
	} );
	// A PHP notice can come before the ID.
	const id = wp( 'media', 'import', file, '--porcelain' )
		.trim()
		.split( '\n' )
		.pop();
	fs.rmSync( file );
	if ( ! /^\d+$/.test( id ) ) {
		throw new Error( `wp media import printed no ID: ${ id }` );
	}
	return id;
};

const stop = await serve();
startOver();
const browser = await chromium.launch( LAUNCH );
try {
	const admin = await signIn( browser );
	const request = ( options ) =>
		admin.evaluate( ( args ) => window.wp.apiFetch( args ), options );
	const visitor = await ( await browser.newContext() ).newPage();
	const reader = await ( await browser.newContext() ).newPage();
	await setTextSize( reader, 200 );
	const logos = {};
	for ( const [ shape, size ] of Object.entries( LOGOS ) ) {
		logos[ shape ] = await importLogo( admin, size );
	}
	const checkLogo = async ( name, url, shape, isAlone ) => {
		const { width: naturalWidth, height: naturalHeight } = LOGOS[ shape ];
		const lowest = LOGOS[ shape ][ isAlone ? 'alone' : 'titled' ];
		await visitor.goto( url );
		for ( const width of WIDTHS ) {
			await visitor.setViewportSize( { width, height: 800 } );
			const logo = await visitor
				.locator( '.wp-site-blocks > header .wp-block-site-logo img' )
				.first()
				.boundingBox();
			const expected = width < 960 ? lowest : LOGO_HEIGHT;
			if (
				logo.height < expected - 0.5 ||
				logo.height > LOGO_HEIGHT + 0.5 ||
				Math.abs(
					logo.width / logo.height - naturalWidth / naturalHeight
				) > 0.2
			) {
				problems.push(
					`${ name } at ${ width }: a ${ shape } logo of ${ logo.width } by ${ logo.height }`
				);
			}
		}
	};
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
	// The title keeps the room for its first words, and the rest of the header stays in reach.
	const checkLargeText = async ( name ) => {
		await reader.goto( SITE );
		for ( const width of [ 320, 390, 599 ] ) {
			await reader.setViewportSize( { width, height: 844 } );
			const found = await reader.evaluate( outOfReach );
			const title = await reader
				.locator( '.wp-site-blocks > header .wp-block-site-title a' )
				.first()
				.boundingBox();
			if ( title.width < 80 ) {
				found.push( `a title of ${ title.width }px` );
			}
			const covered = await reader.evaluate( () => {
				window.scrollTo( 0, 400 );
				const { bottom } = document
					.querySelector( '.wp-site-blocks > header' )
					.getBoundingClientRect();
				window.scrollTo( 0, 0 );
				return bottom;
			} );
			if ( covered > 144 ) {
				found.push( `a header over ${ covered }px of the text` );
			}
			if ( found.length ) {
				problems.push(
					`${ name } text at 200% at ${ width }: ${ found.join( ', ' ) }`
				);
			}
		}
	};
	const checkEditor = async ( name, shape, width ) => {
		const { width: naturalWidth, height: naturalHeight } = LOGOS[ shape ];
		const expected =
			width || ( naturalWidth * LOGO_HEIGHT ) / naturalHeight;
		await admin.goto(
			`${ SITE }/wp-admin/site-editor.php?postType=wp_template_part&postId=${ SLUG }%2F%2Fheader&canvas=edit`
		);
		const canvas = admin.frameLocator( 'iframe[name="editor-canvas"]' );
		// The editor moves the picture into this box once it knows its size.
		await canvas
			.locator(
				'.wp-block-site-logo .components-resizable-box__container img'
			)
			.evaluate( ( image ) => image.decode() );
		const logo = await canvas
			.locator( '.wp-block-site-logo' )
			.boundingBox();
		const title = await canvas
			.locator( '.wp-block-site-title' )
			.boundingBox();
		const gap = title.x - logo.x - logo.width;
		if (
			Math.abs( logo.width - expected ) > 0.5 ||
			( ! width && logo.height > LOGO_HEIGHT + 0.5 ) ||
			Math.abs( gap - 12 ) > 0.5
		) {
			problems.push(
				`${ name } in the editor, ${ width || 'no' } width set: a ${ shape } logo in a box of ${ logo.width } by ${ logo.height }, ${ gap } before the title`
			);
		}
	};
	// Without a width there is nothing to drag: WordPress would count from 120 pixels, whatever the logo measures.
	const checkDrag = async ( shape, width ) => {
		const box = admin
			.frameLocator( 'iframe[name="editor-canvas"]' )
			.locator(
				'.wp-block-site-logo .components-resizable-box__container'
			);
		await box.click();
		const { x, y, width: shown, height } = await box.boundingBox();
		await admin.mouse.move( x + shown, y + height / 2 );
		await admin.mouse.down();
		await admin.mouse.move( x + shown + 20, y + height / 2, { steps: 4 } );
		await admin.mouse.up();
		const saved = await admin.evaluate( () => {
			const { getBlocksByName, getBlockAttributes } =
				window.wp.data.select( 'core/block-editor' );
			const [ logo ] = getBlocksByName( 'core/site-logo' );
			return getBlockAttributes( logo ).width ?? 0;
		} );
		if ( saved !== ( width && width + 20 ) ) {
			problems.push(
				`A ${ shape } logo with ${ width || 'no' } width set, dragged from ${ shown } to ${ shown + 20 }, saves ${ saved || 'no width' }`
			);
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
			for ( const siteLogo of [ 0, Number( logos.wide ) ] ) {
				for ( const name of NAMES ) {
					await request( {
						path: '/wp/v2/settings',
						method: 'POST',
						data: { title: name, site_logo: siteLogo },
					} );
					const label = `"${ name }", ${ header }, ${ siteLogo ? 'with' : 'without' } a logo, ${ store ? 'with' : 'without' } a store,`;
					await check( label, page.link );
					if ( ! siteLogo ) {
						await checkLargeText( label );
					}
				}
			}
			const { content } = (
				await request( { path: '/wp/v2/block-patterns/patterns' } )
			).find( ( { name } ) => name === `${ SLUG }/${ header }` );
			for ( const isAlone of [ false, true ] ) {
				await request( {
					path: part,
					method: 'POST',
					data: {
						content: isAlone
							? content.replace( /<!-- wp:site-title .*?-->/, '' )
							: content,
					},
				} );
				for ( const [ shape, logo ] of Object.entries( logos ) ) {
					await request( {
						path: '/wp/v2/settings',
						method: 'POST',
						data: { title: NAMES[ 0 ], site_logo: Number( logo ) },
					} );
					const name = `${ header }, ${ isAlone ? 'without' : 'with' } a title, ${ store ? 'with' : 'without' } a store,`;
					await checkLogo( name, page.link, shape, isAlone );
					await check( `${ name } a ${ shape } logo`, page.link );
				}
			}
			await request( {
				path: '/wp/v2/settings',
				method: 'POST',
				data: { site_logo: 0 },
			} );
			await request( {
				path: part,
				method: 'POST',
				data: { content },
			} );

			// Below 960 pixels the menu button is last on the screen, but not in the markup.
			await visitor.setViewportSize( { width: 700, height: 800 } );
			await visitor.goto( page.link );
			problems.push( ...( await visitor.evaluate( uneven ) ) );
			await visitor
				.locator( '.wp-site-blocks > header .wp-block-site-title a' )
				.first()
				.focus();
			const stops = await pressTab( store ? 4 : 2 );
			if ( stops.some( ( left, i ) => left < stops[ i - 1 ] ) ) {
				problems.push(
					`${ header }: the Tab key goes to ${ stops.join( ', ' ) }`
				);
			}
			await request( { path: `${ part }?force=true`, method: 'DELETE' } );
		}

		if ( store ) {
			const part = `/wp/v2/template-parts/${ SLUG }//header`;
			await request( {
				path: part,
				method: 'POST',
				data: {
					content: `<!-- wp:pattern {"slug":"${ SLUG }/hidden-checkout-header"} /-->`,
				},
			} );
			for ( const name of NAMES ) {
				await request( {
					path: '/wp/v2/settings',
					method: 'POST',
					data: { title: name },
				} );
				await checkLargeText( `"${ name }", the checkout header,` );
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

			const shop = JSON.parse(
				wp( 'eval', SHOP_PAGES ).trim().split( '\n' ).pop()
			);
			const expect = ( name, isRight, found ) => {
				if ( ! isRight ) {
					problems.push( `${ name }: ${ JSON.stringify( found ) }` );
				}
			};
			for ( const [ name, url ] of Object.entries( shop.pages ) ) {
				await check( `Shop home page ${ name }`, url );
			}
			for ( const width of [ 320, 390, 1280 ] ) {
				await visitor.setViewportSize( { width, height: 800 } );
				await visitor.goto( shop.pages.letter );
				const { pictures, names } =
					await visitor.evaluate( measureLines );
				expect(
					`Pictures in a letter at ${ width }`,
					pictures.join() === '72',
					pictures
				);
				expect(
					`Starts of the names in a letter at ${ width }`,
					names.length === ( width < 782 ? 1 : 2 ),
					names
				);
				await visitor.goto( shop.pages[ 'price-list' ] );
				const { narrowest, gaps, buttons } =
					await visitor.evaluate( measureLines );
				expect(
					`Buttons to the shop below a price list at ${ width }`,
					buttons === 1,
					buttons
				);
				expect(
					`Narrowest name in a price list at ${ width }`,
					narrowest > 120,
					narrowest
				);
				expect(
					`Space above the first line of a price list at ${ width }`,
					gaps.length === 1,
					gaps
				);
			}
			await visitor.goto( shop.pages.index );
			const { prices } = await visitor.evaluate( measureLines );
			expect(
				'Ends of the prices in an index',
				prices.length === 1,
				prices
			);

			wp(
				'eval',
				`foreach ( array( ${ shop.products } ) as $id ) { $product = wc_get_product( $id ); $product->set_stock_status( 'outofstock' ); $product->save(); }`
			);
			await visitor.goto( shop.pages[ 'price-list' ] );
			const { headings, buttons } =
				await visitor.evaluate( measureLines );
			expect(
				'Buttons to the shop below a price list with nothing in stock',
				buttons === 0,
				buttons
			);
			expect(
				'Headings of a price list with nothing in stock',
				headings.join() === 'Before you order',
				headings
			);
			wp( 'post', 'delete', ...shop.posts.map( String ), '--force' );
			wp(
				'eval',
				`foreach ( array( ${ shop.products } ) as $id ) { wc_get_product( $id )->delete( true ); } wp_delete_term( ${ shop.category }, 'product_cat' );`
			);
		}
	}

	await admin.setViewportSize( { width: 1440, height: 900 } );
	await admin.goto( `${ SITE }/wp-admin/site-editor.php` );
	await admin.waitForFunction( () => window.wp?.apiFetch );
	// A new site opens guides that lie over the canvas and take the clicks.
	wp(
		'eval',
		`update_user_meta( 1, $GLOBALS['wpdb']->get_blog_prefix() . 'persisted_preferences', array( '_modified' => gmdate( 'c' ), 'core/edit-site' => array_fill_keys( array( 'welcomeGuide', 'welcomeGuidePage', 'welcomeGuideStyles', 'welcomeGuideTemplate' ), false ) ) );`
	);
	const patterns = await request( {
		path: '/wp/v2/block-patterns/patterns',
	} );
	const headerPart = `/wp/v2/template-parts/${ SLUG }//header`;
	for ( const header of [ ...HEADERS, 'hidden-checkout-header' ] ) {
		const { content } = patterns.find(
			( { name } ) => name === `${ SLUG }/${ header }`
		);
		for ( const width of [ 0, 160 ] ) {
			await request( {
				path: headerPart,
				method: 'POST',
				data: {
					content: width
						? content.replace(
								'wp:site-logo',
								`wp:site-logo {"width":${ width }}`
							)
						: content,
				},
			} );
			for ( const [ shape, logo ] of Object.entries( logos ) ) {
				await request( {
					path: '/wp/v2/settings',
					method: 'POST',
					data: { site_logo: Number( logo ) },
				} );
				await checkEditor( header, shape, width );
				if ( header === 'header' && shape !== 'tall' ) {
					await checkDrag( shape, width );
				}
			}
		}
	}
	await request( { path: `${ headerPart }?force=true`, method: 'DELETE' } );
	await request( {
		path: '/wp/v2/settings',
		method: 'POST',
		data: { site_logo: 0 },
	} );
	wp( 'post', 'delete', ...Object.values( logos ), '--force' );
} finally {
	await browser.close();
	stop();
}

console.log( problems.join( '\n' ) || 'Everything fits' );
process.exitCode = problems.length ? 1 : 0;
