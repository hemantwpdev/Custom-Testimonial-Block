<?php

/**
 * Register the Testimonials custom post type.
 *
 * Registers a 'ctb_testimonial' custom post type with support for title, editor,
 * thumbnail, and excerpt.
 *
 * @since 0.1.0
 *
 * @return void
 */
function ctb_register_testimonial_cpt() {
	register_post_type(
		'ctb_testimonial',
		[
			'labels'                => [
				'name'                  => __( 'Testimonials', 'custom-testimonial-block' ),
				'singular_name'         => __( 'Testimonial', 'custom-testimonial-block' ),
				'all_items'             => __( 'All Testimonials', 'custom-testimonial-block' ),
				'archives'              => __( 'Testimonial Archives', 'custom-testimonial-block' ),
				'attributes'            => __( 'Testimonial Attributes', 'custom-testimonial-block' ),
				'insert_into_item'      => __( 'Insert into Testimonial', 'custom-testimonial-block' ),
				'uploaded_to_this_item' => __( 'Uploaded to this Testimonial', 'custom-testimonial-block' ),
				'featured_image'        => _x( 'Client profile image', 'ctb_testimonial', 'custom-testimonial-block' ),
				'set_featured_image'    => _x( 'Upload client profile image', 'ctb_testimonial', 'custom-testimonial-block' ),
				'remove_featured_image' => _x( 'Remove client profile', 'ctb_testimonial', 'custom-testimonial-block' ),
				'use_featured_image'    => _x( 'Use as client profile', 'ctb_testimonial', 'custom-testimonial-block' ),
				'filter_items_list'     => __( 'Filter Testimonials list', 'custom-testimonial-block' ),
				'items_list_navigation' => __( 'Testimonials list navigation', 'custom-testimonial-block' ),
				'items_list'            => __( 'Testimonials list', 'custom-testimonial-block' ),
				'new_item'              => __( 'New Testimonial', 'custom-testimonial-block' ),
				'add_new'               => __( 'Add New', 'custom-testimonial-block' ),
				'add_new_item'          => __( 'Add New Testimonial', 'custom-testimonial-block' ),
				'edit_item'             => __( 'Edit Testimonial', 'custom-testimonial-block' ),
				'view_item'             => __( 'View Testimonial', 'custom-testimonial-block' ),
				'view_items'            => __( 'View Testimonials', 'custom-testimonial-block' ),
				'search_items'          => __( 'Search Testimonials', 'custom-testimonial-block' ),
				'not_found'             => __( 'No Testimonials found', 'custom-testimonial-block' ),
				'not_found_in_trash'    => __( 'No Testimonials found in trash', 'custom-testimonial-block' ),
				'parent_item_colon'     => __( 'Parent Testimonial:', 'custom-testimonial-block' ),
				'menu_name'             => __( 'Testimonials', 'custom-testimonial-block' ),
			],
			'public'                => true,
			'hierarchical'          => false,
			'show_ui'               => true,
			'show_in_nav_menus'     => true,
			'supports'              => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
			'has_archive'           => false,
			'rewrite'               => array( 'slug' => 'our-testimonials' ),
			'query_var'             => true,
			'menu_position'         => null,
			'menu_icon'             => 'dashicons-testimonial',
			'show_in_rest'          => true,
			'rest_base'             => 'ctb_testimonial',
			'rest_controller_class' => 'WP_REST_Posts_Controller'
		]
	);

}

add_action( 'init', 'ctb_register_testimonial_cpt' );

/**
 * Sets the post updated messages for the `ctb_testimonial` post type.
 *
 * @param  array $messages Post updated messages.
 * @return array Messages for the `ctb_testimonial` post type.
 */
