#!/usr/bin/env node
/**
 * Renders the placeholder pictures in assets/pictures/ from the scenes in scenes.mjs.
 *
 * Each file holds two scenes, one by day and one by evening. The day shows on
 * white and the evening on the background of the style Dark: see "Pictures in
 * patterns" in docs/developers/structure.md.
 *
 * Needs the Chromium of Playwright, a graphics card and avifenc of libavif.
 *
 * Usage: node bin/pictures/render.mjs [--quick] [name ...]
 * --quick renders small and rough files into the folder for temporary files.
 */

/* eslint-disable no-console, no-bitwise -- command-line script that packs pixels. */
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import zlib from 'node:zlib';
import { execFileSync } from 'node:child_process';
import { chromium } from 'playwright';
import { scenes } from './scenes.mjs';

const here = import.meta.dirname;
const root = path.join( here, '../..' );
const quick = process.argv.includes( '--quick' );

// Exposure by day and by evening, grain, and the largest file in bytes.
const settings = {
	stationery: { day: 1.2, evening: 1.35, grain: 0.003, limit: 56000 },
	book: { day: 1.1, evening: 0.85, grain: 0, limit: 50000 },
	poster: { day: 1.6, evening: 1.5, grain: 0.003, limit: 56000 },
	screen: { day: 1.15, evening: 1.05, grain: 0.003, limit: 56000 },
	magazine: { day: 1.15, evening: 1.2, grain: 0.003, limit: 56000 },
	boxes: { day: 1, evening: 0.8, grain: 0, limit: 50000 },
};

// oklch(0.145 0 0), the background of the style Dark.
const DARK = 10 / 255;

const asked = process.argv.slice( 2 ).filter( ( name ) => name !== '--quick' );
const names = asked.length ? asked : Object.keys( settings );
for ( const name of names ) {
	if ( ! Object.hasOwn( settings, name ) ) {
		console.error( `No scene called ${ name }.` );
		process.exit( 1 );
	}
}

const work = fs.mkdtempSync( path.join( os.tmpdir(), 'base-layr-pictures-' ) );
const target = quick ? work : path.join( root, 'assets/pictures' );

const defaults = {
	'#define EPS': '#define EPS .0008',
	'#define NL': '#define NL 1',
	'#define SPECCLAMP': '#define SPECCLAMP 6.',
	'vec3 bump(': 'vec3 bump(vec3 p,vec3 n){return n;}',
	'float gobo(': 'float gobo(vec3 p,vec3 w,int i){return 1.;}',
	'float glow(': 'float glow(vec3 p,vec3 n){return 0.;}',
};

const tracer = fs.readFileSync( path.join( here, 'tracer.glsl' ), 'utf8' );

function shaderOf( scene ) {
	const missing = Object.keys( defaults )
		.filter( ( key ) => ! scene.glsl.includes( key ) )
		.map( ( key ) => defaults[ key ] );
	return tracer.replace( '//SCENE', () =>
		[ ...missing, scene.glsl ].join( '\n' )
	);
}

/**
 * Runs in the browser: adds up the samples of one scene on the graphics card.
 *
 * @param {Object} job Shader, size, samples, light and artwork.
 * @return {Promise<string>} The light in every pixel as floats, in base64.
 */
