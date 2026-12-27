import assert from 'node:assert/strict';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { execFileSync } from 'node:child_process';
import { describe, it } from 'node:test';
import { readmeEntry } from '../bin/release-notes.js';
import { changelogSection, notesToReadmeLines } from '../bin/set-version.js';

const changelog = `# Changelog

## [2.1.0](https://github.com/o/r/compare/2.0.0...2.1.0) (2027-01-10)

### Features

* **patterns:** add a table ([abc1234](https://github.com/o/r/commit/abc1234)), closes [#12](https://github.com/o/r/issues/12)

### Bug Fixes

* keep [alt text](https://example.com) in sync ([def5678](https://github.com/o/r/commit/def5678))

## 2.0.0

- older entry
`;

describe( 'changelogSection', () => {
	it( 'returns only the requested version', () => {
		const section = changelogSection( changelog, '2.1.0' );
		assert.match( section, /add a table/ );
		assert.doesNotMatch( section, /older entry/ );
	} );

	it( 'does not match a version that merely contains the number', () => {
		assert.equal( changelogSection( changelog, '1.0' ), '' );
	} );
} );

describe( 'notesToReadmeLines', () => {
	it( 'strips links, scopes, headings and issue references', () => {
		assert.deepEqual(
			notesToReadmeLines( changelogSection( changelog, '2.1.0' ) ),
			[ '* Add a table', '* Keep alt text in sync' ]
		);
	} );

	it( 'leaves out changes to the demo site and demo content', () => {
		assert.deepEqual(
			notesToReadmeLines(
				'* **site:** redesign the page\n* **demo:** add a page\n* **patterns:** add a table'
			),
			[ '* Add a table' ]
		);
	} );
} );

describe( 'readmeEntry', () => {
	it( 'returns the text of one version', () => {
		const readme =
			'== Changelog ==\n\n= 1.0.0 =\n* First.\n* Second.\n\n= 0.9.0 =\n* Old.\n\n== Copyright ==\n';
		assert.equal( readmeEntry( readme, '1.0.0' ), '* First.\n* Second.' );
	} );
} );

const runSetVersion = ( readme ) => {
	const root = path.join( import.meta.dirname, '..' );
	const copy = fs.mkdtempSync( path.join( os.tmpdir(), 'base-layr-' ) );
	const inCopy = ( file ) => path.join( copy, file );
	for ( const file of [
		'bin/set-version.js',
		'style.css',
		'package.json',
		'package-lock.json',
	] ) {
		fs.cpSync( path.join( root, file ), inCopy( file ) );
	}
	fs.writeFileSync( inCopy( 'readme.txt' ), readme );

	execFileSync( process.execPath, [
		inCopy( 'bin/set-version.js' ),
		'9.8.7',
	] );

	const written = {
		readme: fs.readFileSync( inCopy( 'readme.txt' ), 'utf8' ),
		style: fs.readFileSync( inCopy( 'style.css' ), 'utf8' ),
	};
	fs.rmSync( copy, { recursive: true } );
	return written;
};

describe( 'set-version.js', () => {
	const notice = ( version ) =>
		`== Upgrade Notice ==\n\n= ${ version } =\nWorth having.\n\n`;

	it( 'drops the upgrade notice of an earlier version', () => {
		const entry = '== Changelog ==\n\n= 9.8.7 =\n* Written by hand.\n\n';
		const { readme } = runSetVersion(
			`Stable tag: 9.8.6\n\n${ entry }${ notice( '9.8.6' ) }== Copyright ==\n`
		);

		assert.equal(
			readme,
			`Stable tag: 9.8.7\n\n${ entry }== Copyright ==\n`
		);
	} );

	it( 'keeps the upgrade notice of the new version', () => {
		const rest = `== Changelog ==\n\n= 9.8.7 =\n* Written by hand.\n\n${ notice(
			'9.8.7'
		) }== Copyright ==\n`;
		const { readme } = runSetVersion( `Stable tag: 9.8.6\n\n${ rest }` );

		assert.equal( readme, `Stable tag: 9.8.7\n\n${ rest }` );
	} );

	it( 'keeps an entry written by hand and needs no CHANGELOG.md for it', () => {
		const entry = '= 9.8.7 =\n* Written by hand.\n';
		const { readme, style } = runSetVersion(
			`Stable tag: 9.8.6\n\n== Changelog ==\n\n${ entry }`
		);

		assert.equal(
			readme,
			`Stable tag: 9.8.7\n\n== Changelog ==\n\n${ entry }`
		);
		assert.match( style, /^Version: 9\.8\.7$/m );
	} );
} );
