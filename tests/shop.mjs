/**
 * Checks the shop in a browser. With the filters open on a phone, every filter can be
 * seen and pressed. With text at 200% the shop page does not scroll sideways.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/shop.mjs
 */

/* eslint-disable no-console -- command-line script. */
import assert from 'node:assert/strict';
import { chromium } from 'playwright';
import { LAUNCH, serve, setTextSize, startOver, wp } from './site.mjs';

// The kinds of attributes are kept in a table of their own, and gone again with REMOVE.
const ATTRIBUTES = [ 'Color', 'Material', 'Size' ];

const REMOVE = `
foreach ( wc_get_attribute_taxonomies() as $attribute ) {
	if ( str_starts_with( $attribute->attribute_name, 'shop-test-' ) ) {
		register_taxonomy( 'pa_' . $attribute->attribute_name, 'product' );
		wc_delete_attribute( $attribute->attribute_id );
	}
}`;

// Products that give every filter something to choose. Prints the address of the shop.
const CONTENT = `${ REMOVE }
update_option( 'woocommerce_coming_soon', 'no' );
$attributes = array();
foreach ( array( '${ ATTRIBUTES.join( "', '" ) }' ) as $name ) {
	$slug = 'shop-test-' . strtolower( $name );
	$id   = wc_create_attribute( array( 'name' => $name, 'slug' => $slug ) );
	register_taxonomy( "pa_$slug", 'product' );
	$terms = array();
	foreach ( range( 1, 4 ) as $number ) {
		$terms[] = wp_insert_term( "$name $number", "pa_$slug" )['term_id'];
	}
	$attribute = new WC_Product_Attribute();
	$attribute->set_id( $id );
	$attribute->set_name( "pa_$slug" );
	$attribute->set_options( $terms );
	$attribute->set_visible( true );
	$attributes[] = $attribute;
}
$category = wp_insert_term( 'Candles', 'product_cat', array( 'slug' => 'shop-test' ) )['term_id'];
foreach ( array( 'Taper', 'Holder', 'Match box' ) as $i => $name ) {
	$product = new WC_Product_Simple();
	$product->set_props( array( 'name' => $name, 'regular_price' => 20 + 10 * $i, 'category_ids' => array( $category ), 'stock_status' => 2 === $i ? 'outofstock' : 'instock' ) );
	$product->set_attributes( $attributes );
	$id = $product->save();
	wp_insert_comment( array( 'comment_post_ID' => $id, 'comment_author' => 'A customer', 'comment_content' => 'Burns evenly.', 'comment_type' => 'review', 'comment_approved' => 1, 'comment_meta' => array( 'rating' => 5 - $i ) ) );
	WC_Comments::clear_transients( $id );
}
echo wc_get_page_permalink( 'shop' );`;

const OPEN = '.wc-block-product-filters__open-overlay';
const DIALOG = '.wc-block-product-filters__overlay-dialog';

const tests = {
	async 'shows every filter after opening them'( { page, shop } ) {
		for ( const width of [ 390, 781 ] ) {
			await page.setViewportSize( { width, height: 844 } );
			await page.goto( shop );
			await page.click( OPEN );
			await page.waitForSelector(
				`.wc-block-product-filters.is-overlay-opened ${ DIALOG }`
			);
			const dialog = page.locator( DIALOG );
			assert.deepEqual( await dialog.locator( 'h3' ).allTextContents(), [
				'Category',
				'Price',
				...ATTRIBUTES,
				'Rating',
				'Availability',
			] );
			const parts = await dialog
				.locator( 'h2, h3, label, input:not([type="hidden"]), button' )
				.all();
			assert.ok( parts.length > 30, `${ parts.length } parts` );
			for ( const part of parts ) {
				if ( ! ( await part.isVisible() ) ) {
					continue;
				}
				await part.scrollIntoViewIfNeeded();
				const hidden = await part.evaluate( ( element ) => {
					const { left, right, top, bottom } =
						element.getBoundingClientRect();
					const front = document.elementFromPoint(
						( left + right ) / 2,
						( top + bottom ) / 2
					);
					const box = element.closest( 'label' ) ?? element;
					// The two handles of the price share one line.
					const isSeen =
						box.contains( front ) || front?.type === 'range';
					return left < 0 ||
						right > document.documentElement.clientWidth ||
						! isSeen
						? `${ element.localName } ${ element.textContent.trim() }`
						: null;
				} );
				assert.equal( hidden, null, `at ${ width }` );
			}
		}
	},

	async 'fits with text at 200%'( { page, shop } ) {
		await setTextSize( page, 200 );
		for ( const order of [ 'menu_order', 'price' ] ) {
			await page.goto(
				`${ shop }${ shop.includes( '?' ) ? '&' : '?' }orderby=${ order }`
			);
			for ( const width of [ 320, 390, 600, 782 ] ) {
				await page.setViewportSize( { width, height: 844 } );
				const sideways = await page.evaluate( () => {
					const { clientWidth, scrollWidth } =
						document.documentElement;
					return scrollWidth - clientWidth;
				} );
				assert.equal( sideways, 0, `${ order } at ${ width }` );
			}
		}
	},
};

const stop = await serve();
startOver();
process.once( 'exit', () => wp( 'eval', REMOVE ) );
try {
	const shop = wp( 'eval', CONTENT ).trim().split( '\n' ).pop();
	const browser = await chromium.launch( LAUNCH );
	for ( const [ name, test ] of Object.entries( tests ) ) {
		const page = await browser.newPage();
		page.setDefaultTimeout( 10000 );
		try {
			await test( { page, shop } );
			console.log( `ok, ${ name }` );
		} catch ( error ) {
			console.error( `FAILED, ${ name }\n${ error.stack }` );
			process.exitCode = 1;
		}
		await page.close();
	}
	await browser.close();
} finally {
	stop();
}
