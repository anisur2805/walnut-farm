<?php
/**
 * Interior sidebar: section navigation (children / siblings) + a visit CTA.
 *
 * @package Walnut Farm
 */

$walnut_section = walnut_farm_section_pages();
$walnut_has_nav = ! empty( $walnut_section['section'] ) && ( ! empty( $walnut_section['items'] ) || ! empty( $walnut_section['parent'] ) );
?>
<aside class="section-sidebar" aria-label="<?php esc_attr_e( 'Section', 'walnut-farm' ); ?>">
	<?php if ( $walnut_has_nav ) : ?>
		<nav class="section-nav">
			<p class="section-nav__eyebrow"><?php esc_html_e( 'In this section', 'walnut-farm' ); ?></p>
			<a class="section-nav__title" href="<?php echo esc_url( get_permalink( $walnut_section['section'] ) ); ?>">
				<?php echo esc_html( get_the_title( $walnut_section['section'] ) ); ?>
			</a>
			<?php if ( ! empty( $walnut_section['items'] ) ) : ?>
				<ul class="section-nav__list">
					<?php foreach ( $walnut_section['items'] as $walnut_page ) : ?>
						<li class="<?php echo (int) $walnut_page->ID === (int) $walnut_section['current'] ? 'is-current' : ''; ?>">
							<a href="<?php echo esc_url( get_permalink( $walnut_page ) ); ?>">
								<?php echo esc_html( get_the_title( $walnut_page ) ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</nav>
	<?php elseif ( is_singular( 'post' ) ) : ?>
		<?php
		$walnut_recent = new WP_Query(
			array(
				'post_type'      => 'post',
				'posts_per_page' => 4,
				'post__not_in'   => array( get_queried_object_id() ),
				'post_status'    => 'publish',
			)
		);
		if ( $walnut_recent->have_posts() ) :
			?>
			<nav class="section-nav">
				<p class="section-nav__eyebrow"><?php esc_html_e( 'More farm news', 'walnut-farm' ); ?></p>
				<ul class="section-nav__list section-nav__list--plain">
					<?php
					while ( $walnut_recent->have_posts() ) :
						$walnut_recent->the_post();
						?>
						<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
					<?php endwhile; ?>
				</ul>
			</nav>
			<?php
		endif;
		wp_reset_postdata();
		?>
	<?php elseif ( is_singular( 'event' ) ) : ?>
		<?php
		$walnut_more = new WP_Query(
			array(
				'post_type'      => 'event',
				'posts_per_page' => 4,
				'post__not_in'   => array( get_queried_object_id() ),
				'meta_key'       => 'event_start_date',
				'orderby'        => 'meta_value',
				'order'          => 'ASC',
			)
		);
		if ( $walnut_more->have_posts() ) :
			?>
			<nav class="section-nav">
				<p class="section-nav__eyebrow"><?php esc_html_e( 'Other events', 'walnut-farm' ); ?></p>
				<ul class="section-nav__list section-nav__list--plain">
					<?php
					while ( $walnut_more->have_posts() ) :
						$walnut_more->the_post();
						?>
						<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a><span class="section-nav__date"><?php echo esc_html( walnut_farm_event_date_label() ); ?></span></li>
					<?php endwhile; ?>
				</ul>
			</nav>
			<?php
		endif;
		wp_reset_postdata();
		?>
	<?php endif; ?>

	<div class="sidebar-card">
		<div class="sidebar-card__icon" aria-hidden="true">
			<svg viewBox="0 0 24 24"><path d="M12 21s7-6.3 7-11a7 7 0 1 0-14 0c0 4.7 7 11 7 11Z" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="10" r="2.4" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
		</div>
		<h3><?php esc_html_e( 'Plan your visit', 'walnut-farm' ); ?></h3>
		<p><?php esc_html_e( 'The farm stand is open Friday to Sunday. Come walk the fields and say hello to the animals.', 'walnut-farm' ); ?></p>
		<a class="btn btn--small" href="<?php echo esc_url( home_url( '/location/' ) ); ?>"><?php esc_html_e( 'Directions & hours', 'walnut-farm' ); ?></a>
	</div>
</aside>
