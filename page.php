<?php
/**
 * Default page template — banner, content and (when inside a section) sidebar.
 *
 * @package Walnut Farm
 */

get_header();

get_template_part( 'template-parts/page-banner' );

$walnut_has_sidebar = walnut_farm_has_section_sidebar();
?>
<div class="wrap layout<?php echo $walnut_has_sidebar ? ' layout--sidebar' : ''; ?>">
	<main id="main" class="layout__main">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'entry' ); ?>>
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
			</article>
			<?php
		endwhile;
		?>
	</main>

	<?php if ( $walnut_has_sidebar ) : ?>
		<div class="layout__aside">
			<?php get_template_part( 'template-parts/page-sidebar' ); ?>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
