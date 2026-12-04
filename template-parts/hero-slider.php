<?php
/**
 * Homepage hero slideshow.
 *
 * Slides come from the SCF "Farm Settings → Homepage Slideshow" repeater.
 *
 * @package Walnut Farm
 */

$walnut_slides = walnut_farm_get_hero_slides();

if ( empty( $walnut_slides ) ) {
	return;
}
?>
<section class="hero" data-hero aria-label="<?php esc_attr_e( 'Featured highlights', 'walnut-farm' ); ?>">
	<div class="hero__viewport">
		<?php foreach ( $walnut_slides as $walnut_i => $walnut_slide ) : ?>
			<?php
			$walnut_first = ( 0 === $walnut_i );
			$walnut_tag   = $walnut_first ? 'h1' : 'h2';
			$walnut_btn   = $walnut_slide['button'] ? $walnut_slide['button'] : __( 'Learn more', 'walnut-farm' );
			?>
			<div class="hero__slide<?php echo $walnut_first ? ' is-active' : ''; ?>" data-slide aria-hidden="<?php echo $walnut_first ? 'false' : 'true'; ?>">
				<div class="hero__media" style="background-image:url('<?php echo esc_url( $walnut_slide['image'] ); ?>');" role="img" aria-label="<?php echo esc_attr( $walnut_slide['headline'] ); ?>"></div>
				<span class="hero__scrim" aria-hidden="true"></span>
				<div class="wrap hero__content">
					<?php if ( ! empty( $walnut_slide['eyebrow'] ) ) : ?>
						<p class="hero__eyebrow" data-hero-anim><?php echo esc_html( $walnut_slide['eyebrow'] ); ?></p>
					<?php endif; ?>
					<<?php echo $walnut_tag; ?> class="hero__title" data-hero-anim><?php echo esc_html( $walnut_slide['headline'] ); ?></<?php echo $walnut_tag; ?>>
					<?php if ( ! empty( $walnut_slide['subtext'] ) ) : ?>
						<p class="hero__text" data-hero-anim><?php echo esc_html( $walnut_slide['subtext'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $walnut_slide['url'] ) ) : ?>
						<p class="hero__actions" data-hero-anim>
							<a class="btn" href="<?php echo esc_url( $walnut_slide['url'] ); ?>"><?php echo esc_html( $walnut_btn ); ?></a>
						</p>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( count( $walnut_slides ) > 1 ) : ?>
		<div class="wrap hero__controls">
			<button class="hero__arrow" type="button" data-hero-prev aria-label="<?php esc_attr_e( 'Previous slide', 'walnut-farm' ); ?>">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</button>
			<div class="hero__dots" role="tablist" aria-label="<?php esc_attr_e( 'Choose slide', 'walnut-farm' ); ?>">
				<?php foreach ( $walnut_slides as $walnut_i => $walnut_slide ) : ?>
					<button type="button" class="hero__dot<?php echo 0 === $walnut_i ? ' is-active' : ''; ?>" data-hero-dot="<?php echo (int) $walnut_i; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Slide %d', 'walnut-farm' ), $walnut_i + 1 ) ); ?>" aria-selected="<?php echo 0 === $walnut_i ? 'true' : 'false'; ?>"></button>
				<?php endforeach; ?>
			</div>
			<button class="hero__arrow" type="button" data-hero-next aria-label="<?php esc_attr_e( 'Next slide', 'walnut-farm' ); ?>">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</button>
		</div>
	<?php endif; ?>
</section>
