<?php
/**
 * Single news post.
 *
 * @package Walnut Farm
 */

get_header();

get_template_part( 'template-parts/page-banner' );
?>
<div class="wrap layout layout--sidebar">
	<main id="main" class="layout__main">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'entry entry--post' ); ?>>
				<p class="entry__meta">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
					<span aria-hidden="true">·</span>
					<span><?php echo esc_html( get_the_author() ); ?></span>
					<span aria-hidden="true">·</span>
					<span><?php printf( esc_html__( '%d min read', 'walnut-farm' ), walnut_farm_reading_time() ); ?></span>
				</p>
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

				<?php if ( get_the_tags() ) : ?>
					<footer class="entry__footer">
						<p class="entry__tags"><?php the_tags( '<span>' . esc_html__( 'Tagged', 'walnut-farm' ) . '</span> ', ' ', '' ); ?></p>
					</footer>
				<?php endif; ?>
			</article>
			<?php
		endwhile;
		?>
	</main>

	<div class="layout__aside">
		<?php get_template_part( 'template-parts/page-sidebar' ); ?>
	</div>
</div>

<?php
get_footer();
