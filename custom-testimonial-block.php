<?php
/**
 * Plugin Name:       Custom Testimonial Block
 * Description:       Add client testimonials with rating, image/logo and display via shortcode, 						 or block. Includes carousel rotation, filtering.
 * Version:           0.1.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Author:            The WordPress Contributors
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       custom-testimonial-block
 *
 * @package CreateBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
/**
 * Registers the block using a `blocks-manifest.php` file, which improves the performance of block type registration.
 * Behind the scenes, it also registers all assets so they can be enqueued
 * through the block editor in the corresponding context.
 *
 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
 */
function create_custom_testimonial_block() {
	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` and registers the block type(s)
	 * based on the registered block metadata.
	 * Added in WordPress 6.8 to simplify the block metadata registration process added in WordPress 6.7.
	 *
	 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
	 */
	if ( function_exists( 'wp_register_block_types_from_metadata_collection' ) ) {
		wp_register_block_types_from_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
		return;
	}

	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` file.
	 * Added to WordPress 6.7 to improve the performance of block type registration.
	 *
	 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
	 */
	if ( function_exists( 'wp_register_block_metadata_collection' ) ) {
		wp_register_block_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
	}
	/**
	 * Registers the block type(s) in the `blocks-manifest.php` file.
	 *
	 * @see https://developer.wordpress.org/reference/functions/register_block_type/
	 */
	$manifest_data = require __DIR__ . '/build/blocks-manifest.php';
	foreach ( array_keys( $manifest_data ) as $block_type ) {
		register_block_type( __DIR__ . "/build/{$block_type}" );
	}
}
add_action( 'init', 'create_custom_testimonial_block' );

/**
 * Enqueue Slick Slider assets (CSS & JS) for the plugin.
 *
 * This function loads the Slick Slider CSS stylesheets and JavaScript file
 * required to display and initialize testimonial sliders or other carousel components.
 *
 * @since 0.1.0
 *
 * @return void
 */
function ctb_enqueue_slick_assets() {
    // CSS.
    wp_enqueue_style(
        'ctb-slick',
        plugin_dir_url( __FILE__ ) . 'assets/css/slick.css',
        array(),
        '1.8.1'
    );
    wp_enqueue_style(
        'ctb-slick-theme',
        plugin_dir_url( __FILE__ ) . 'assets/css/slick-theme.css',
        array(),
        '1.8.1'
    );

    // JS.
    wp_enqueue_script(
        'ctb-slick',
        plugin_dir_url( __FILE__ ) . 'assets/js/slick.min.js',
        array( 'jquery' ),
        '1.8.1',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'ctb_enqueue_slick_assets' );

/**
 * Register the Testimonials custom post type and its taxonomy.
 *
 * Registers a 'ctb_testimonial' custom post type with support for title, editor,
 * thumbnail, and excerpt. Also registers a hierarchical taxonomy
 * 'ctb_testimonial_category' for categorizing testimonials.
 *
 * @since 0.1.0
 *
 * @return void
 */
function ctb_register_testimonials_cpt() {
    $labels = array(
        'name'                  => __( 'Testimonials', 'custom-testimonial-block' ),
        'singular_name'         => __( 'Testimonial', 'custom-testimonial-block' ),
        'add_new'               => __( 'Add New', 'custom-testimonial-block' ),
        'add_new_item'          => __( 'Add New Testimonial', 'custom-testimonial-block' ),
        'edit_item'             => __( 'Edit Testimonial', 'custom-testimonial-block' ),
        'new_item'              => __( 'New Testimonial', 'custom-testimonial-block' ),
        'view_item'             => __( 'View Testimonial', 'custom-testimonial-block' ),
        'search_items'          => __( 'Search Testimonials', 'custom-testimonial-block' ),
        'not_found'             => __( 'No testimonials found', 'custom-testimonial-block' ),
        'not_found_in_trash'    => __( 'No testimonials found in Trash', 'custom-testimonial-block' ),
        'featured_image'        => __( 'Client profile image', 'custom-testimonial-block' ),
        'set_featured_image'    => __( 'Upload client profile image', 'custom-testimonial-block' ),
        'use_featured_image'    => __( 'Use as client profile', 'custom-testimonial-block' ),
        'remove_featured_image' => __( 'Remove client profile', 'custom-testimonial-block' ),
    );

    $args = array(
        'labels'       => $labels,
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-testimonial',
        'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'has_archive'  => false,
        'rewrite'      => array( 'slug' => 'our-testimonials' ),
    );

    register_post_type( 'ctb_testimonial', $args );

    register_taxonomy(
        'ctb_testimonial_category',
        'ctb_testimonial',
        array(
            'label'              => __( 'Categories', 'custom-testimonial-block' ),
            'rewrite'            => array( 'slug' => 'testimonial-category' ),
            'hierarchical'       => true,
            'show_in_rest'       => true,
            'show_admin_column'  => true,
            'publicly_queryable' => false,
        )
    );
}
add_action( 'init', 'ctb_register_testimonials_cpt' );

/**
 * Plugin activation callback.
 *
 * Registers the Testimonials custom post type and flushes rewrite rules.
 *
 * @since 0.1.0
 *
 * @return void
 */
function ctb_plugin_activate() {
    ctb_register_testimonials_cpt();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'ctb_plugin_activate' );

/**
 * Plugin deactivation callback.
 *
 * Flushes rewrite rules to remove custom post type rewrite rules
 * when the plugin is deactivated.
 *
 * @since 0.1.0
 *
 * @return void
 */
function ctb_plugin_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'ctb_plugin_deactivate' );

