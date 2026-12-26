/**
 * Validates theme.json, the files in styles/ and the Playground blueprints
 * against their published schemas.
 *
 * Usage: node tests/schemas.mjs
 */

/* eslint-disable no-console -- command-line script. */
import fs from 'node:fs';
import path from 'node:path';
import Ajv from 'ajv';

const THEME_JSON = 'https://schemas.wp.org/wp/7.2/theme.json';
const BLUEPRINT = 'https://playground.wordpress.net/blueprint-schema.json';

const root = path.join( import.meta.dirname, '..' );
const styles = fs
	.readdirSync( path.join( root, 'styles' ), { recursive: true } )
	.filter( ( file ) => file.endsWith( '.json' ) )
	.map( ( file ) => path.join( 'styles', file ) );
const blueprints = [ '', 'demo' ].flatMap( ( dir ) =>
	fs
		.readdirSync( path.join( root, dir ) )
		.filter( ( file ) => /^blueprint.*\.json$/.test( file ) )
		.map( ( file ) => path.join( dir, file ) )
);

let failed = 0;
for ( const [ url, files ] of [
	[ THEME_JSON, [ 'theme.json', ...styles ] ],
	[ BLUEPRINT, blueprints ],
] ) {
	const response = await fetch( url );
	if ( ! response.ok ) {
		throw new Error( `${ url } answered ${ response.status }` );
	}
	const ajv = new Ajv( { strict: false, validateFormats: false } );
	const validate = ajv.compile( await response.json() );

	for ( const file of files ) {
		const data = JSON.parse(
			fs.readFileSync( path.join( root, file ), 'utf8' )
		);
		if ( ! validate( data ) ) {
			failed++;
			console.error(
				`${ file }: ${ ajv.errorsText( validate.errors ) }`
			);
		}
	}
	console.log( `${ files.length } files checked against ${ url }` );
}
process.exitCode = failed ? 1 : 0;
