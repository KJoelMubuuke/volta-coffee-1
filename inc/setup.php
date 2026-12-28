<?php
/**
 * Theme features and menus.
 *
 * @package Volta_Coffee
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme Setup
 */
function volta_coffee_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		)
	);
	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'volta-coffee' ),
			'footer'  => esc_html__( 'Footer Menu', 'volta-coffee' ),
		)
	);
}
add_action( 'after_setup_theme', 'volta_coffee_setup' );