/**
 * Register custom meta boxes for the Testimonial post type.
 *
 * This function adds a meta box to the `ctb_testimonial` custom post type
 * in the WordPress admin editor screen. The meta box allows admins to enter
 * additional testimonial details.
 *
 * @since 0.1.0
 *
 * @return void
 */
function ctb_plugin_add_meta_boxes() {
        add_meta_box(
            'ctb_testimonial_meta',
            __( 'Testimonial Details', 'custom-testimonial-block' ),
            'ctb_plugin_render_meta_box',
            'ctb_testimonial',
            'normal',
            'high'
        );
}
add_action( 'add_meta_boxes', 'ctb_plugin_add_meta_boxes' );

/**
 * Render the Testimonial Details meta box.
 *
 * Outputs form fields for entering additional testimonial details
 * when editing a `ctb_testimonial` post type in the WordPress admin.
 *
 * Nonce field is also generated to secure form submission.
 *
 * @since 0.1.0
 *
 * @param object $post The current post object being edited.
 *
 * @return void
 */
function ctb_plugin_render_meta_box( $post ) {
    wp_nonce_field( 'ctb_testimonial_nonce', 'ctb_testimonial_nonce' );

    $rating     = get_post_meta( $post->ID, '_ctb_rating', true );
    $client_url = get_post_meta( $post->ID, '_ctb_client_url', true );

    if ( '' === $rating ) {
        $rating = 5;
    }
    ?>
    <p>
        <label for="ctb_rating"><?php esc_html_e( 'Rating (1-5)', 'custom-testimonial-block' ); ?></label>
        <select name="ctb_rating" id="ctb_rating">
            <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                <option value="<?php echo esc_attr( $i ); ?>" <?php selected( $rating, $i ); ?>><?php echo esc_html( $i ); ?></option>
            <?php endfor; ?>
        </select>
    </p>

    <p>
        <label for="ctb_client_url"><?php esc_html_e( 'Client website (optional)', 'custom-testimonial-block' ); ?></label><br />
        <input type="url" name="ctb_client_url" id="ctb_client_url" value="<?php echo esc_attr( $client_url ); ?>" style="width:100%;" />
    </p>
    <?php
}

/**
 * Save Testimonial Details meta box data.
 *
 * Validates and stores testimonial metadata when a `ctb_testimonial`
 * post is saved in the WordPress admin.
 *
 * @since 0.1.0
 *
 * @param int    $post_id The ID of the current post being saved.
 * @param object $post The post object being saved.
 *
 * @return void
 */