async function trace( job ) {
	/* eslint-disable no-undef */
	const { source, width, height, samples, light, art, picture } = job;
	const printed = new Image();
	if ( picture ) {
		printed.src = picture;
		await printed.decode();
	}
	const canvas = document.createElement( 'canvas' );
	canvas.width = width;
	canvas.height = height;
	const gl = canvas.getContext( 'webgl2' );
	gl.getExtension( 'EXT_color_buffer_float' );

	const program = gl.createProgram();
	const attach = ( type, text ) => {
		const shader = gl.createShader( type );
		gl.shaderSource( shader, text );
		gl.compileShader( shader );
		if ( ! gl.getShaderParameter( shader, gl.COMPILE_STATUS ) ) {
			throw new Error( gl.getShaderInfoLog( shader ) );
		}
		gl.attachShader( program, shader );
	};
	attach(
		gl.VERTEX_SHADER,
		'#version 300 es\nvoid main(){vec2 p=vec2(gl_VertexID==1?3:-1,gl_VertexID==2?3:-1);gl_Position=vec4(p,0,1);}'
	);
	attach( gl.FRAGMENT_SHADER, source );
	gl.linkProgram( program );
	gl.useProgram( program );
	const uniform = ( name ) => gl.getUniformLocation( program, name );
	const filter = ( value ) => {
		gl.texParameteri( gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, value );
		gl.texParameteri( gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, value );
	};

	const layer = () => {
		const texture = gl.createTexture();
		gl.bindTexture( gl.TEXTURE_2D, texture );
		gl.texStorage2D( gl.TEXTURE_2D, 1, gl.RGBA32F, width, height );
		filter( gl.NEAREST );
		const buffer = gl.createFramebuffer();
		gl.bindFramebuffer( gl.FRAMEBUFFER, buffer );
		gl.framebufferTexture2D(
			gl.FRAMEBUFFER,
			gl.COLOR_ATTACHMENT0,
			gl.TEXTURE_2D,
			texture,
			0
		);
		gl.clearColor( 0, 0, 0, 0 );
		gl.clear( gl.COLOR_BUFFER_BIT );
		return { texture, buffer };
	};
	gl.activeTexture( gl.TEXTURE0 );
	let from = layer();
	let to = layer();

	const paper = ( w, h ) => {
		const sheet = document.createElement( 'canvas' );
		sheet.width = w;
		sheet.height = h;
		return [ sheet.getContext( '2d' ), sheet ];
	};
	for ( let i = 0; i < 4; i++ ) {
		gl.activeTexture( gl.TEXTURE1 + i );
		gl.bindTexture( gl.TEXTURE_2D, gl.createTexture() );
		const sheet = art[ i ]
			? new Function( `return ( ${ art[ i ] } )` )()( paper, printed )
			: paper( 2, 2 )[ 1 ];
		gl.pixelStorei( gl.UNPACK_FLIP_Y_WEBGL, true );
		gl.texImage2D(
			gl.TEXTURE_2D,
			0,
			gl.RGBA,
			gl.RGBA,
			gl.UNSIGNED_BYTE,
			sheet
		);
		filter( gl.LINEAR );
		gl.texParameteri( gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE );
		gl.texParameteri( gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE );
		gl.uniform1i( uniform( `t${ i }` ), i + 1 );
	}

	gl.activeTexture( gl.TEXTURE0 );
	gl.uniform1i( uniform( 'prev' ), 0 );
	gl.uniform2f( uniform( 'res' ), width, height );
	gl.uniform1i( uniform( 'lset' ), light );
	gl.viewport( 0, 0, width, height );
	const pixel = new Float32Array( 4 );
	for ( let i = 0; i < samples; i++ ) {
		gl.bindFramebuffer( gl.FRAMEBUFFER, to.buffer );
		gl.bindTexture( gl.TEXTURE_2D, from.texture );
		gl.uniform1i( uniform( 'frame' ), i );
		gl.drawArrays( gl.TRIANGLES, 0, 3 );
		[ from, to ] = [ to, from ];
		if ( i % 8 === 7 ) {
			// Waits for the graphics card, or the browser gives up on it.
			gl.readPixels( 0, 0, 1, 1, gl.RGBA, gl.FLOAT, pixel );
			await new Promise( ( done ) => setTimeout( done ) );
		}
	}
	gl.bindFramebuffer( gl.FRAMEBUFFER, from.buffer );
	const all = new Float32Array( width * height * 4 );
	gl.readPixels( 0, 0, width, height, gl.RGBA, gl.FLOAT, all );
	const values = new Float32Array( width * height );
	for ( let y = 0; y < height; y++ ) {
		for ( let x = 0; x < width; x++ ) {
			values[ ( height - 1 - y ) * width + x ] =
				all[ ( y * width + x ) * 4 ] / samples;
		}
	}
	gl.getExtension( 'WEBGL_lose_context' ).loseContext();
	const bytes = new Uint8Array( values.buffer );
	let text = '';
	for ( let i = 0; i < bytes.length; i += 32768 ) {
		text += String.fromCharCode( ...bytes.subarray( i, i + 32768 ) );
	}
	return btoa( text );
	/* eslint-enable no-undef */
}

/**
 * Light to a shade of gray from 0 to 1, with soft highlights.
 *
 * @param {number} light    Light in a pixel.
 * @param {number} exposure Factor for the light.
 * @return {number} Shade as sRGB.
 */
function shade( light, exposure ) {
	const knee = 0.62;
	let value = light * exposure;
	if ( value > knee ) {
		value =
			knee +
			( 1 - knee ) * ( 1 - Math.exp( ( knee - value ) / ( 1 - knee ) ) );
	}
	return value <= 0.0031308
		? 12.92 * value
		: 1.055 * Math.pow( value, 1 / 2.4 ) - 0.055;
}

function chunk( type, data ) {
	const body = Buffer.concat( [ Buffer.from( type, 'latin1' ), data ] );
	const size = Buffer.alloc( 4 );
	size.writeUInt32BE( data.length );
	const sum = Buffer.alloc( 4 );
	sum.writeUInt32BE( zlib.crc32( body ) );
	return Buffer.concat( [ size, body, sum ] );
}

/**
 * Writes a gray PNG with 16 bits, which is what avifenc reads.
 *
 * @param {string}         file   Path of the file.
 * @param {number}         width  Width in pixels.
 * @param {number}         height Height in pixels.
 * @param {Float32Array[]} planes Gray, or gray and opacity, from 0 to 1.
 */
