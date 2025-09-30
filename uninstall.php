<?php

/**
 * Fired when the plugin is uninstalled.
 *
 * @link       https://https://wordpress.org/
 * @since      0.1.0
 *
 * @package    CreateBlock
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Get all books.
$books = get_posts(
	array(
		'post_type'      => 'ctb_testimonial',
		'posts_per_page' => -1,
	)
);

// Loop through each book and delete it.
foreach ( $books as $book ) {
	wp_delete_post( $book->ID, true ); // Set to true to bypass trash.
}

// Get all taxonomies associated with the custom post type.
$book_taxonomies = array( 'ctb_testimonial_category' );

// Loop through each taxonomy and delete its terms.
foreach ( $book_taxonomies as $book_taxonomy ) {
	$book_terms = get_terms(
		array(
			'taxonomy'   => $book_taxonomy,
			'hide_empty' => false,
		)
	);

	// Loop through each term and delete it.
	foreach ( $book_terms as $book_term ) {
		wp_delete_term( $book_term->term_id, $book_taxonomy );
	}
}

unregister_post_type( 'ctb_testimonial' );
