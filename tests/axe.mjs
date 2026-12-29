/**
 * Runs axe-core on patterns and pages, in light and in dark, at 1280, 390 and 320
 * pixels, and looks for sideways scrolling.
 *
 * A pattern is put alone on a page of its own, between the header and the footer.
 * A header, a footer or the small-screen menu takes the place of the part it is
 * made for. An address is opened as it is. The name "opened" takes what opens over a
 * page: the menu, the search, the filters of the shop and the cart. Without a name,
 * every pattern that the inserter offers is checked, and what opens. What the script
 * adds to the site, it removes again.
 *
 * Run bin/install-wordpress.sh first. It needs no other setup, and nothing for an
 * address of another site.
 *
 * Usage: node tests/axe.mjs [pattern, address or opened...]
 * Such as: node tests/axe.mjs hero opened /sample-page/
 */

/* eslint-disable no-console -- command-line script. */
import { createRequire } from 'node:module';
import { chromium } from 'playwright';
import { LAUNCH, SITE, SLUG, serve, wp } from './site.mjs';

const AXE = createRequire( import.meta.url ).resolve( 'axe-core' );
// The rules that accessibility.txt names.
const TAGS = [
	'wcag2a',
	'wcag2aa',
	'wcag21a',
	'wcag21aa',
	'wcag22aa',
	'best-practice',
];
// The patterns that open a page without being a full page. Like the full pages,
// which are for core/post-content, they have to bring a level 1 heading.
const OPENERS = [ 'hero', 'hero-split', 'shop-product-hero' ];
const WIDTHS = [ 1280, 390, 320 ];
const SCHEMES = [ 'light', 'dark' ];
const PAGES_AT_ONCE = 4;

// Reports that do not come from the theme. A selector limits one to the elements
// whose markup matches, and closed to patterns that do not open a page.
const EXPECTED = [
	{
		rule: 'page-has-heading-one',
		closed: true,
		why: 'a pattern that does not open a page brings no level 1 heading',
	},
	{
		rule: 'aria-prohibited-attr',
		selector: /rating/,
		why: 'the stars of a rating are markup of WooCommerce',
	},
	{
		rule: 'region',
		selector: /a11y-speak/,
		why: 'a hidden line that WordPress adds for screen readers',
	},
];

// Removes what an earlier run left behind. The mark is in the slug or the title,
// which are saved with the post itself, so half a post is found too.
const CLEAN = `
global $wpdb;
foreach ( $wpdb->get_col( "SELECT ID FROM $wpdb->posts WHERE post_name LIKE 'axe-test-%' OR post_title LIKE 'axe-test-%'" ) as $id ) {
	wp_delete_post( $id, true );
}
if ( taxonomy_exists( 'product_cat' ) ) {
	$category = get_term_by( 'slug', 'axe-test', 'product_cat' );
	if ( $category ) {
		wp_delete_term( $category->term_id, 'product_cat' );
	}
}
$wpdb->delete( $wpdb->terms, array( 'slug' => 'axe-test' ) );
$links = get_option( 'base_layr_axe_permalinks' );
if ( false !== $links ) {
	update_option( 'permalink_structure', $links );
	delete_option( 'rewrite_rules' );
	delete_option( 'base_layr_axe_permalinks' );
}
$soon = get_option( 'base_layr_axe_coming_soon' );
if ( false !== $soon ) {
	update_option( 'woocommerce_coming_soon', $soon );
	delete_option( 'base_layr_axe_coming_soon' );
}`;