function writePng( file, width, height, planes ) {
	const raw = Buffer.alloc( height * ( 1 + width * planes.length * 2 ) );
	let at = 0;
	for ( let y = 0; y < height; y++ ) {
		raw[ at++ ] = 0;
		for ( let x = 0; x < width; x++ ) {
			for ( const plane of planes ) {
				const value = Math.min(
					1,
					Math.max( 0, plane[ y * width + x ] )
				);
				at = raw.writeUInt16BE( Math.round( value * 65535 ), at );
			}
		}
	}
	const header = Buffer.alloc( 13 );
	header.writeUInt32BE( width );
	header.writeUInt32BE( height, 4 );
	header[ 8 ] = 16;
	header[ 9 ] = planes.length === 2 ? 4 : 0;
	fs.writeFileSync(
		file,
		Buffer.concat( [
			Buffer.from( [ 137, 80, 78, 71, 13, 10, 26, 10 ] ),
			chunk( 'IHDR', header ),
			chunk( 'IDAT', zlib.deflateSync( raw ) ),
			chunk( 'IEND', Buffer.alloc( 0 ) ),
		] )
	);
}

/**
 * Puts both scenes into one gray and one opacity. On white the pixel is the day,
 * on DARK the evening. That works while the evening is never the lighter one.
 *
 * @param {Float32Array} day     Light by day.
 * @param {Float32Array} evening Light by evening.
 * @param {Object}       options Exposures and grain.
 * @return {Float32Array[]} Gray and opacity.
 */
function pair( day, evening, options ) {
	let seed = 7;
	const random = () => {
		seed = ( seed * 1664525 + 1013904223 ) >>> 0;
		return seed / 4294967296;
	};
	const gray = new Float32Array( day.length );
	const opacity = new Float32Array( day.length );
	for ( let i = 0; i < day.length; i++ ) {
		const grain =
			( random() + random() + random() + random() - 2 ) *
			1.73 *
			options.grain;
		const light = Math.min(
			1,
			Math.min( 0.985, shade( day[ i ], options.day ) ) + grain
		);
		const dark = Math.min(
			light,
			Math.max( DARK, shade( evening[ i ], options.evening ) + grain )
		);
		opacity[ i ] = Math.max( 1 / 255, 1 - ( light - dark ) / ( 1 - DARK ) );
		gray[ i ] = ( light - 1 + opacity[ i ] ) / opacity[ i ];
	}
	return [ gray, opacity ];
}

function encode( png, avif, limit ) {
	for ( let quality = 80; quality >= 40; quality -= 2 ) {
		execFileSync(
			'avifenc',
			[
				...[ '--qcolor', quality, '--qalpha', quality - 6 ],
				...[ '--speed', 3, '--depth', 10, '--yuv', 400 ],
				...[ '--cicp', '1/13/1', '--range', 'full', png, avif ],
			].map( String ),
			{ stdio: 'pipe' }
		);
		if ( fs.statSync( avif ).size <= limit ) {
			return;
		}
	}
	throw new Error( `${ avif } stays larger than ${ limit } bytes.` );
}

const browser = await chromium.launch( {
	channel: 'chromium',
	args: [ '--enable-gpu', '--ignore-gpu-blocklist' ].concat(
		process.platform === 'darwin' ? '--use-angle=metal' : []
	),
} );
const page = await browser.newPage();
const font = fs
	.readFileSync(
		path.join( root, 'assets/fonts/geist/geist-latin-wght-normal.woff2' )
	)
	.toString( 'base64' );
await page.setContent(
	`<style>@font-face{font-family:Geist;font-weight:100 900;src:url(data:font/woff2;base64,${ font })}</style>`
);
await page.evaluate( () => document.fonts.load( '700 20px Geist' ) );

async function render( name, light, picture ) {
	const scene = scenes[ name ];
	const [ width, height ] = scene.size.map( ( side ) =>
		Math.round( side * ( quick ? 0.4 : 1.2 ) )
	);
	const data = await page.evaluate( trace, {
		source: shaderOf( scene ),
		width,
		height,
		light,
		picture,
		samples: quick ? 200 : 6000,
		art: ( scene.art || [] ).map( String ),
	} );
	const bytes = Buffer.from( data, 'base64' );
	const values = new Float32Array( bytes.length / 4 );
	for ( let i = 0; i < values.length; i++ ) {
		values[ i ] = bytes.readFloatLE( i * 4 );
	}
	return { width, height, values };
}

for ( const name of names ) {
	let picture;
	if ( name === 'magazine' ) {
		const discs = await render( 'discs', 0 );
		const file = path.join( work, 'discs.png' );
		writePng( file, discs.width, discs.height, [
			discs.values.map( ( light ) => shade( light, 1 ) ),
		] );
		picture = `data:image/png;base64,${ fs
			.readFileSync( file )
			.toString( 'base64' ) }`;
	}
	const day = await render( name, 0, picture );
	const evening = await render( name, 1, picture );
	const png = path.join( work, `${ name }.png` );
	const avif = path.join( target, `${ name }.avif` );
	writePng(
		png,
		day.width,
		day.height,
		pair( day.values, evening.values, settings[ name ] )
	);
	encode( png, avif, settings[ name ].limit );
	console.log( `${ avif }, ${ fs.statSync( avif ).size } bytes` );
}
await browser.close();
if ( ! quick ) {
	fs.rmSync( work, { recursive: true } );
}
