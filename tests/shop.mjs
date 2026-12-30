/**
 * Checks the shop in a browser. With the filters open on a phone, every filter can be
 * seen and pressed. With text at 150% and 200% no page of the shop scrolls sideways,
 * from the list of products to the account, and the cart keeps to its drawer. For
 * people who ask for less motion nothing of WooCommerce moves, and what waits for
 * the end of an animation still happens.
 *
 * Run bin/install-wordpress.sh first.
 *
 * Usage: node tests/shop.mjs
 */

/* eslint-disable no-console -- command-line script. */
import assert from 'node:assert/strict';
import { chromium } from 'playwright';
import {
	launchWithScrollbar,
	serve,
	setTextSize,
	signIn,
	startOver,
	wp,
} from './site.mjs';

// Attributes and ways to ship are kept in tables of their own, and gone again with REMOVE.
const ATTRIBUTES = [ 'Color', 'Material', 'Size' ];

const REMOVE = `
foreach ( wc_get_attribute_taxonomies() as $attribute ) {
	if ( str_starts_with( $attribute->attribute_name, 'shop-test-' ) ) {
		register_taxonomy( 'pa_' . $attribute->attribute_name, 'product' );
		wc_delete_attribute( $attribute->attribute_id );
	}
}
$everywhere = new WC_Shipping_Zone( 0 );
foreach ( $everywhere->get_shipping_methods() as $id => $method ) {
	if ( 'Shop test' === $method->get_title() ) {
		$everywhere->delete_shipping_method( $id );
	}
}`;

// Products that give every filter something to choose, and an order. Prints the addresses.
const CONTENT = `${ REMOVE }
update_option( 'woocommerce_coming_soon', 'no' );
// WooCommerce would count the attributes later, in a job of its own.
add_filter( 'pre_option_woocommerce_attribute_lookup_direct_updates', static fn() => 'yes' );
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
$products = array();
foreach ( array( 'Taper', 'Brass candle holder with a long name', 'Match box' ) as $i => $name ) {
	$product = new WC_Product_Simple();
	$product->set_props( array( 'name' => $name, 'regular_price' => array( 20, 14999.99, 2480 )[ $i ], 'sale_price' => 1 === $i ? 12345.67 : '', 'category_ids' => array( $category ), 'stock_status' => 2 === $i ? 'outofstock' : 'instock' ) );
	$product->set_attributes( $attributes );
	$id = $product->save();
	$products[] = $id;
	wp_insert_comment( array( 'comment_post_ID' => $id, 'comment_author' => 'A customer', 'comment_content' => 'Burns evenly.', 'comment_type' => 'review', 'comment_approved' => 1, 'comment_meta' => array( 'rating' => 5 - $i ) ) );
	WC_Comments::clear_transients( $id );
}
update_option( 'woocommerce_cod_settings', array( 'enabled' => 'yes', 'title' => 'Cash on delivery', 'description' => 'Pay when it arrives.' ) );
$method = $everywhere->add_shipping_method( 'flat_rate' );
update_option( "woocommerce_flat_rate_{$method}_settings", array( 'title' => 'Shop test', 'cost' => '12.50', 'tax_status' => 'none' ) );
$address = array( 'first_name' => 'Dana', 'last_name' => 'Okafor', 'address_1' => '214 Mill Street, second floor', 'city' => 'Marlow Falls', 'postcode' => '90210', 'state' => 'CA', 'country' => 'US', 'email' => 'dana.okafor@example.com', 'phone' => '(555) 010-0142' );
$order = wc_create_order( array( 'customer_id' => 1 ) );
$order->add_product( wc_get_product( $products[1] ), 2 );
$order->set_address( $address, 'billing' );
$order->set_address( $address, 'shipping' );
$order->calculate_totals();
$order->update_status( 'completed' );
$pages = array( 'shop' => wc_get_page_permalink( 'shop' ), 'cart' => wc_get_cart_url(), 'checkout' => wc_get_checkout_url(), 'received' => $order->get_checkout_order_received_url(), 'order' => $order->get_view_order_url(), 'account' => wc_get_page_permalink( 'myaccount' ) );
foreach ( array( 'orders', 'downloads', 'edit-address', 'edit-account' ) as $name ) {
	$pages[ $name ] = wc_get_account_endpoint_url( $name );
}
echo wp_json_encode( array( 'pages' => $pages, 'products' => array_slice( $products, 0, 2 ) ) );`;

