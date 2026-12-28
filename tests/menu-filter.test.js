const { test, beforeEach } = require( 'node:test' );
const assert = require( 'node:assert/strict' );
const { readFileSync } = require( 'node:fs' );
const { join } = require( 'node:path' );
const { JSDOM } = require( 'jsdom' );

const script = readFileSync( join( __dirname, '..', 'app.js' ), 'utf8' );
let window, tabs;

beforeEach( () => {
	const dom = new JSDOM( `
		<button class="menu-filter" data-filter="all">All</button>
		<button class="menu-filter" data-filter="hot">Hot</button>
		<button class="menu-filter" data-filter="food">Food</button>
		<div class="menu-category" data-category="hot"></div>
		<div class="menu-category" data-category="food"></div>`, { runScripts: 'outside-only' } );
	window = dom.window;
	window.eval( script );
	tabs = [ ...window.document.querySelectorAll( '.menu-filter' ) ];
} );

const visible = () => [ ...window.document.querySelectorAll( '.menu-category' ) ]
	.filter( ( group ) => group.style.display !== 'none' ).map( ( group ) => group.dataset.category );
const press = ( tab, key ) => tab.dispatchEvent( new window.KeyboardEvent( 'keydown', { key } ) );

test( 'clicking a tab shows only that category', () => {
	tabs[ 1 ].click();
	assert.deepEqual( visible(), [ 'hot' ] );
	assert.equal( tabs[ 1 ].getAttribute( 'aria-selected' ), 'true' );

	tabs[ 0 ].click();
	assert.deepEqual( visible(), [ 'hot', 'food' ] );
} );

test( 'only the selected tab is in the tab order', () => {
	tabs[ 2 ].click();
	assert.deepEqual( tabs.map( ( tab ) => tab.tabIndex ), [ -1, -1, 0 ] );
} );

test( 'arrow keys wrap around, and Home and End jump', () => {
	press( tabs[ 0 ], 'ArrowLeft' );
	assert.equal( window.document.activeElement, tabs[ 2 ] );
	press( tabs[ 2 ], 'ArrowRight' );
	assert.equal( window.document.activeElement, tabs[ 0 ] );
	press( tabs[ 0 ], 'End' );
	assert.deepEqual( visible(), [ 'food' ] );
	press( tabs[ 2 ], 'Home' );
	assert.deepEqual( visible(), [ 'hot', 'food' ] );
} );
