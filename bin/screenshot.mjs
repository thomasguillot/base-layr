/**
 * Takes screenshot.png on a new WordPress Playground site with this checkout as
 * the theme. Needs `npm install` and `npx playwright install chromium`.
 *
 * BASE_LAYR_SCREENSHOT_PORT is the port of the site, 9472 unless set.
 *
 * Usage: node bin/screenshot.mjs
 */

import { spawn } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { chromium } from 'playwright';

const root = path.join( import.meta.dirname, '..' );
const temporary = fs.mkdtempSync( path.join( os.tmpdir(), 'base-layr-shot-' ) );
const blueprint = path.join( temporary, 'blueprint.json' );
const theme = root;
const port = Number( process.env.BASE_LAYR_SCREENSHOT_PORT ?? 9472 );

const steps = [
	{
		step: 'installPlugin',
		pluginData: { resource: 'wordpress.org/plugins', slug: 'woocommerce' },
		options: { activate: true },
	},
	{
		step: 'runPHP',
		code: `<?php require '/wordpress/wp-load.php';
			update_option( 'blogname', 'Base Layr' );
			update_option( 'woocommerce_coming_soon', 'no' );
			$hero = WP_Block_Patterns_Registry::get_instance()->get_registered( 'base-layr/hero' );
			$page = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Home', 'post_content' => wp_slash( $hero['content'] ) ) );
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page );
			$links = '';
			foreach ( array( 'Features', 'Pricing', 'Changelog', 'Shop' ) as $label ) {
				$links .= '<!-- wp:navigation-link {"label":"' . $label . '","url":"#","kind":"custom"} /-->';
			}
			wp_insert_post( array( 'post_type' => 'wp_navigation', 'post_status' => 'publish', 'post_title' => 'Primary', 'post_content' => $links ) );`,
	},
];

fs.writeFileSync(
	blueprint,
	JSON.stringify( {
		preferredVersions: { php: '8.3', wp: '7.2' },
		steps: [
			{ step: 'activateTheme', themeFolderName: 'base-layr' },
			...steps,
		],
	} )
);

const server = spawn(
	'npx',
	[
		'-y',
		'@wp-playground/cli@latest',
		'server',
		`--port=${ port }`,
		`--blueprint=${ blueprint }`,
		`--mount=${ theme }:/wordpress/wp-content/themes/base-layr`,
	],
	{ detached: true, stdio: [ 'ignore', 'pipe', 'inherit' ] }
);

try {
	await new Promise( ( resolve, reject ) => {
		server.stdout.on( 'data', ( chunk ) => {
			process.stdout.write( chunk );
			if ( chunk.includes( 'Ready!' ) ) {
				resolve();
			}
		} );
		server.once( 'exit', () =>
			reject( new Error( 'Playground did not start.' ) )
		);
	} );

	const browser = await chromium.launch();
	const page = await browser.newPage( {
		viewport: { width: 1200, height: 900 },
	} );
	await page.goto( `http://127.0.0.1:${ port }/`, {
		waitUntil: 'networkidle',
	} );
	await page.evaluate( async () => {
		const { document } = window;
		await document.fonts.ready;
		await Promise.all(
			[ ...document.images ].map( ( image ) => {
				image.loading = 'eager';
				return image.decode().catch( () => {} );
			} )
		);
	} );
	await page.screenshot( { path: path.join( root, 'screenshot.png' ) } );
	await browser.close();
} finally {
	if ( server.exitCode === null ) {
		process.kill( -server.pid );
	}
	fs.rmSync( temporary, { recursive: true, force: true } );
}
