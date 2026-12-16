'use strict';

const test = require( 'node:test' );
const assert = require( 'node:assert/strict' );
const { read, exists, themeJson, templates, parts, patternFiles, patterns, markupOf, blockComments, blockBalance, blockAttributes } = require( './helpers' );

const markupFiles = [ ...templates, ...parts, ...patternFiles ];

const REQUIRED_TEMPLATES = [
	// Blog and site.
	'index',
	'home',
	'front-page',
	'single',
	'page',
	'archive',
	'search',
	'404',
	// WooCommerce.
	'archive-product',
	'single-product',
	'product-search-results',
	'page-cart',
	'page-checkout',
	'page-my-account',
	'order-confirmation',
];

// WooCommerce blocks the templates and patterns may use. A typo in a block
// name renders as an "unsupported block" notice, so keep this list strict.
const WOOCOMMERCE_BLOCKS = new Set( [
	'woocommerce/add-to-cart-form',
	'woocommerce/breadcrumbs',
	'woocommerce/catalog-sorting',
	'woocommerce/customer-account',
	'woocommerce/mini-cart',
	'woocommerce/order-confirmation-additional-fields',
	'woocommerce/order-confirmation-additional-fields-wrapper',
	'woocommerce/order-confirmation-additional-information',
	'woocommerce/order-confirmation-billing-address',
	'woocommerce/order-confirmation-billing-wrapper',
	'woocommerce/order-confirmation-downloads',
	'woocommerce/order-confirmation-downloads-wrapper',
	'woocommerce/order-confirmation-shipping-address',
	'woocommerce/order-confirmation-shipping-wrapper',
	'woocommerce/order-confirmation-status',
	'woocommerce/order-confirmation-summary',
	'woocommerce/order-confirmation-totals',
	'woocommerce/order-confirmation-totals-wrapper',
	'woocommerce/page-content-wrapper',
	'woocommerce/product-button',
	'woocommerce/product-collection',
	'woocommerce/product-collection-no-results',
	'woocommerce/product-details',
	'woocommerce/product-image',
	'woocommerce/product-image-gallery',
	'woocommerce/product-meta',
	'woocommerce/product-price',
	'woocommerce/product-rating',
	'woocommerce/product-results-count',
	'woocommerce/product-sale-badge',
	'woocommerce/product-sku',
	'woocommerce/product-template',
	'woocommerce/store-notices',
] );

// Patterns registered by WooCommerce itself that templates may reference.
const WOOCOMMERCE_PATTERNS = new Set( [
	'woocommerce/order-confirmation-totals-heading',
	'woocommerce/order-confirmation-downloads-heading',
	'woocommerce/order-confirmation-shipping-heading',
	'woocommerce/order-confirmation-billing-heading',
	'woocommerce/order-confirmation-additional-fields-heading',
] );

test( 'all required site and WooCommerce templates are present', () => {
	const missing = REQUIRED_TEMPLATES.filter( ( t ) => ! exists( `templates/${ t }.html` ) );
	assert.deepEqual( missing, [] );
} );

test( 'block comments are balanced and block attributes are valid JSON', () => {
	const problems = [];
	for ( const file of markupFiles ) {
		blockBalance( markupOf( file ) ).forEach( ( p ) => problems.push( `${ file }: ${ p }` ) );
		for ( const b of blockComments( markupOf( file ) ) ) {
			if ( b.attrs ) {
				try {
					JSON.parse( b.attrs );
				} catch ( e ) {
					problems.push( `${ file }: invalid JSON in wp:${ b.name } ${ b.attrs.slice( 0, 60 ) }` );
				}
			}
		}
	}
	assert.deepEqual( problems, [] );
} );