const OPEN = '.wc-block-product-filters__open-overlay';
const DIALOG = '.wc-block-product-filters__overlay-dialog';
const CART = '.wp-site-blocks > header .wc-block-mini-cart__button';
const ADD = '.wc-block-product-template .add_to_cart_button';
const DRAWER = '.wc-block-mini-cart__drawer[aria-modal="true"]';

// Runs in the page. Says how far it scrolls sideways, what leaves the open cart, what is too close to the card with the totals, and whether a product of the cart has too little room.
const over = () => {
	const { clientWidth, scrollWidth } = document.documentElement;
	if ( window.innerWidth - clientWidth !== 16 ) {
		return [ 'no scrollbar' ];
	}
	const card = document
		.querySelector( '.wc-block-cart__sidebar' )
		?.getBoundingClientRect();
	// Typefaces are a little wider on some systems, so a price has to keep away from the card.
	const room = window.parseFloat(
		window.getComputedStyle( document.documentElement ).fontSize
	);
	const under = [
		...document.querySelectorAll( '.wc-block-cart__main tbody td *' ),
	].filter( ( element ) => {
		const { left, right, top, bottom } = element.getBoundingClientRect();
		return (
			card &&
			element.checkVisibility() &&
			left < card.right + room &&
			right > card.left - room &&
			top < card.bottom &&
			bottom > card.top
		);
	} );
	const found = [
		...document.querySelectorAll( '.wc-block-mini-cart__drawer *' ),
	].filter( ( element ) => {
		const { left, right, width } = element.getBoundingClientRect();
		return (
			element.checkVisibility() &&
			width > 1 &&
			( left < 0 || right > clientWidth + 1 ) &&
			! element.closest( '[inert], .screen-reader-text' )
		);
	} );
	const squeezed = [
		...document.querySelectorAll(
			'.wc-block-cart .wc-block-cart-item__product'
		),
	].some(
		( element ) =>
			element.checkVisibility() &&
			element.getBoundingClientRect().width < 4 * room
	);
	return [
		...( scrollWidth > clientWidth
			? [ `${ scrollWidth - clientWidth }px sideways` ]
			: [] ),
		...new Set( found.map( ( { className } ) => String( className ) ) ),
		...( under.length ? [ 'prices too close to the totals' ] : [] ),
		...( squeezed ? [ 'no room for the name of a product' ] : [] ),
	];
};