function ctb_store_meta( $post_id, $post ) {
    // Verify nonce.
    if ( ! isset( $_POST['ctb_testimonial_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['ctb_testimonial_nonce'] ), 'ctb_testimonial_nonce' ) ) {
        return;
    }

    // Autosave or revision.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( wp_is_post_revision( $post_id ) ) {
        return;
    }

    // Capability check.
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Rating.
    if ( isset( $_POST['ctb_rating'] ) ) {
        $rating = intval( wp_unslash( $_POST['ctb_rating'] ) );
        $rating = min( 5, max( 1, $rating ) );
        update_post_meta( $post_id, '_ctb_rating', $rating );
    }

    // Client URL.
    if ( isset( $_POST['ctb_client_url'] ) ) {
        $client_url = esc_url_raw( wp_unslash( $_POST['ctb_client_url'] ) );
        update_post_meta( $post_id, '_ctb_client_url', $client_url );
    }
}
add_action( 'save_post_ctb_testimonial', 'ctb_store_meta', 10, 2 );

/**
 * Limit allowed blocks for the Testimonial custom post type.
 *
 * This function restricts the block editor so that only specific blocks
 * can be used when editing posts of the `ctb_testimonial` post type.
 *
 * @since 0.1.0
 *
 * @param array|bool $allowed_blocks Allowed block types.
 * @param object     $editor_context The current editor context.
 *
 * @return array|bool Modified allowed block types.
 */
function ctb_limit_testimonial_blocks( $allowed_blocks, $editor_context ) {
    if ( ! empty( $editor_context->post ) && 'ctb_testimonial' === $editor_context->post->post_type ) {
        // Only allow the core Paragraph block.
        return array( 'core/paragraph' );
    }

    // For all other post types, return default.
    return $allowed_blocks;
}
add_filter( 'allowed_block_types_all', 'ctb_limit_testimonial_blocks', 10, 2 );

/**
 * Display testimonials in a carousel using a shortcode.
 *
 * This function handles the `[ctb_display_testimonials]` shortcode and outputs
 * a Slick Slider carousel of testimonials from the `ctb_testimonial` custom post type.
 *
 * Shortcode attributes:
 * - `count` (int)           : Number of testimonials to display (default: 3).
 * - `show_avatar` (string)  : Whether to show the client avatar (true/false, default: 'true').
 * - `show_url` (string)     : Whether to link the avatar to the client URL (true/false, default: 'true').
 * - `category` (string)     : Filter testimonials by category slug (default: '').
 * - `autoplay` (string)     : Enable autoplay for carousel (true/false, default: 'true').
 * - `autoplay_speed` (int)  : Autoplay interval in milliseconds (default: 3000).
 *
 * @since 0.1.0
 *
 * @param array $atts Shortcode attributes.
 *
 * @return string HTML output of testimonial carousel.
 */
function ctb_process_display_testimonials( $atts ) {
    $atts = shortcode_atts(
        array(
            'count'          => 3,
            'show_avatar'    => 'true',
            'show_url'       => 'true',
            'category'       => '',
            'autoplay'       => 'true',
            'autoplay_speed' => 3000,
        ),
        $atts,
        'ctb_display_testimonials'
    );

    $query_args = array(
        'post_type'      => 'ctb_testimonial',
        'posts_per_page' => absint( $atts['count'] ),
        'post_status'    => 'publish',
    );

    if ( ! empty( $atts['category'] ) ) {
        $query_args['tax_query'] = array(
            array(
                'taxonomy' => 'ctb_testimonial_category',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $atts['category'] ),
            ),
        );
    }

    $query = new WP_Query( $query_args );

    if ( ! $query->have_posts() ) {
        return '<p>' . esc_html__( 'No testimonials found.', 'custom-testimonial-block' ) . '</p>';
    }

    ob_start();
    $unique_id = uniqid( 'ctb-carousel-' );
    ?>
    <div class="ctb-testimonials-carousel" id="<?php echo esc_attr( $unique_id ); ?>">
        <?php
        while ( $query->have_posts() ) :
            $query->the_post();
            $rating     = (int) get_post_meta( get_the_ID(), '_ctb_rating', true );
            $client_url = get_post_meta( get_the_ID(), '_ctb_client_url', true );
            ?>
            <div class="ctb-testimonial-item">
                <?php if ( 'true' === $atts['show_avatar'] && has_post_thumbnail() ) : ?>
                    <div class="ctb-testimonial-avatar">
                        <?php if ( 'true' === $atts['show_url'] && $client_url ) : ?>
                            <a href="<?php echo esc_url( $client_url ); ?>" target="_blank" rel="noopener noreferrer"><?php the_post_thumbnail( 'thumbnail' ); ?></a>
                        <?php else : ?>
                            <?php the_post_thumbnail( 'thumbnail' ); ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="ctb-testimonial-content">
                    <h4 class="ctb-testimonial-name"><?php the_title(); ?></h4>
                    <div class="ctb-testimonial-text"><?php the_content(); ?></div>
                    <div class="ctb-testimonial-rating">
                        <?php echo wp_kses_post( ctb_get_stars_html( $rating ) ); ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <script>
    jQuery(document).ready(function($){
        $('#<?php echo esc_attr( $unique_id ); ?>').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: <?php echo $atts['autoplay'] === 'true' ? 'true' : 'false'; ?>,
            autoplaySpeed: <?php echo absint( $atts['autoplay_speed'] ); ?>,
            dots: true,
            arrows: true,
            adaptiveHeight: true,
        });
    });
    </script>
    <?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode( 'ctb_display_testimonials', 'ctb_process_display_testimonials' );

/**
 * Generate HTML for star rating display.
 *
 * Converts a numeric rating (1–5) into a visual star representation.
 * Full stars (★) are used for the rating value, and empty stars (☆)
 * fill the remainder up to 5 stars.
 *
 * @since 0.1.0
 *
 * @param int $rating Numeric rating value (1–5).
 *
 * @return string HTML markup containing star icons.
 */
function ctb_get_stars_html( $rating ) {
    $rating = min( 5, max( 1, intval( $rating ) ) );
    $html   = str_repeat( '★', $rating );
    $html  .= str_repeat( '☆', 5 - $rating );
    return '<span class="ctb-stars">' . $html . '</span>';
}
