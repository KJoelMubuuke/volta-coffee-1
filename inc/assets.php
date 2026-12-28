<?php
/**
 * Styles, fonts and scripts.
 *
 * @package Volta_Coffee
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue Styles & Scripts
 * Depend on WooCommerce's stylesheet so ours loads AFTER and overrides it.
 */
function volta_coffee_scripts() {
	$deps = array();

	if ( class_exists( 'WooCommerce' ) ) {
		$deps[] = 'woocommerce-general';
		$deps[] = 'woocommerce-layout';
		$deps[] = 'woocommerce-smallscreen';
	}

	wp_enqueue_style(
		'volta-coffee-style',
		get_stylesheet_uri(),
		$deps,
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'volta_coffee_scripts' );

/**
 * Fonts and the script for the menu filter and animations.
 */
function volta_coffee_v2_assets() {
	wp_enqueue_style( 'volta-fonts', 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=Inter:wght@300;400;500;600&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts has no version.
	wp_enqueue_script( 'volta-app', get_template_directory_uri() . '/app.js', array(), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'volta_coffee_v2_assets' );