// Runs in the page. Names what moves for longer than the eye can see.
const moving = () => {
	const longest = ( value ) =>
		Math.max( ...value.split( ',' ).map( window.parseFloat ) );
	const found = new Set();
	for ( const element of document.querySelectorAll( 'body *' ) ) {
		for ( const pseudo of [ null, '::before', '::after' ] ) {
			const style = window.getComputedStyle( element, pseudo );
			const runs =
				style.animationName !== 'none' &&
				( longest( style.animationDuration ) > 0.001 ||
					style.animationIterationCount === 'infinite' );
			const slides =
				longest( style.transitionDuration ) > 0.001 ||
				longest( style.transitionDelay ) > 0.001;
			if ( runs || slides ) {
				found.add(
					`${ element.localName }.${ element.className }${ pseudo ?? '' }`
				);
			}
		}
	}
	return [ ...found ];
};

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
				assert.deepEqual(
					await page.evaluate( over ),
					[],
					`${ order } at ${ width }`
				);
			}
		}
	},

	async 'fits from the cart to the account with larger text'( {
		browser,
		pages,
		products,
	} ) {
		const visitor = await browser.newPage();
		const customer = await signIn( browser );
		const found = {};
		const look = async ( page, name, size ) => {
			await page.waitForLoadState( 'networkidle' );
			const reports = await page.evaluate( over );
			if ( reports.length ) {
				found[ `${ name }, ${ size }` ] = reports;
			}
		};
		const add = ( id ) =>
			`${ pages.shop }${ pages.shop.includes( '?' ) ? '&' : '?' }add-to-cart=${ id }`;
		const sizes = [
			// The scrollbar takes 16 pixels, so these are the edges of the limits.
			[ 100, 376 ],
			[ 100, 387 ],
			[ 100, 388 ],
			[ 100, 405 ],
			[ 150, 390 ],
			[ 150, 320 ],
			[ 200, 390 ],
			[ 200, 446 ],
			[ 200, 320 ],
			[ 150, 1040 ],
			[ 200, 1024 ],
			[ 200, 1040 ],
			[ 200, 1280 ],
		];
		for ( const isFilled of [ false, true ] ) {
			for ( const id of isFilled ? products : [] ) {
				await visitor.goto( add( id ) );
			}
			for ( const [ text, width ] of sizes ) {
				const size = `${ text }% at ${ width }`;
				await setTextSize( visitor, text );
				await visitor.setViewportSize( { width, height: 844 } );
				await visitor.goto( pages.shop );
				await visitor.click( CART );
				await visitor.waitForSelector(
					isFilled
						? `${ DRAWER } .wc-block-cart-items__row`
						: `${ DRAWER } .wc-block-mini-cart__empty-cart-wrapper`
				);
				await look( visitor, 'the open cart', size );
				await visitor.goto( pages.cart );
				await visitor.waitForSelector(
					isFilled
						? '.wc-block-cart .wc-block-components-product-name'
						: '.wp-block-woocommerce-empty-cart-block'
				);
				await look( visitor, 'the cart', size );
				if ( isFilled ) {
					await visitor.goto( pages.checkout );
					await visitor.waitForSelector(
						'.wc-block-components-order-summary-item__total-price .price'
					);
					await look( visitor, 'the checkout', size );
				}
			}
		}
		// Next to the card with the totals, text of the usual size leaves each price beside its name.
		await setTextSize( visitor, 100 );
		await visitor.setViewportSize( { width: 1000, height: 844 } );
		await visitor.goto( pages.checkout );
		const items = visitor.locator(
			'.wc-block-checkout__sidebar .wc-block-components-order-summary-item'
		);
		await items.first().waitFor();
		const isBelow = await items.evaluateAll( ( elements ) =>
			elements.some(
				( element ) =>
					element
						.querySelector(
							'.wc-block-components-order-summary-item__total-price'
						)
						.getBoundingClientRect().top >=
					element
						.querySelector(
							'.wc-block-components-order-summary-item__description'
						)
						.getBoundingClientRect().bottom
			)
		);
		if ( isBelow ) {
			found[ 'the checkout, 100% at 1000' ] = [
				'prices below the names',
			];
		}
		for ( const [ text, width ] of sizes ) {
			await setTextSize( customer, text );
			await customer.setViewportSize( { width, height: 844 } );
			for ( const name of [
				'received',
				'order',
				'account',
				'orders',
				'downloads',
				'edit-address',
				'edit-account',
			] ) {
				await customer.goto( pages[ name ] );
				await look( customer, name, `${ text }% at ${ width }` );
			}
		}
		await visitor.close();
		await customer.close();
		assert.deepEqual( found, {} );
	},

	async 'keeps still for people who ask for less motion'( {
		browser,
		shop,
	} ) {
		const page = await browser.newPage( {
			reducedMotion: 'reduce',
			viewport: { width: 390, height: 844 },
		} );
		await page.goto( shop );
		assert.deepEqual( await page.evaluate( moving ), [] );
		const label = page.locator( `${ ADD } span` ).first();
		// The classes stay for a tenth of a second, so they are put there by hand too.
		for ( const name of [ 'wc-block-slide-in', 'wc-block-slide-out' ] ) {
			await label.evaluate( ( span, added ) => {
				span.classList.add( added );
			}, name );
			assert.deepEqual( await page.evaluate( moving ), [], name );
			await label.evaluate( ( span, added ) => {
				span.classList.remove( added );
			}, name );
		}
		await page.locator( ADD ).first().click();
		await label.getByText( '1 in cart' ).waitFor();
		await page.click( CART );
		await page.waitForSelector( DRAWER );
		assert.deepEqual( await page.evaluate( moving ), [] );
		await page.waitForSelector(
			'.wc-block-mini-cart__drawer:focus-within'
		);
		await page.keyboard.press( 'Escape' );
		await page
			.locator( '.wc-block-mini-cart__drawer[aria-hidden="true"]' )
			.waitFor();
		await page.close();
	},
};

const stop = await serve();
startOver();
process.once( 'exit', () => wp( 'eval', REMOVE ) );
try {
	const { pages, products } = JSON.parse(
		wp( 'eval', CONTENT ).trim().split( '\n' ).pop()
	);
	const { shop } = pages;
	const browser = await launchWithScrollbar( chromium );
	for ( const [ name, test ] of Object.entries( tests ) ) {
		const page = await browser.newPage();
		page.setDefaultTimeout( 10000 );
		try {
			await test( { browser, page, pages, products, shop } );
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
