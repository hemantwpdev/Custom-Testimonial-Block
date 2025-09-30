<?php
/**
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */

// Query testimonials.
	$query_args = array(
		'post_type'      => 'ctb_testimonial',
		'posts_per_page' => absint( $attributes['count'] ),
		'post_status'    => 'publish',
	);

	if ( ! empty( $attributes['category'] ) ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'ctb_testimonial_category',
				'field'    => 'slug',
				'terms'    => sanitize_text_field( $attributes['category'] ),
			),
		);
	}

	$query = new WP_Query( $query_args );

	if ( ! $query->have_posts() ) {
		echo '<p>' . esc_html__( 'No testimonials found.', 'custom-testimonial-block' ) . '</p>';
	} else {
		// Start output.
		$unique_id = uniqid( 'ctb-carousel-' );
		?>
			<div class="ctb-testimonials-carousel" id="<?php echo esc_attr( $unique_id ); ?>" <?php echo get_block_wrapper_attributes(); ?>>
				<?php
				while ( $query->have_posts() ) :
					$query->the_post();
					$rating     = (int) get_post_meta( get_the_ID(), '_ctb_rating', true );
					$client_url = get_post_meta( get_the_ID(), '_ctb_client_url', true );
					?>
					<div class="ctb-testimonial-item">
						<?php if ( true === $attributes['show_avatar'] && has_post_thumbnail() ) : ?>
							<div class="ctb-testimonial-avatar">
								<?php if ( true === $attributes['attach_client_website_url'] && $client_url ) : ?>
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
					autoplay: <?php echo $attributes['autoplay'] === true ? 'true' : 'false'; ?>,
					autoplaySpeed: <?php echo absint( $attributes['autoplay_speed'] ); ?>,
					dots: true,
					arrows: true,
					adaptiveHeight: true,
				});
			});
			</script>
		<?php
	}