// A menu, and products for the shop patterns: without them their sections show nothing.
const SETUP = `${ CLEAN }
$link = '<!-- wp:navigation-link {"label":"%s","url":"#","kind":"custom"} /-->';
wp_insert_post( wp_slash( array( 'post_type' => 'wp_navigation', 'post_status' => 'publish', 'post_name' => 'axe-test-menu', 'post_title' => 'Menu', 'post_content' => sprintf( $link, 'Work' ) . sprintf( $link, 'Contact' ) ) ) );
// With plain permalinks, an address such as /sample-page/ opens the front page.
update_option( 'base_layr_axe_permalinks', get_option( 'permalink_structure' ) );
update_option( 'permalink_structure', '/%postname%/' );
delete_option( 'rewrite_rules' );
update_option( 'base_layr_axe_coming_soon', get_option( 'woocommerce_coming_soon', 'no' ) );
update_option( 'woocommerce_coming_soon', 'no' );
$category = wp_insert_term( 'Candles', 'product_cat', array( 'slug' => 'axe-test' ) );
foreach ( array( 'Taper', 'Holder', 'Match box', 'Wick trimmer' ) as $i => $name ) {
	$product = new WC_Product_Simple();
	$product->set_props( array( 'name' => $name, 'slug' => "axe-test-$i", 'regular_price' => 32, 'sale_price' => 0 === $i ? 24 : '', 'featured' => 0 === $i, 'category_ids' => is_wp_error( $category ) ? array() : array( $category['term_id'] ) ) );
	$id = $product->save();
	if ( 0 === $i ) {
		wp_insert_comment( array( 'comment_post_ID' => $id, 'comment_author' => 'A customer', 'comment_content' => 'Burns evenly.', 'comment_type' => 'review', 'comment_approved' => 1, 'comment_meta' => array( 'rating' => 5 ) ) );
		WC_Comments::clear_transients( $id );
	}
}`;

const LIST = `
$list = array();
foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
	if ( str_starts_with( $pattern['name'], '${ SLUG }/' ) ) {
		$list[] = array( 'name' => substr( $pattern['name'], ${ SLUG.length + 1 } ), 'inserter' => $pattern['inserter'] ?? true, 'types' => $pattern['blockTypes'] ?? array() );
	}
}
echo wp_json_encode( $list );`;

// The last line, because PHP or WP-CLI may print notices before it.
const lastLine = ( output ) => output.trim().split( '\n' ).pop();

const page = ( name ) => `
$content = WP_Block_Patterns_Registry::get_instance()->get_registered( '${ SLUG }/${ name }' )['content'];
$id = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'axe-test-${ name }', 'post_title' => '${ name }', 'post_content' => $content, 'meta_input' => array( '_wp_page_template' => 'page-no-title' ) ) ) );
echo wp_json_encode( array( $id, get_permalink( $id ) ) );`;

const part = ( name, area ) => `
$content = WP_Block_Patterns_Registry::get_instance()->get_registered( '${ SLUG }/${ name }' )['content'];
$id = wp_insert_post( wp_slash( array( 'post_type' => 'wp_template_part', 'post_status' => 'publish', 'post_name' => '${ area }', 'post_title' => 'axe-test-${ area }', 'post_content' => $content ) ) );
wp_set_object_terms( $id, '${ SLUG }', 'wp_theme' );
wp_set_object_terms( $id, '${ area }', 'wp_template_part_area' );
echo wp_json_encode( array( $id, home_url( '/' ) ) );`;

const isAddress = ( name ) => name.startsWith( '/' ) || name.includes( '://' );

const press = async ( tab, selector ) => {
	const button = tab.locator( selector );
	if ( await button.isVisible() ) {
		await button.click();
	}
};

const openMenu = async ( tab ) => {
	await press(
		tab,
		'header .wp-block-navigation__responsive-container-open'
	);
};

const openFilters = async ( tab ) => {
	await press( tab, '.wc-block-product-filters__open-overlay' );
};

