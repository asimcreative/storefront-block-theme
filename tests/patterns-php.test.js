'use strict';

const test = require( 'node:test' );
const assert = require( 'node:assert/strict' );
const path = require( 'node:path' );
const { spawnSync } = require( 'node:child_process' );
const { ROOT, TEXT_DOMAIN, SLUG_PREFIX, read, exists, patterns, phpFiles } = require( './helpers' );

const REQUIRED_PATTERNS = [ 'hero', 'featured-products', 'categories-grid', 'trust-bar', 'cod-info', 'testimonials', 'newsletter', 'header', 'footer', 'page-home' ];
const CORE_CATEGORIES = [ 'banner', 'buttons', 'columns', 'text', 'query', 'featured', 'call-to-action', 'team', 'testimonials', 'services', 'contact', 'about', 'portfolio', 'gallery', 'media', 'videos', 'audio', 'posts', 'footer', 'header' ];

test( 'style.css carries the WordPress and WooCommerce theme headers', () => {
	const css = read( 'style.css' );
	const required = [ 'Theme Name', 'Theme URI', 'Author', 'Author URI', 'Description', 'Requires at least', 'Tested up to', 'Requires PHP', 'WC requires at least', 'WC tested up to', 'Version', 'License', 'License URI', 'Text Domain', 'Tags' ];
	for ( const h of required ) {
		assert.match( css, new RegExp( `^${ h }:\\s*\\S`, 'm' ), `missing ${ h }` );
	}
	assert.match( css, /^Text Domain: dukaan$/m );
	assert.match( css, /^Requires at least: 6\.6$/m );
	assert.match( css, /^License: GNU General Public License v2 or later$/m );
	const version = css.match( /^Version:\s*(\S+)/m )[ 1 ];
	assert.match( read( 'readme.txt' ), new RegExp( `^Stable tag: ${ version.replace( /\./g, '\\.' ) }$`, 'm' ), 'readme.txt stable tag differs from style.css' );
	assert.equal( JSON.parse( read( 'package.json' ) ).version, version, 'package.json version differs from style.css' );
} );

test( 'all required store patterns are present', () => {
	const missing = REQUIRED_PATTERNS.filter( ( p ) => ! exists( `patterns/${ p }.php` ) );
	assert.deepEqual( missing, [] );
} );

test( 'every pattern has Title, Slug, Categories and Description headers', () => {
	for ( const p of patterns ) {
		for ( const h of [ 'Title', 'Slug', 'Categories', 'Description' ] ) {
			assert.ok( p.headers[ h ], `${ p.file }: missing ${ h }` );
		}
	}
} );

test( `pattern slugs start with "${ SLUG_PREFIX }", are unique and match file names`, () => {
	const seen = new Set();
	for ( const p of patterns ) {
		const slug = p.headers.Slug;
		assert.ok( slug.startsWith( SLUG_PREFIX ), `${ p.file }: slug "${ slug }"` );
		assert.ok( ! seen.has( slug ), `${ p.file }: duplicate slug "${ slug }"` );
		seen.add( slug );
		assert.equal( slug.slice( SLUG_PREFIX.length ), path.basename( p.file, '.php' ), `${ p.file }: slug does not match file name` );
	}
} );

test( 'hidden patterns are kept out of the inserter', () => {
	for ( const p of patterns.filter( ( x ) => x.file.startsWith( 'patterns/hidden-' ) ) ) {
		assert.equal( p.headers.Inserter, 'no', `${ p.file } should set "Inserter: no"` );
	}
} );

