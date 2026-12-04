<?php
/**
 * Upcoming events list (homepage + elsewhere).
 *
 * @package Walnut Farm
 */

$walnut_count = isset( $args['count'] ) ? (int) $args['count'] : 3;
$walnut_today = current_time( 'Y-m-d' );

$walnut_events = new WP_Query(
	array(
		'post_type'      => 'event',
		'posts_per_page' => $walnut_count,
		'post_status'    => 'publish',
		'meta_key'       => 'event_start_date',
		'orderby'        => 'meta_value',
		'order'          => 'ASC',
		'meta_query'     => array(
			array(
				'key'     => 'event_start_date',
				'value'   => $walnut_today,
				'compare' => '>=',
				'type'    => 'DATE',
			),
		),
	)
);

if ( $walnut_events->have_posts() ) :
	?>
	<div class="event-list">
		<?php
		while ( $walnut_events->have_posts() ) :
			$walnut_events->the_post();
			$walnut_ts   = walnut_farm_event_timestamp();
			$walnut_time = walnut_farm_event_time_label();
			$walnut_loc  = walnut_farm_event_field( 'event_location' );
			?>
			<article <?php post_class( 'event-card' ); ?>>
				<a class="event-card__date" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
					<span class="event-card__month"><?php echo esc_html( $walnut_ts ? date_i18n( 'M', $walnut_ts ) : '' ); ?></span>
					<span class="event-card__day"><?php echo esc_html( $walnut_ts ? date_i18n( 'j', $walnut_ts ) : '' ); ?></span>
				</a>
				<div class="event-card__body">
					<p class="event-card__meta">
						<span><?php echo esc_html( walnut_farm_event_date_label() ); ?></span>
						<?php if ( $walnut_time ) : ?>
							<span aria-hidden="true">·</span><span><?php echo esc_html( $walnut_time ); ?></span>
						<?php endif; ?>
					</p>
					<h3 class="event-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<?php if ( has_excerpt() ) : ?>
						<p class="event-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
					<?php endif; ?>
					<?php if ( $walnut_loc ) : ?>
						<p class="event-card__place">
							<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.3 7-11a7 7 0 1 0-14 0c0 4.7 7 11 7 11Z" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="10" r="2.4" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
							<?php echo esc_html( $walnut_loc ); ?>
						</p>
					<?php endif; ?>
				</div>
				<span class="event-card__arrow" aria-hidden="true">
					<svg viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</span>
			</article>
		<?php endwhile; ?>
	</div>
	<?php
else :
	?>
	<p class="empty-note"><?php esc_html_e( 'No events are scheduled just now — check back soon, or come by the farm stand any weekend.', 'walnut-farm' ); ?></p>
	<?php
endif;
wp_reset_postdata();
