/**
 * Takes screenshot.png of the homepage of the demo, on a new WordPress Playground
 * site with this checkout as the theme. Needs `npm install` and `npx playwright install chromium`.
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

// Without the last step of the demo, which signs in, the page has no admin bar.
const demo = JSON.parse(
	fs.readFileSync( path.join( root, 'demo/blueprint-local.json' ), 'utf8' )
);
demo.steps = demo.steps.filter( ( { step } ) => step !== 'login' );
fs.writeFileSync( blueprint, JSON.stringify( demo ) );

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
		reducedMotion: 'reduce',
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