// What opens over a page, or changes it, after a click.
const OPENED = [
	{
		name: 'The menu, open',
		path: '/',
		widths: [ 390, 320 ],
		open: async ( tab ) => {
			await openMenu( tab );
			await tab.waitForSelector( '[aria-modal="true"]' );
		},
	},
	{
		name: 'The search, open with results',
		path: '/',
		open: async ( tab ) => {
			await tab.click( 'header [data-base-layr-search]' );
			await tab.keyboard.type( 'Taper' );
			await tab.waitForSelector( '[open] [role="group"]' );
		},
	},
	{
		name: 'The filters of the shop, open',
		path: '/shop/',
		widths: [ 390 ],
		open: async ( tab ) => {
			await openFilters( tab );
			await tab.waitForSelector( '.is-overlay-opened' );
		},
	},
	{
		name: 'The shop with one filter',
		path: '/shop/',
		open: async ( tab ) => {
			await openFilters( tab );
			await tab
				.locator( '.wc-block-product-filter-checkbox-list__input' )
				.first()
				.check();
			await tab.waitForSelector(
				'.wc-block-product-filter-removable-chips__item'
			);
		},
	},
	{
		name: 'The cart, open with a product',
		path: '/shop/',
		open: async ( tab ) => {
			await tab.locator( '.add_to_cart_button' ).first().click();
			await tab.getByText( '1 in cart' ).first().waitFor();
			await tab.click( 'header .wc-block-mini-cart__button' );
			await tab.waitForSelector(
				'.wc-block-mini-cart__drawer[aria-modal="true"] .wc-block-cart-items__row'
			);
		},
	},
];

/**
 * Checks one address at every width and in both modes.
 *
 * @param {Object}                         browser Browser.
 * @param {string}                         url     Address.
 * @param {(tab: Object) => Promise<void>} open    Opens something on the page first. Gets the page.
 * @param {number[]}                       widths  Widths of the window.
 * @return {Promise<Object>} The status of the page, what is wrong, each with the
 *                           places it was found, how many elements each rule could
 *                           not decide, and why the check stopped early, if it did.
 */
async function audit( browser, url, open, widths = WIDTHS ) {
	const found = new Map();
	const undecided = new Map();
	let status;
	let failed;
	const add = ( key, place, nodes = [] ) => {
		const report = found.get( key ) ?? {
			places: new Set(),
			nodes: new Map(),
		};
		report.places.add( place );
		nodes.forEach( ( [ target, html ] ) =>
			report.nodes.set( target, html )
		);
		found.set( key, report );
	};

	// What the style Dark sets, and its opposite.
	const schemeStyles = ( scheme ) =>
		`--wp--custom--color-scheme:${ scheme };--wp--custom--color-scheme-inverse:${
			scheme === 'dark' ? 'light' : 'dark'
		};color-scheme:${ scheme }`;

	const visit = async ( width, schemes ) => {
		const tab = await browser.newPage( {
			viewport: { width, height: width > 600 ? 900 : 844 },
			reducedMotion: 'reduce',
		} );
		if ( open ) {
			// The cart reads the background of the page while it loads, so the scheme has to be there.
			await tab.route( url, async ( route ) => {
				const response = await route.fetch();
				await route.fulfill( {
					response,
					body: ( await response.text() ).replace(
						'<html',
						`<html style="${ schemeStyles( schemes[ 0 ] ) }"`
					),
				} );
			} );
		}
		const response = await tab.goto( url, { waitUntil: 'load' } );
		status = response.status();
		if ( status >= 400 && status !== 404 ) {
			throw new Error( `${ url } answered ${ status }.` );
		}
		await tab.evaluate( () => window.document.fonts.ready );
		await tab.waitForLoadState( 'networkidle' );
		await open?.( tab );
		await tab.addScriptTag( { path: AXE } );

		for ( const scheme of schemes ) {
			await tab.evaluate( ( styles ) => {
				window.document.documentElement.style.cssText = styles;
			}, schemeStyles( scheme ) );
			const place = `${ width } ${ scheme }`;
			const { violations, incomplete, sideways } = await tab.evaluate(
				async ( tags ) => {
					const { axe, document } = window;
					const results = await axe.run( document, {
						runOnly: { type: 'tag', values: tags },
						resultTypes: [ 'violations', 'incomplete' ],
					} );
					const { clientWidth, scrollWidth } =
						document.documentElement;
					return {
						violations: results.violations.map(
							( { id, help, nodes } ) => ( {
								id,
								help,
								nodes: nodes.map( ( { target, html } ) => [
									target.join( ' ' ),
									html,
								] ),
							} )
						),
						incomplete: results.incomplete.map(
							( { id, nodes } ) => ( {
								id,
								targets: nodes.map( ( { target } ) =>
									target.join( ' ' )
								),
							} )
						),
						sideways: scrollWidth - clientWidth,
					};
				},
				TAGS
			);
			for ( const { id, help, nodes } of violations ) {
				add( `${ id }: ${ help }`, place, nodes );
			}
			for ( const { id, targets } of incomplete ) {
				undecided.set(
					id,
					new Set( [ ...( undecided.get( id ) ?? [] ), ...targets ] )
				);
			}
			if ( sideways > 0 ) {
				add( 'sideways scrolling', place );
			}
		}
		await tab.close();
	};
	try {
		for ( const width of widths ) {
			const rounds = open
				? SCHEMES.map( ( scheme ) => [ scheme ] )
				: [ SCHEMES ];
			for ( const schemes of rounds ) {
				await visit( width, schemes );
			}
		}
	} catch ( error ) {
		failed = error.message.split( '\n' )[ 0 ];
	}
	return { status, failed, found, undecided, widths };
}