test( 'static block wrappers match their HTML tags', () => {
	// A group with tagName "main" must open <main>, a section group <section>, and so on.
	const problems = [];
	for ( const file of markupFiles ) {
		const markup = markupOf( file );
		for ( const m of markup.matchAll( /<!--\s+wp:group\s+(\{[\s\S]*?\})\s+-->\s*<([a-z]+)/g ) ) {
			const tag = JSON.parse( m[ 1 ] ).tagName || 'div';
			if ( tag !== m[ 2 ] ) {
				problems.push( `${ file }: group tagName "${ tag }" opens <${ m[ 2 ] }>` );
			}
		}
	}
	assert.deepEqual( problems, [] );
} );

test( 'only known WooCommerce blocks are used', () => {
	const problems = [];
	for ( const file of markupFiles ) {
		for ( const b of blockComments( markupOf( file ) ) ) {
			if ( b.name.startsWith( 'woocommerce/' ) && ! WOOCOMMERCE_BLOCKS.has( b.name ) ) {
				problems.push( `${ file }: unknown block ${ b.name }` );
			}
		}
	}
	assert.deepEqual( problems, [] );
} );

test( 'every referenced template part exists and is declared in theme.json', () => {
	const declared = new Set( ( themeJson.templateParts || [] ).map( ( p ) => p.name ) );
	const problems = [];
	for ( const file of markupFiles ) {
		for ( const { name, attrs } of blockAttributes( file ) ) {
			if ( name === 'core/template-part' && ! exists( `parts/${ attrs.slug }.html` ) ) {
				problems.push( `${ file }: parts/${ attrs.slug }.html not found` );
			}
		}
	}
	for ( const part of parts ) {
		const slug = part.replace( /^parts\/|\.html$/g, '' );
		if ( ! declared.has( slug ) ) {
			problems.push( `${ part } is not declared in theme.json templateParts` );
		}
	}
	for ( const name of declared ) {
		if ( ! exists( `parts/${ name }.html` ) ) {
			problems.push( `theme.json templateParts: parts/${ name }.html not found` );
		}
	}
	for ( const tpl of themeJson.customTemplates || [] ) {
		if ( ! exists( `templates/${ tpl.name }.html` ) ) {
			problems.push( `theme.json customTemplates: templates/${ tpl.name }.html not found` );
		}
	}
	assert.deepEqual( problems, [] );
} );

test( 'every referenced pattern exists', () => {
	const slugs = new Set( patterns.map( ( p ) => p.headers.Slug ) );
	const problems = [];
	for ( const file of markupFiles ) {
		for ( const { name, attrs } of blockAttributes( file ) ) {
			if ( name === 'core/pattern' && ! slugs.has( attrs.slug ) && ! WOOCOMMERCE_PATTERNS.has( attrs.slug ) ) {
				problems.push( `${ file }: pattern "${ attrs.slug }" not found` );
			}
		}
	}
	assert.deepEqual( problems, [] );
} );