test( 'pattern categories are registered by the theme or core', () => {
	const functions = read( 'functions.php' );
	const themeCats = [ ...functions.matchAll( /register_block_pattern_category\(\s*'([^']+)'/g ) ].map( ( m ) => m[ 1 ] );
	const known = new Set( [ ...themeCats, ...CORE_CATEGORIES ] );
	for ( const p of patterns ) {
		for ( const cat of p.headers.Categories.split( ',' ).map( ( s ) => s.trim() ) ) {
			assert.ok( known.has( cat ), `${ p.file }: unknown category "${ cat }"` );
		}
	}
} );

test( 'block styles used in markup are registered in functions.php', () => {
	const functions = read( 'functions.php' );
	const registered = new Set( [ ...functions.matchAll( /'(dukaan-[a-z-]+)'\s*=>/g ) ].map( ( m ) => m[ 1 ] ) );
	const css = read( 'assets/css/theme.css' );
	for ( const p of patterns ) {
		for ( const m of p.source.matchAll( /is-style-(dukaan-[a-z-]+)/g ) ) {
			assert.ok( registered.has( m[ 1 ] ), `${ p.file }: block style ${ m[ 1 ] } is not registered` );
		}
	}
	for ( const style of registered ) {
		assert.ok( css.includes( `.is-style-${ style }` ), `block style ${ style } has no CSS` );
	}
} );

test( `translation functions use the "${ TEXT_DOMAIN }" text domain`, () => {
	const fnRe = /\b(__|_e|_x|_ex|_n|_nx|esc_html__|esc_html_e|esc_html_x|esc_attr__|esc_attr_e|esc_attr_x)\(\s*((?:'(?:[^'\\]|\\.)*'\s*,\s*)+)'([^']*)'\s*\)/g;
	const anyRe = /\b(?:__|_e|_x|_ex|_n|_nx|esc_html__|esc_html_e|esc_html_x|esc_attr__|esc_attr_e|esc_attr_x)\(/g;
	for ( const file of phpFiles ) {
		const source = read( file );
		const calls = [ ...source.matchAll( fnRe ) ];
		for ( const m of calls ) {
			assert.equal( m[ 3 ], TEXT_DOMAIN, `${ file }: ${ m[ 1 ] }() uses "${ m[ 3 ] }"` );
		}
		const total = ( source.match( anyRe ) || [] ).length;
		assert.equal( total, calls.length, `${ file }: ${ total - calls.length } translation call(s) without a literal text domain` );
	}
} );

test( 'pattern output is escaped', () => {
	for ( const p of patterns ) {
		assert.doesNotMatch( p.source, /echo\s+(__|_x)\(/, `${ p.file }: unescaped echo of a translation` );
		for ( const m of p.source.matchAll( /echo\s+\$[a-z_]+/g ) ) {
			assert.fail( `${ p.file }: unescaped ${ m[ 0 ] }` );
		}
		for ( const m of p.source.matchAll( /href="(?!<\?php|#|mailto:|tel:|https:\/\/|' \.)([^"]*)"/g ) ) {
			assert.fail( `${ p.file }: hard-coded relative link ${ m[ 1 ] }` );
		}
	}
} );

test( 'theme images referenced by patterns exist', () => {
	for ( const p of patterns ) {
		for ( const m of p.source.matchAll( /get_theme_file_uri\(\s*'([^']+)'\s*\)/g ) ) {
			assert.ok( exists( m[ 1 ] ), `${ p.file }: ${ m[ 1 ] } missing` );
		}
		for ( const m of p.source.matchAll( /'image'\s*=>\s*'([^']+)'/g ) ) {
			assert.ok( exists( `assets/images/${ m[ 1 ] }` ), `${ p.file }: assets/images/${ m[ 1 ] } missing` );
		}
	}
} );

test( 'PHP files pass php -l', ( t ) => {
	const probe = spawnSync( 'php', [ '-v' ], { encoding: 'utf8' } );
	if ( probe.status !== 0 ) {
		t.skip( 'php not found on PATH' );
		return;
	}
	for ( const file of phpFiles ) {
		const res = spawnSync( 'php', [ '-l', path.join( ROOT, file ) ], { encoding: 'utf8' } );
		assert.equal( res.status, 0, `${ file }: ${ ( res.stdout + res.stderr ).trim() }` );
	}
} );

test( 'functions.php guards direct access and prefixes its functions', () => {
	const source = read( 'functions.php' );
	assert.match( source, /if \( ! defined\( 'ABSPATH' \) \)/ );
	for ( const m of source.matchAll( /function\s+([a-z_]+)\s*\(/g ) ) {
		assert.ok( m[ 1 ].startsWith( 'dukaan_' ), `function ${ m[ 1 ] } is not prefixed` );
	}
} );
