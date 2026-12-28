<?php
/**
 * WooCommerce support.
 *
 * @package Volta_Coffee
 */

defined( 'ABSPATH' ) || exit;

/**
 * WooCommerce Theme Support
 */
function volta_coffee_woocommerce_support() {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'volta_coffee_woocommerce_support' );

/**
 * Remove WooCommerce default sidebar entirely (cleaner than CSS hiding)
 */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar' );