test( 'colour, gradient, font size and spacing presets used in markup exist', () => {
	const palette = new Set( themeJson.settings.color.palette.map( ( c ) => c.slug ) );
	const gradients = new Set( themeJson.settings.color.gradients.map( ( g ) => g.slug ) );
	const sizes = new Set( themeJson.settings.typography.fontSizes.map( ( f ) => f.slug ) );
	const families = new Set( themeJson.settings.typography.fontFamilies.map( ( f ) => f.slug ) );
	const spacing = new Set( themeJson.settings.spacing.spacingSizes.map( ( s ) => s.slug ) );
	const problems = [];
	for ( const file of markupFiles ) {
		const markup = markupOf( file );
		for ( const { attrs } of blockAttributes( file ) ) {
			for ( const key of [ 'textColor', 'backgroundColor' ] ) {
				if ( attrs[ key ] && ! palette.has( attrs[ key ] ) ) {
					problems.push( `${ file }: ${ key } "${ attrs[ key ] }"` );
				}
			}
			if ( attrs.gradient && ! gradients.has( attrs.gradient ) ) {
				problems.push( `${ file }: gradient "${ attrs.gradient }"` );
			}
			if ( attrs.fontSize && ! sizes.has( attrs.fontSize ) ) {
				problems.push( `${ file }: fontSize "${ attrs.fontSize }"` );
			}
			if ( attrs.fontFamily && ! families.has( attrs.fontFamily ) ) {
				problems.push( `${ file }: fontFamily "${ attrs.fontFamily }"` );
			}
		}
		for ( const m of markup.matchAll( /var:preset\|(color|spacing|font-size|gradient)\|([a-z0-9-]+)/g ) ) {
			const set = { color: palette, spacing, 'font-size': sizes, gradient: gradients }[ m[ 1 ] ];
			if ( ! set.has( m[ 2 ] ) ) {
				problems.push( `${ file }: ${ m[ 0 ] }` );
			}
		}
		for ( const m of markup.matchAll( /\bhas-([a-z0-9-]+?)-(background-color|color|font-size)\b/g ) ) {
			const [ , slug, kind ] = m;
			if ( [ 'text', 'link', 'background', 'border' ].includes( slug ) ) {
				continue;
			}
			const set = kind === 'font-size' ? sizes : palette;
			if ( ! set.has( slug ) ) {
				problems.push( `${ file }: class ${ m[ 0 ] }` );
			}
		}
	}
	assert.deepEqual( problems, [] );
} );

test( 'each template has a main landmark and a header', () => {
	const problems = [];
	for ( const file of templates ) {
		const markup = read( file );
		const mainCount = ( markup.match( /"tagName":"main"/g ) || [] ).length;
		if ( mainCount !== 1 ) {
			problems.push( `${ file }: ${ mainCount } main landmarks` );
		}
		if ( ! /wp:template-part \{"slug":"(header|checkout-header)","tagName":"header"\}/.test( markup ) ) {
			problems.push( `${ file }: no header template part` );
		}
	}
	assert.deepEqual( problems, [] );
} );

test( 'shop templates show store notices and breadcrumbs where shoppers need them', () => {
	for ( const t of [ 'archive-product', 'single-product', 'product-search-results', 'page-cart', 'page-checkout', 'page-my-account' ] ) {
		assert.match( read( `templates/${ t }.html` ), /wp:woocommerce\/store-notices/, `${ t } has no store notices` );
	}
	for ( const t of [ 'archive-product', 'single-product', 'product-search-results' ] ) {
		assert.match( read( `templates/${ t }.html` ), /wp:woocommerce\/breadcrumbs/, `${ t } has no breadcrumbs` );
	}
	assert.match( read( 'templates/page-cart.html' ), /wp:woocommerce\/page-content-wrapper \{"page":"cart"\}/ );
	assert.match( read( 'templates/page-checkout.html' ), /wp:woocommerce\/page-content-wrapper \{"page":"checkout"\}/ );
} );

test( 'product archive templates inherit the main query', () => {
	for ( const t of [ 'archive-product', 'product-search-results' ] ) {
		const collection = blockAttributes( `templates/${ t }.html` ).find( ( b ) => b.name === 'woocommerce/product-collection' );
		assert.ok( collection, `${ t } has no product collection` );
		assert.equal( collection.attrs.query.inherit, true, `${ t } does not inherit the query` );
		assert.equal( collection.attrs.query.postType, 'product' );
	}
} );

test( 'product collections on one page use distinct query IDs', () => {
	const ids = new Map();
	for ( const p of patterns ) {
		for ( const { name, attrs } of blockAttributes( p.file ) ) {
			if ( name === 'woocommerce/product-collection' ) {
				assert.ok( ! ids.has( attrs.queryId ), `${ p.file } reuses queryId ${ attrs.queryId } from ${ ids.get( attrs.queryId ) }` );
				ids.set( attrs.queryId, p.file );
			}
		}
	}
	assert.ok( ! ids.has( 0 ), 'pattern product collections must not use queryId 0, which belongs to the main query' );
} );
