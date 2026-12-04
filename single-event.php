<?php
/**
 * Single event.
 *
 * @package Walnut Farm
 */

get_header();

get_template_part( 'template-parts/page-banner' );

while ( have_posts() ) :
	the_post();

	$walnut_date  = walnut_farm_event_date_label();
	$walnut_time  = walnut_farm_event_time_label();
	$walnut_place = walnut_farm_event_field( 'event_location' );
	$walnut_addr  = walnut_farm_event_field( 'event_address' );
	$walnut_cost  = walnut_farm_event_field( 'event_cost' );
	$walnut_cta_l = walnut_farm_event_field( 'event_cta_label' );
	$walnut_cta_u = walnut_farm_event_field( 'event_cta_url' );
	?>
	<div class="wrap layout layout--sidebar">
		<main id="main" class="layout__main">
			<article <?php post_class( 'entry entry--event' ); ?>>
				<?php if ( $walnut_date || $walnut_time || $walnut_place || $walnut_cost ) : ?>
					<ul class="event-facts" data-reveal>
						<?php if ( $walnut_date ) : ?>
							<li class="event-facts__item">
								<span class="event-facts__icon" aria-hidden="true">
									<svg viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M3.5 9.5h17M8 3v4M16 3v4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
								</span>
								<span class="event-facts__body">
									<span class="event-facts__label"><?php esc_html_e( 'When', 'walnut-farm' ); ?></span>
									<span class="event-facts__value"><?php echo esc_html( $walnut_date ); ?><?php echo $walnut_time ? ' · ' . esc_html( $walnut_time ) : ''; ?></span>
								</span>
							</li>
						<?php endif; ?>
						<?php if ( $walnut_place || $walnut_addr ) : ?>
							<li class="event-facts__item">
								<span class="event-facts__icon" aria-hidden="true">
									<svg viewBox="0 0 24 24"><path d="M12 21s7-6.3 7-11a7 7 0 1 0-14 0c0 4.7 7 11 7 11Z" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="10" r="2.4" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
								</span>
								<span class="event-facts__body">
									<span class="event-facts__label"><?php esc_html_e( 'Where', 'walnut-farm' ); ?></span>
									<span class="event-facts__value"><?php echo esc_html( $walnut_place ); ?><?php echo ( $walnut_place && $walnut_addr ) ? '<br>' : ''; ?><?php echo $walnut_addr ? esc_html( $walnut_addr ) : ''; ?></span>
								</span>
							</li>
						<?php endif; ?>
						<?php if ( $walnut_cost ) : ?>
							<li class="event-facts__item">
								<span class="event-facts__icon" aria-hidden="true">
									<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 7.5v9M9.6 10h4a1.6 1.6 0 0 1 0 3.2h-3a1.6 1.6 0 0 0 0 3.2h4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
								</span>
								<span class="event-facts__body">
									<span class="event-facts__label"><?php esc_html_e( 'Admission', 'walnut-farm' ); ?></span>
									<span class="event-facts__value"><?php echo esc_html( $walnut_cost ); ?></span>
								</span>
							</li>
						<?php endif; ?>
					</ul>
				<?php endif; ?>

				<div class="prose" data-reveal>
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'walnut-farm' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<?php if ( $walnut_cta_u ) : ?>
					<p class="entry__actions">
						<a class="btn" href="<?php echo esc_url( $walnut_cta_u ); ?>"><?php echo esc_html( $walnut_cta_l ? $walnut_cta_l : __( 'Register interest', 'walnut-farm' ) ); ?></a>
					</p>
				<?php else : ?>
					<p class="entry__actions">
						<a class="btn" href="<?php echo esc_url( home_url( '/location/' ) ); ?>"><?php esc_html_e( 'Plan your visit', 'walnut-farm' ); ?></a>
					</p>
				<?php endif; ?>
			</article>
		</main>

		<div class="layout__aside">
			<?php get_template_part( 'template-parts/page-sidebar' ); ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
