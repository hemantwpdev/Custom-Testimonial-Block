<?php

/**
 * Registers the `ctb_testimonial_category` taxonomy,
 * for use with 'ctb_testimonial'.
 */
function ctb_register_testimonial_category() {
	register_taxonomy( 'ctb_testimonial_category', [ 'ctb_testimonial' ], [
		'hierarchical'          => false,
		'public'                => true,
		'show_in_nav_menus'     => true,
		'show_ui'               => true,
		'show_admin_column'     => false,
		'query_var'             => true,
		'rewrite'               => true,
		'capabilities'          => [
			'manage_terms' => 'edit_posts',
			'edit_terms'   => 'edit_posts',
			'delete_terms' => 'edit_posts',
			'assign_terms' => 'edit_posts',
		],
		'labels'                => [
			'name'                       => __( 'Categories', 'custom-testimonial-block' ),
			'singular_name'              => _x( 'Categories', 'taxonomy general name', 'custom-testimonial-block' ),
			'search_items'               => __( 'Search Categories', 'custom-testimonial-block' ),
			'popular_items'              => __( 'Popular Categories', 'custom-testimonial-block' ),
			'all_items'                  => __( 'All Categories', 'custom-testimonial-block' ),
			'parent_item'                => __( 'Parent Categories', 'custom-testimonial-block' ),
			'parent_item_colon'          => __( 'Parent Categories:', 'custom-testimonial-block' ),
			'edit_item'                  => __( 'Edit Categories', 'custom-testimonial-block' ),
			'update_item'                => __( 'Update Categories', 'custom-testimonial-block' ),
			'view_item'                  => __( 'View Categories', 'custom-testimonial-block' ),
			'add_new_item'               => __( 'Add New Categories', 'custom-testimonial-block' ),
			'new_item_name'              => __( 'New Categories', 'custom-testimonial-block' ),
			'separate_items_with_commas' => __( 'Separate Categories with commas', 'custom-testimonial-block' ),
			'add_or_remove_items'        => __( 'Add or remove Categories', 'custom-testimonial-block' ),
			'choose_from_most_used'      => __( 'Choose from the most used Categories', 'custom-testimonial-block' ),
			'not_found'                  => __( 'No Categories found.', 'custom-testimonial-block' ),
			'no_terms'                   => __( 'No Categories', 'custom-testimonial-block' ),
			'menu_name'                  => __( 'Categories', 'custom-testimonial-block' ),
			'items_list_navigation'      => __( 'Categories list navigation', 'custom-testimonial-block' ),
			'items_list'                 => __( 'Categories list', 'custom-testimonial-block' ),
			'most_used'                  => _x( 'Most Used', 'ctb_testimonial_category', 'custom-testimonial-block' ),
			'back_to_items'              => __( '&larr; Back to Categories', 'custom-testimonial-block' ),
		],
		'show_in_rest'          => true,
		'rest_base'             => 'ctb_testimonial_category',
		'rest_controller_class' => 'WP_REST_Terms_Controller',
	] );

}

add_action( 'init', 'ctb_register_testimonial_category' );

/**
 * Sets the post updated messages for the `ctb_testimonial_category` taxonomy.
 *
 * @param  array $messages Post updated messages.
 * @return array Messages for the `ctb_testimonial_category` taxonomy.
 */
function ctb_testimonial_category_updated_messages( $messages ) {

	$messages['ctb_testimonial_category'] = [
		0 => '', // Unused. Messages start at index 1.
		1 => __( 'Categories added.', 'custom-testimonial-block' ),
		2 => __( 'Categories deleted.', 'custom-testimonial-block' ),
		3 => __( 'Categories updated.', 'custom-testimonial-block' ),
		4 => __( 'Categories not added.', 'custom-testimonial-block' ),
		5 => __( 'Categories not updated.', 'custom-testimonial-block' ),
		6 => __( 'Categories deleted.', 'custom-testimonial-block' ),
	];

	return $messages;
}

add_filter( 'term_updated_messages', 'ctb_testimonial_category_updated_messages' );
