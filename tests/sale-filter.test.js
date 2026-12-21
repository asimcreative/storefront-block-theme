'use strict';

const test = require( 'node:test' );
const assert = require( 'node:assert/strict' );
const path = require( 'node:path' );
const { spawnSync } = require( 'node:child_process' );
const { ROOT, read, patternFiles } = require( './helpers' );

const hasPhp = spawnSync( 'php', [ '-v' ] ).status === 0;

// Loads functions.php with stand-ins for WordPress and runs the shop query filter.
const HARNESS = `
define( 'ABSPATH', __DIR__ );
function add_action( $hook, $callback ) { if ( 'woocommerce_product_query' === $hook ) { $GLOBALS['callback'] = $callback; } }
function wc_get_product_ids_on_sale() { return json_decode( $GLOBALS['argv'][2], true ); }
class Query {
	public $vars;
	public function __construct( $vars ) { $this->vars = $vars; }
	public function get( $key ) { return isset( $this->vars[ $key ] ) ? $this->vars[ $key ] : ''; }
	public function set( $key, $value ) { $this->vars[ $key ] = $value; }
}
require $argv[1];
$_GET  = json_decode( $argv[3], true );
$query = new Query( json_decode( $argv[4], true ) );
call_user_func( $callback, $query );
echo json_encode( $query->get( 'post__in' ) );
`;

function postIn( { onSale, get, vars = {} } ) {
	const args = [ path.join( ROOT, 'functions.php' ), onSale, get, vars ].map( ( a ) => ( typeof a === 'string' ? a : JSON.stringify( a ) ) );
	const res = spawnSync( 'php', [ '-r', HARNESS, '--', ...args ], { encoding: 'utf8' } );
	assert.equal( res.status, 0, res.stdout + res.stderr );
	return JSON.parse( res.stdout );
}

test( 'the patterns link to the sale filter', () => {
	const files = patternFiles.filter( ( file ) => read( file ).includes( '/shop/?on_sale=1' ) );
	assert.deepEqual( files, [ 'patterns/footer.php', 'patterns/header.php', 'patterns/hero.php' ] );
} );

test( 'on_sale=1 limits the shop to discounted products', { skip: ! hasPhp && 'php is not installed' }, () => {
	assert.deepEqual( postIn( { onSale: [ 12, 15 ], get: { on_sale: '1' } } ), [ 12, 15 ] );
	assert.deepEqual( postIn( { onSale: [ 12, 15 ], get: { on_sale: '1' }, vars: { post__in: [ 15, 20 ] } } ), [ 15 ] );
	assert.deepEqual( postIn( { onSale: [], get: { on_sale: '1' } } ), [ 0 ], 'no discounts shows no products' );
	assert.deepEqual( postIn( { onSale: [ 12 ], get: { on_sale: '1' }, vars: { post__in: [ 20 ] } } ), [ 0 ] );
} );

test( 'the shop is untouched without on_sale=1', { skip: ! hasPhp && 'php is not installed' }, () => {
	assert.equal( postIn( { onSale: [ 12 ], get: {} } ), '' );
	assert.equal( postIn( { onSale: [ 12 ], get: { on_sale: '0' } } ), '' );
	assert.equal( postIn( { onSale: [ 12 ], get: { on_sale: [ '1' ] } } ), '' );
} );
