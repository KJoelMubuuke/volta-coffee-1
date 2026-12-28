<?php
/**
 * Meta description and structured data.
 *
 * @package Volta_Coffee
 */

defined( 'ABSPATH' ) || exit;

/**
 * SEO: Add meta description dynamically per page
 */
function volta_coffee_meta_description() {
	if ( is_front_page() ) {
		$description = 'Volta Coffee — your neighborhood coffee shop. Order online, browse our menu, and visit us in store for freshly roasted coffee and pastries.';
	} elseif ( is_singular() ) {
		$description = wp_trim_words( get_the_excerpt(), 30, '...' );
	} else {
		$description = get_bloginfo( 'description' );
	}
	echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
}
add_action( 'wp_head', 'volta_coffee_meta_description', 1 );

/**
 * SEO: Local Business Structured Data (Schema.org JSON-LD)
 */
function volta_coffee_schema_markup() {
	if ( ! is_front_page() ) {
		return;
	}
	$schema = array(
		'@context'      => 'https://schema.org',
		'@type'         => 'CafeOrCoffeeShop',
		'name'          => get_bloginfo( 'name' ),
		'url'           => home_url( '/' ),
		'description'   => 'Volta Coffee — your neighborhood coffee shop offering freshly roasted coffee, pastries, and online ordering.',
		'servesCuisine' => 'Coffee',
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . '</script>' . "\n";
}
add_action( 'wp_head', 'volta_coffee_schema_markup' );
