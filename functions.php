<?php
/**
 * Loads the theme. Each file in inc/ looks after one thing.
 *
 * @package Volta_Coffee
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/src/class-volta-menu.php';

foreach ( array( 'setup', 'assets', 'seo', 'origins', 'woocommerce', 'menu' ) as $volta_part ) {
	require_once __DIR__ . '/inc/' . $volta_part . '.php';
}
