<?php
/**
 * The Coffee Origins content type.
 *
 * @package Volta_Coffee
 */

defined( 'ABSPATH' ) || exit;

/**
 * Custom Post Type: Coffee Origins
 */
function volta_register_coffee_origins() {
	register_post_type(
		'coffee_origin',
		array(
			'labels'       => array(
				'name'          => __( 'Coffee Origins', 'volta-coffee' ),
				'singular_name' => __( 'Coffee Origin', 'volta-coffee' ),
				'add_new_item'  => __( 'Add New Origin', 'volta-coffee' ),
				'edit_item'     => __( 'Edit Origin', 'volta-coffee' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'menu_icon'    => 'dashicons-coffee',
			'rewrite'      => array( 'slug' => 'coffee-origins' ),
		)
	);
}
add_action( 'init', 'volta_register_coffee_origins' );
