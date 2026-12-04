<?php
/**
 * Events archive.
 *
 * @package Walnut Farm
 */

get_header();

get_template_part( 'template-parts/page-banner' );

$walnut_today = current_time( 'Ymd' );
?>
<div class="wrap layout">
	<main id="main" class="layout__main">
		<p class="archive-lede"><?php esc_html_e( 'Guided tours, pick-your-own weekends, markets and family days — everything happening around the farm this season.', 'walnut-farm' ); ?></p>

		<?php if ( have_posts() ) : ?>
			<div class="event-list event-list--archive">
				<?php
				while ( have_posts() ) :
					the_post();
					$walnut_ts    = walnut_farm_event_timestamp();
					$walnut_time  = walnut_farm_event_time_label();
					$walnut_loc   = walnut_farm_event_field( 'event_location' );
					$walnut_past  = $walnut_ts && $walnut_ts < strtotime( 'today' );
					?>
					<article <?php post_class( 'event-card' . ( $walnut_past ? ' event-card--past' : '' ) ); ?>>
						<a class="event-card__date" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<span class="event-card__month"><?php echo esc_html( $walnut_ts ? date_i18n( 'M', $walnut_ts ) : '' ); ?></span>
							<span class="event-card__day"><?php echo esc_html( $walnut_ts ? date_i18n( 'j', $walnut_ts ) : '' ); ?></span>
						</a>
						<div class="event-card__body">
							<p class="event-card__meta">
								<span><?php echo esc_html( walnut_farm_event_date_label() ); ?></span>
								<?php if ( $walnut_past ) : ?>
									<span class="tag tag--muted"><?php esc_html_e( 'Past', 'walnut-farm' ); ?></span>
								<?php endif; ?>
							</p>
							<h2 class="event-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php if ( has_excerpt() ) : ?>
								<p class="event-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
							<?php endif; ?>
							<?php if ( $walnut_loc || $walnut_time ) : ?>
								<p class="event-card__place">
									<?php echo esc_html( trim( $walnut_time . ( $walnut_time && $walnut_loc ? ' · ' : '' ) . $walnut_loc ) ); ?>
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
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => esc_html__( 'Previous', 'walnut-farm' ),
					'next_text' => esc_html__( 'Next', 'walnut-farm' ),
				)
			);
			?>
		<?php else : ?>
			<div class="empty-note">
				<h2><?php esc_html_e( 'No events scheduled', 'walnut-farm' ); ?></h2>
				<p><?php esc_html_e( 'Nothing is on the calendar just now. The farm stand is open most weekends — come by and say hello.', 'walnut-farm' ); ?></p>
			</div>
		<?php endif; ?>
	</main>
</div>

<?php
get_footer();
