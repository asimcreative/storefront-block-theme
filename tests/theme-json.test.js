'use strict';

const test = require( 'node:test' );
const assert = require( 'node:assert/strict' );
const path = require( 'node:path' );
const { read, exists, themeJson, variations, contrast } = require( './helpers' );

const TOP_LEVEL_KEYS = [ '$schema', 'version', 'title', 'settings', 'styles', 'customTemplates', 'templateParts', 'patterns', 'slug', 'blockTypes' ];
const SETTINGS_KEYS = [ 'appearanceTools', 'useRootPaddingAwareAlignments', 'background', 'border', 'color', 'custom', 'dimensions', 'layout', 'lightbox', 'position', 'shadow', 'spacing', 'typography', 'blocks' ];
const STYLES_KEYS = [ 'background', 'border', 'color', 'css', 'dimensions', 'filter', 'outline', 'shadow', 'spacing', 'typography', 'elements', 'blocks', 'variations' ];
const PALETTE_SLUGS = themeJson.settings.color.palette.map( ( c ) => c.slug );

test( 'theme.json uses schema version 3 and only known top-level keys', () => {
	assert.equal( themeJson.version, 3 );
	assert.match( themeJson.$schema, /^https:\/\/schemas\.wp\.org\// );
	for ( const key of Object.keys( themeJson ) ) {
		assert.ok( TOP_LEVEL_KEYS.includes( key ), `unknown top-level key "${ key }"` );
	}
	for ( const key of Object.keys( themeJson.settings ) ) {
		assert.ok( SETTINGS_KEYS.includes( key ), `unknown settings key "${ key }"` );
	}
	for ( const key of Object.keys( themeJson.styles ) ) {
		assert.ok( STYLES_KEYS.includes( key ), `unknown styles key "${ key }"` );
	}
} );

test( 'presets have unique slugs, names and valid values', () => {
	const groups = {
		palette: themeJson.settings.color.palette,
		gradients: themeJson.settings.color.gradients,
		fontSizes: themeJson.settings.typography.fontSizes,
		fontFamilies: themeJson.settings.typography.fontFamilies,
		spacingSizes: themeJson.settings.spacing.spacingSizes,
		shadows: themeJson.settings.shadow.presets,
	};
	for ( const [ group, presets ] of Object.entries( groups ) ) {
		assert.ok( presets.length > 0, `${ group } is empty` );
		const slugs = presets.map( ( p ) => p.slug );
		assert.equal( new Set( slugs ).size, slugs.length, `${ group } has duplicate slugs` );
		for ( const p of presets ) {
			assert.ok( p.name, `${ group }/${ p.slug } has no name` );
		}
	}
	for ( const c of groups.palette ) {
		assert.match( c.color, /^#[0-9a-f]{6}$/i, `palette ${ c.slug } is not a 6-digit hex colour` );
	}
} );

test( 'every var(--wp--preset--*) used in theme.json points to a defined preset', () => {
	const defined = {
		color: new Set( PALETTE_SLUGS ),
		gradient: new Set( themeJson.settings.color.gradients.map( ( g ) => g.slug ) ),
		'font-size': new Set( themeJson.settings.typography.fontSizes.map( ( f ) => f.slug ) ),
		'font-family': new Set( themeJson.settings.typography.fontFamilies.map( ( f ) => f.slug ) ),
		spacing: new Set( themeJson.settings.spacing.spacingSizes.map( ( s ) => s.slug ) ),
		shadow: new Set( themeJson.settings.shadow.presets.map( ( s ) => s.slug ) ),
	};
	const sources = [ [ 'theme.json', read( 'theme.json' ) ], [ 'assets/css/theme.css', read( 'assets/css/theme.css' ) ], ...variations.map( ( v ) => [ v.file, read( v.file ) ] ) ];
	for ( const [ file, text ] of sources ) {
		for ( const m of text.matchAll( /--wp--preset--([a-z-]+?)--([a-z0-9-]+)/g ) ) {
			const [ , type, slug ] = m;
			assert.ok( defined[ type ], `${ file }: unknown preset type ${ type }` );
			assert.ok( defined[ type ].has( slug ), `${ file }: ${ type } preset "${ slug }" is not defined` );
		}
		for ( const m of text.matchAll( /--wp--custom--([a-z-]+)--([a-z0-9-]+)/g ) ) {
			assert.ok( themeJson.settings.custom?.[ m[ 1 ] ]?.[ m[ 2 ] ], `${ file }: custom property ${ m[ 0 ] } is not defined` );
		}
	}
} );

test( 'bundled font files exist with their licences', () => {
	for ( const family of themeJson.settings.typography.fontFamilies ) {
		for ( const face of family.fontFace || [] ) {
			for ( const src of face.src ) {
				const rel = src.replace( /^file:\.\//, '' );
				assert.ok( exists( rel ), `${ family.name }: ${ rel } missing` );
				assert.ok( exists( path.posix.join( path.posix.dirname( rel ), 'OFL.txt' ) ), `${ family.name }: OFL.txt missing next to ${ rel }` );
			}
		}
	}
} );

test( 'there are Light and Dark style variations on schema version 3', () => {
	const titles = variations.map( ( v ) => v.json.title );
	assert.ok( titles.includes( 'Light' ), 'Light variation missing' );
	assert.ok( titles.includes( 'Dark' ), 'Dark variation missing' );
	for ( const { file, json } of variations ) {
		assert.equal( json.version, 3, `${ file }: version ${ json.version }` );
	}
} );

test( 'style variations redefine every palette slug and nothing else', () => {
	for ( const { file, json } of variations ) {
		const slugs = ( json.settings?.color?.palette || [] ).map( ( c ) => c.slug );
		assert.deepEqual( [ ...slugs ].sort(), [ ...PALETTE_SLUGS ].sort(), `${ file }: palette slugs differ from theme.json` );
	}
} );

test( 'every palette meets WCAG AA contrast for text, links, buttons and badges', () => {
	const pairs = [
		[ 'contrast', 'base' ],
		[ 'contrast', 'base-2' ],
		[ 'contrast', 'base-3' ],
		[ 'contrast-2', 'base' ],
		[ 'contrast-2', 'base-2' ],
		[ 'accent', 'base' ],
		[ 'accent', 'base-2' ],
		[ 'on-accent', 'accent' ],
		[ 'on-accent', 'accent-2' ],
		[ 'base', 'contrast' ],
		[ 'on-highlight', 'highlight' ],
		[ 'on-sale', 'sale' ],
		[ 'sale', 'base' ],
	];
	const palettes = [ [ 'theme.json', themeJson.settings.color.palette ], ...variations.map( ( v ) => [ v.file, v.json.settings.color.palette ] ) ];
	const problems = [];
	for ( const [ file, palette ] of palettes ) {
		const colors = Object.fromEntries( palette.map( ( c ) => [ c.slug, c.color ] ) );
		for ( const [ fg, bg ] of pairs ) {
			const ratio = contrast( colors[ fg ], colors[ bg ] );
			if ( ratio < 4.5 ) {
				problems.push( `${ file }: ${ fg } on ${ bg } is ${ ratio.toFixed( 2 ) }:1` );
			}
		}
	}
	assert.deepEqual( problems, [] );
} );

test( 'focus styles never remove the outline, so focus stays visible in forced colors mode', () => {
	const css = read( 'assets/css/theme.css' ).replace( /\/\*[\s\S]*?\*\//g, '' );
	const problems = [];
	for ( const [ , selector, body ] of css.matchAll( /([^{}]+)\{([^{}]*)\}/g ) ) {
		if ( /:focus/.test( selector ) && /(^|;)\s*outline\s*:\s*(none|0)\s*(;|$)/m.test( body ) ) {
			problems.push( selector.trim() );
		}
	}
	assert.deepEqual( problems, [] );
} );

test( 'containers that clip links leave room for the focus ring', () => {
	const css = read( 'assets/css/theme.css' ).replace( /\/\*[\s\S]*?\*\//g, '' );
	const rules = [ ...css.matchAll( /([^{}]+)\{([^{}]*)\}/g ) ].map( ( [ , selector, body ] ) => [ selector.trim(), body ] );
	const declares = ( selector, declaration ) => rules.some( ( [ s, body ] ) => s === selector && body.includes( declaration ) );
	const image = '.wc-block-product-template .wc-block-components-product-image';

	assert.ok( declares( image, 'overflow: hidden' ) );
	assert.ok( declares( `${ image }:focus-within`, 'overflow: visible' ), 'product image links' );
	assert.ok( declares( '.woocommerce-MyAccount-navigation a:focus-visible', 'outline-offset: -3px' ), 'My Account menu' );
} );

test( 'the stylesheet has no left or right values that would not flip in RTL', () => {
	const css = read( 'assets/css/theme.css' ).replace( /\/\*[\s\S]*?\*\//g, '' );
	const physical = /(?:^|[\s;{])(?:(?:margin|padding|border)-(?:left|right)[\w-]*|left|right|float|text-align)\s*:(?!\s*center)[^;]+|box-shadow:\s*inset\s+-?[1-9][^;]*/gm;
	assert.deepEqual( css.match( physical ), null );
} );
