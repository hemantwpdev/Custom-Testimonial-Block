<?php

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
        plugin_dir_url( __DIR__ ) . 'assets/css/slick.css',
        array(),
        '1.8.1'
    );
    wp_enqueue_style(
        'ctb-slick-theme',
        plugin_dir_url( __DIR__ ) . 'assets/css/slick-theme.css',
        array(),
        '1.8.1'
    );

    // JS.
    wp_enqueue_script(
        'ctb-slick',
        plugin_dir_url( __DIR__ ) . 'assets/js/slick.min.js',
        array( 'jquery' ),
        '1.8.1',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'ctb_enqueue_slick_assets' );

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
