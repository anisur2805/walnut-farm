<?php
/**
 * Latest news posts (homepage + elsewhere).
 *
 * @package Walnut Farm
 */

$walnut_count = isset( $args['count'] ) ? (int) $args['count'] : 3;
$walnut_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => $walnut_count,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
	)
);

if ( $walnut_posts->have_posts() ) :
	?>
	<div class="post-grid">
		<?php
		while ( $walnut_posts->have_posts() ) :
			$walnut_posts->the_post();
			?>
			<article <?php post_class( 'card card--post' ); ?>>
				<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
					<?php walnut_farm_card_thumbnail( 'walnut-card', 'tractor-field.jpg' ); ?>
				</a>
				<div class="card__body">
					<p class="card__meta">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
						<span aria-hidden="true">·</span>
						<span><?php printf( esc_html__( '%d min read', 'walnut-farm' ), walnut_farm_reading_time() ); ?></span>
					</p>
					<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<p class="card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
					<span class="card__more"><?php esc_html_e( 'Read the story', 'walnut-farm' ); ?>
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</span>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
	<?php
endif;
wp_reset_postdata();
