<?php
/**
 * Blog index ("News") and ultimate fallback template.
 *
 * @package Walnut Farm
 */

get_header();

get_template_part( 'template-parts/page-banner' );
?>
<div class="wrap layout">
	<main id="main" class="layout__main">
		<p class="archive-lede"><?php esc_html_e( 'Notes from the farm — what is in season, what the animals are up to, and the small things worth slowing down for.', 'walnut-farm' ); ?></p>

		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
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
							<h2 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
							<span class="card__more"><?php esc_html_e( 'Read the story', 'walnut-farm' ); ?>
								<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
							</span>
						</div>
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
				<h2><?php esc_html_e( 'Nothing here yet', 'walnut-farm' ); ?></h2>
				<p><?php esc_html_e( 'Check back soon for the first stories from the farm.', 'walnut-farm' ); ?></p>
			</div>
		<?php endif; ?>
	</main>
</div>

<?php
get_footer();