function ctb_testimonial_updated_messages( $messages ) {
	global $post;

	$permalink = get_permalink( $post );

	$messages['ctb_testimonial'] = [
		0  => '', // Unused. Messages start at index 1.
		/* translators: %s: post permalink */
		1  => sprintf( __( 'Testimonial updated. <a target="_blank" href="%s">View Testimonial</a>', 'custom-testimonial-block' ), esc_url( $permalink ) ),
		2  => __( 'Custom field updated.', 'custom-testimonial-block' ),
		3  => __( 'Custom field deleted.', 'custom-testimonial-block' ),
		4  => __( 'Testimonial updated.', 'custom-testimonial-block' ),
		/* translators: %s: date and time of the revision */
		5  => isset( $_GET['revision'] ) ? sprintf( __( 'Testimonial restored to revision from %s', 'custom-testimonial-block' ), wp_post_revision_title( (int) $_GET['revision'], false ) ) : false, // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		/* translators: %s: post permalink */
		6  => sprintf( __( 'Testimonial published. <a href="%s">View Testimonial</a>', 'custom-testimonial-block' ), esc_url( $permalink ) ),
		7  => __( 'Testimonial saved.', 'custom-testimonial-block' ),
		/* translators: %s: post permalink */
		8  => sprintf( __( 'Testimonial submitted. <a target="_blank" href="%s">Preview Testimonial</a>', 'custom-testimonial-block' ), esc_url( add_query_arg( 'preview', 'true', $permalink ) ) ),
		/* translators: 1: Publish box date format, see https://secure.php.net/date 2: Post permalink */
		9  => sprintf( __( 'Testimonial scheduled for: <strong>%1$s</strong>. <a target="_blank" href="%2$s">Preview Testimonial</a>', 'custom-testimonial-block' ), date_i18n( __( 'M j, Y @ G:i', 'custom-testimonial-block' ), strtotime( $post->post_date ) ), esc_url( $permalink ) ),
		/* translators: %s: post permalink */
		10 => sprintf( __( 'Testimonial draft updated. <a target="_blank" href="%s">Preview Testimonial</a>', 'custom-testimonial-block' ), esc_url( add_query_arg( 'preview', 'true', $permalink ) ) ),
	];

	return $messages;
}

add_filter( 'post_updated_messages', 'ctb_testimonial_updated_messages' );

/**
 * Sets the bulk post updated messages for the `ctb_testimonial` post type.
 *
 * @param  array $bulk_messages Arrays of messages, each keyed by the corresponding post type. Messages are
 *                              keyed with 'updated', 'locked', 'deleted', 'trashed', and 'untrashed'.
 * @param  int[] $bulk_counts   Array of item counts for each message, used to build internationalized strings.
 * @return array Bulk messages for the `ctb_testimonial` post type.
 */
function ctb_testimonial_bulk_updated_messages( $bulk_messages, $bulk_counts ) {
	global $post;

	$bulk_messages['ctb_testimonial'] = [
		/* translators: %s: Number of Testimonials. */
		'updated'   => _n( '%s Testimonial updated.', '%s Testimonials updated.', $bulk_counts['updated'], 'custom-testimonial-block' ),
		'locked'    => ( 1 === $bulk_counts['locked'] ) ? __( '1 Testimonial not updated, somebody is editing it.', 'custom-testimonial-block' ) :
						/* translators: %s: Number of Testimonials. */
						_n( '%s Testimonial not updated, somebody is editing it.', '%s Testimonials not updated, somebody is editing them.', $bulk_counts['locked'], 'custom-testimonial-block' ),
		/* translators: %s: Number of Testimonials. */
		'deleted'   => _n( '%s Testimonial permanently deleted.', '%s Testimonials permanently deleted.', $bulk_counts['deleted'], 'custom-testimonial-block' ),
		/* translators: %s: Number of Testimonials. */
		'trashed'   => _n( '%s Testimonial moved to the Trash.', '%s Testimonials moved to the Trash.', $bulk_counts['trashed'], 'custom-testimonial-block' ),
		/* translators: %s: Number of Testimonials. */
		'untrashed' => _n( '%s Testimonial restored from the Trash.', '%s Testimonials restored from the Trash.', $bulk_counts['untrashed'], 'custom-testimonial-block' ),
	];

	return $bulk_messages;
}

add_filter( 'bulk_post_updated_messages', 'ctb_testimonial_bulk_updated_messages', 10, 2 );
