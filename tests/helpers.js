'use strict';

/**
 * Shared helpers for the Dukaan theme checks. No dependencies.
 */

const fs = require( 'node:fs' );
const path = require( 'node:path' );

const ROOT = path.resolve( __dirname, '..' );
const TEXT_DOMAIN = 'dukaan';
const SLUG_PREFIX = 'dukaan/';

const read = ( rel ) => fs.readFileSync( path.join( ROOT, rel ), 'utf8' );
const exists = ( rel ) => fs.existsSync( path.join( ROOT, rel ) );
const list = ( dir, ext ) =>
	fs.existsSync( path.join( ROOT, dir ) )
		? fs
				.readdirSync( path.join( ROOT, dir ) )
				.filter( ( f ) => f.endsWith( ext ) )
				.sort()
				.map( ( f ) => `${ dir }/${ f }` )
		: [];

const themeJson = JSON.parse( read( 'theme.json' ) );
const variations = list( 'styles', '.json' ).map( ( file ) => ( { file, json: JSON.parse( read( file ) ) } ) );
const templates = list( 'templates', '.html' );
const parts = list( 'parts', '.html' );
const patternFiles = list( 'patterns', '.php' );
const phpFiles = [ 'functions.php', ...patternFiles ];

/**
 * Reads the docblock headers (Title, Slug, Categories...) of a pattern file.
 *
 * @param {string} source Pattern file contents.
 * @return {Object<string,string>} Header name to value.
 */
function patternHeaders( source ) {
	const doc = source.match( /\/\*\*([\s\S]*?)\*\// );
	const headers = {};
	if ( ! doc ) {
		return headers;
	}
	for ( const line of doc[ 1 ].split( '\n' ) ) {
		const m = line.match( /^\s*\*\s*([A-Z][A-Za-z ]+):\s*(.+)$/ );
		if ( m ) {
			headers[ m[ 1 ].trim() ] = m[ 2 ].trim();
		}
	}
	return headers;
}

const patterns = patternFiles.map( ( file ) => {
	const source = read( file );
	return { file, source, headers: patternHeaders( source ) };
} );

/**
 * Removes PHP from a pattern so its block markup can be parsed. The leading
 * header block is dropped; inline PHP becomes a plain placeholder.
 *
 * @param {string} source Pattern file contents.
 * @return {string} Block markup.
 */
const stripPhp = ( source ) => source.replace( /^<\?php[\s\S]*?\?>/, '' ).replace( /<\?php[\s\S]*?\?>/g, 'x' );

/** Block markup of a template, part or pattern file. */
const markupOf = ( file ) => ( file.endsWith( '.php' ) ? stripPhp( read( file ) ) : read( file ) );

const BLOCK_RE = /<!--\s+(\/)?wp:([a-z0-9/-]+)(\s+(\{[\s\S]*?\}))?\s+(\/)?-->/g;

/**
 * Lists every block comment delimiter in a piece of markup.
 *
 * @param {string} markup Serialized blocks.
 * @return {{name:string, closing:boolean, selfClosing:boolean, attrs:string|undefined}[]} Delimiters.
 */
function blockComments( markup ) {
	const out = [];
	for ( const m of markup.matchAll( BLOCK_RE ) ) {
		const name = m[ 2 ].includes( '/' ) ? m[ 2 ] : `core/${ m[ 2 ] }`;
		out.push( { name, closing: Boolean( m[ 1 ] ), selfClosing: Boolean( m[ 5 ] ), attrs: m[ 4 ] } );
	}
	return out;
}

/**
 * Walks serialized block markup and reports unbalanced block comments.
 *
 * @param {string} markup Serialized blocks.
 * @return {string[]} Problems found.
 */
function blockBalance( markup ) {
	const stack = [];
	const problems = [];
	for ( const { name, closing, selfClosing } of blockComments( markup ) ) {
		if ( selfClosing ) {
			continue;
		}
		if ( closing ) {
			const open = stack.pop();
			if ( open !== name ) {
				problems.push( `closing wp:${ name } does not match ${ open ? 'wp:' + open : 'nothing' }` );
			}
		} else {
			stack.push( name );
		}
	}
	if ( stack.length ) {
		problems.push( `unclosed: ${ stack.map( ( s ) => 'wp:' + s ).join( ', ' ) }` );
	}
	return problems;
}

/**
 * Parsed attributes of every block in a file, with the block name.
 *
 * @param {string} file Relative path.
 * @return {{name:string, attrs:Object}[]} Blocks that carry attributes.
 */
function blockAttributes( file ) {
	return blockComments( markupOf( file ) )
		.filter( ( b ) => ! b.closing && b.attrs )
		.map( ( b ) => ( { name: b.name, attrs: JSON.parse( b.attrs ) } ) );
}

function luminance( hex ) {
	const c = hex.replace( '#', '' );
	const full = c.length === 3 ? c.split( '' ).map( ( x ) => x + x ).join( '' ) : c;
	const [ r, g, b ] = [ 0, 2, 4 ].map( ( i ) => {
		const v = parseInt( full.slice( i, i + 2 ), 16 ) / 255;
		return v <= 0.03928 ? v / 12.92 : Math.pow( ( v + 0.055 ) / 1.055, 2.4 );
	} );
	return 0.2126 * r + 0.7152 * g + 0.0722 * b;
}

/**
 * WCAG contrast ratio of two hex colours.
 *
 * @param {string} a Hex colour.
 * @param {string} b Hex colour.
 * @return {number} Ratio from 1 to 21.
 */
function contrast( a, b ) {
	const [ hi, lo ] = [ luminance( a ), luminance( b ) ].sort( ( x, y ) => y - x );
	return ( hi + 0.05 ) / ( lo + 0.05 );
}

module.exports = {
	ROOT,
	TEXT_DOMAIN,
	SLUG_PREFIX,
	read,
	exists,
	list,
	themeJson,
	variations,
	templates,
	parts,
	patternFiles,
	patterns,
	phpFiles,
	stripPhp,
	markupOf,
	blockComments,
	blockBalance,
	blockAttributes,
	contrast,
};