/**
 * Says what was found, and returns how many reports are not expected.
 *
 * @param {string}   name             Pattern or address.
 * @param {Object}   result           Result of audit().
 * @param {number}   result.status    Status of the page.
 * @param {string}   result.failed    Why the check stopped early.
 * @param {Map}      result.found     What is wrong.
 * @param {Map}      result.undecided What could not be decided.
 * @param {number[]} result.widths    Widths of the window.
 * @param {boolean}  closed           Whether it is a pattern that does not open a page.
 * @return {number} Reports that are not expected.
 */
function print( name, { status, failed, found, undecided, widths }, closed ) {
	let count = 0;
	const lines = [];
	if ( failed ) {
		count++;
		lines.push( `  not checked to the end: ${ failed }` );
	}
	for ( const [ key, { places, nodes } ] of found ) {
		const expected = EXPECTED.find(
			( item ) =>
				key.startsWith( `${ item.rule }:` ) &&
				( ! item.closed || closed ) &&
				( ! item.selector ||
					[ ...nodes.values() ].every( ( html ) =>
						item.selector.test( html )
					) )
		);
		if ( expected ) {
			lines.push(
				`  expected, ${ key.split( ':' )[ 0 ] }: ${ expected.why }`
			);
			continue;
		}
		count++;
		const where =
			places.size === widths.length * SCHEMES.length
				? 'everywhere'
				: [ ...places ].join( ', ' );
		lines.push( `  ${ key } (${ where })` );
		lines.push(
			...[ ...nodes.keys() ]
				.slice( 0, 5 )
				.map( ( target ) => `    ${ target }` )
		);
	}
	for ( const [ rule, targets ] of undecided ) {
		const unit = targets.size === 1 ? 'element' : 'elements';
		lines.push( `  not decided, ${ rule }: ${ targets.size } ${ unit }` );
	}
	const title = ! status || status === 200 ? name : `${ name } (${ status })`;
	console.log( [ `${ title }: ${ count || 'ok' }`, ...lines ].join( '\n' ) );
	return count;
}

const args = process.argv.slice( 2 );
const addresses = args.filter( isAddress );
const withOpened = ! args.length || args.includes( 'opened' );
let names = args.filter( ( name ) => ! isAddress( name ) && name !== 'opened' );
const local =
	withOpened ||
	names.length ||
	addresses.some(
		( url ) => url.startsWith( '/' ) || url.startsWith( SITE )
	);

const started = Date.now();
let stop;
let browser;
let added = false;
const remove = () => {
	if ( added ) {
		added = false;
		wp( 'eval', CLEAN );
	}
};
// Also runs when Ctrl+C ends the script, which skips the finally block below.
process.once( 'exit', remove );
let reports = 0;
try {
	if ( local ) {
		stop = await serve();
		wp( 'plugin', 'activate', 'woocommerce', '--quiet' );
	}

	let patterns = [];
	if ( names.length || ! args.length ) {
		// WordPress registers the cached patterns before the code of an eval runs,
		// so the list has to come from a run of its own.
		wp( 'eval', 'wp_get_theme()->delete_pattern_cache();' );
		const all = JSON.parse( lastLine( wp( 'eval', LIST ) ) );
		names = names.map( ( name ) => name.replace( `${ SLUG }/`, '' ) );
		const unknown = names.filter(
			( name ) => ! all.some( ( pattern ) => pattern.name === name )
		);
		if ( unknown.length ) {
			throw new Error(
				`No pattern called ${ unknown.join(
					', '
				) }. A new one is on the test site after npm run release:archive.`
			);
		}
		patterns = all.filter( ( { name, inserter } ) =>
			names.length ? names.includes( name ) : inserter
		);
	}
	if ( local ) {
		added = true;
		wp( 'eval', SETUP );
	}
	browser = await chromium.launch( LAUNCH );
	const opens = ( { name, types } ) =>
		OPENERS.includes( name ) || types.includes( 'core/post-content' );

	const partOf = ( { types } ) =>
		types
			.find( ( type ) => type.startsWith( 'core/template-part/' ) )
			?.split( '/' )
			.pop();

	// Pages of their own can be checked side by side.
	const queue = addresses.map( ( url ) => ( {
		name: url,
		url: url.startsWith( '/' ) ? `${ SITE }${ url }` : url,
	} ) );
	for ( const pattern of patterns.filter( ( each ) => ! partOf( each ) ) ) {
		// WP-CLI blocks the script, so this is when Ctrl+C can get through.
		await new Promise( setImmediate );
		const [ , url ] = JSON.parse(
			lastLine( wp( 'eval', page( pattern.name ) ) )
		);
		queue.push( {
			name: pattern.name,
			url,
			closed: ! opens( pattern ),
		} );
	}
	if ( withOpened ) {
		queue.push(
			...OPENED.map( ( { path, ...item } ) => ( {
				url: `${ SITE }${ path }`,
				closed: true,
				...item,
			} ) )
		);
	}
	const results = new Array( queue.length );
	let next = 0;
	await Promise.all(
		Array.from( { length: PAGES_AT_ONCE }, async () => {
			while ( next < queue.length ) {
				const index = next++;
				const { url, open, widths } = queue[ index ];
				results[ index ] = await audit( browser, url, open, widths );
			}
		} )
	);
	queue.forEach( ( { name, closed }, index ) => {
		reports += print( name, results[ index ], closed );
	} );

	// A part shows on every page, so these go one at a time.
	for ( const pattern of patterns.filter( partOf ) ) {
		const area = partOf( pattern );
		const [ id, url ] = JSON.parse(
			lastLine( wp( 'eval', part( pattern.name, area ) ) )
		);
		const result = await audit(
			browser,
			url,
			area === 'navigation-overlay' ? openMenu : undefined
		);
		wp( 'post', 'delete', String( id ), '--force' );
		reports += print( pattern.name, result, true );
	}

	console.log(
		`${ queue.length + patterns.filter( partOf ).length } checked in ${ Math.round(
			( Date.now() - started ) / 1000
		) } seconds, ${ reports } reports`
	);
	process.exitCode = reports ? 1 : 0;
} finally {
	await browser?.close();
	remove();
	stop?.();
}
