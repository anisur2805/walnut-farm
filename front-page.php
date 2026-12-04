<?php
/**
 * Front page: hero slideshow, two-column news/events, and a calm feature band.
 *
 * @package Walnut Farm
 */

get_header();

get_template_part( 'template-parts/hero-slider' );

$walnut_news_page   = walnut_farm_posts_page();
$walnut_news_url    = $walnut_news_page ? get_permalink( $walnut_news_page ) : home_url( '/news/' );
$walnut_events_url  = get_post_type_archive_link( 'event' );
?>

<main id="main" class="site-main">

	<section class="wrap intro" data-reveal>
		<p class="eyebrow"><?php esc_html_e( 'Welcome to Walnut Hollow Farm', 'walnut-farm' ); ?></p>
		<h2 class="intro__lede"><?php esc_html_e( 'Four generations of growing good food, slowly and honestly.', 'walnut-farm' ); ?></h2>
		<div class="intro__cols">
			<p><?php esc_html_e( 'We are a small family farm in the hills of Hollow Valley, raising pasture-fed livestock and tending old apple orchards alongside rows of vegetables. Nothing here is rushed — the seasons set the pace.', 'walnut-farm' ); ?></p>
			<p><?php esc_html_e( 'Visitors are always welcome. Wander the fields, meet the animals, and take home whatever is ripe at the stand. Bring the family, stay for the afternoon.', 'walnut-farm' ); ?></p>
		</div>
		<ul class="intro__stats">
			<li><span class="intro__num" data-count="214">214</span><span class="intro__label"><?php esc_html_e( 'acres under care', 'walnut-farm' ); ?></span></li>
			<li><span class="intro__num" data-count="38">38</span><span class="intro__label"><?php esc_html_e( 'varieties grown', 'walnut-farm' ); ?></span></li>
			<li><span class="intro__num" data-count="4">4</span><span class="intro__label"><?php esc_html_e( 'generations strong', 'walnut-farm' ); ?></span></li>
		</ul>
	</section>

	<section class="wrap front-grid">
		<div class="front-col front-col--posts" data-reveal>
			<header class="section-head">
				<p class="eyebrow"><?php esc_html_e( 'From the field', 'walnut-farm' ); ?></p>
				<h2 class="section-head__title"><?php esc_html_e( 'Latest News', 'walnut-farm' ); ?></h2>
				<a class="section-head__link" href="<?php echo esc_url( $walnut_news_url ); ?>"><?php esc_html_e( 'All news', 'walnut-farm' ); ?></a>
			</header>
			<?php get_template_part( 'template-parts/latest-posts', null, array( 'count' => 3 ) ); ?>
		</div>

		<div class="front-col front-col--events" data-reveal>
			<header class="section-head">
				<p class="eyebrow"><?php esc_html_e( 'Come along', 'walnut-farm' ); ?></p>
				<h2 class="section-head__title"><?php esc_html_e( 'Upcoming Events', 'walnut-farm' ); ?></h2>
				<a class="section-head__link" href="<?php echo esc_url( $walnut_events_url ); ?>"><?php esc_html_e( 'All events', 'walnut-farm' ); ?></a>
			</header>
			<?php get_template_part( 'template-parts/upcoming-events', null, array( 'count' => 3 ) ); ?>
		</div>
	</section>

	<section class="peace-band" data-three-band aria-label="<?php esc_attr_e( 'A calmer pace', 'walnut-farm' ); ?>">
		<canvas class="peace-band__canvas" data-three-canvas aria-hidden="true"></canvas>
		<div class="wrap peace-band__content" data-reveal>
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'A slower pace', 'walnut-farm' ); ?></p>
			<h2><?php esc_html_e( 'Peace, quiet, and a horizon of green', 'walnut-farm' ); ?></h2>
			<p><?php esc_html_e( 'Long views, soft mornings and the low hum of the pasture. This is the part of the valley we love most — and we think you will too.', 'walnut-farm' ); ?></p>
			<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'More about the farm', 'walnut-farm' ); ?></a>
		</div>
	</section>

	<section class="wrap farm-life" data-reveal>
		<header class="section-head section-head--center">
			<p class="eyebrow"><?php esc_html_e( 'Life on the farm', 'walnut-farm' ); ?></p>
			<h2 class="section-head__title"><?php esc_html_e( 'Every day looks a little different', 'walnut-farm' ); ?></h2>
		</header>
		<div class="farm-life__grid">
			<?php
			$walnut_tiles = array(
				array( 'hens-fence.jpg', __( 'The flock', 'walnut-farm' ), __( 'Free-ranging hens', 'walnut-farm' ) ),
				array( 'cows-barn.jpg', __( 'The herd', 'walnut-farm' ), __( 'Pasture-raised cattle', 'walnut-farm' ) ),
				array( 'tractor-field.jpg', __( 'The fields', 'walnut-farm' ), __( 'Working the land', 'walnut-farm' ) ),
				array( 'veg-stand.jpg', __( 'The stand', 'walnut-farm' ), __( 'Fresh-picked daily', 'walnut-farm' ) ),
			);
			foreach ( $walnut_tiles as $walnut_tile ) :
				?>
				<figure class="farm-life__item">
					<img src="<?php echo esc_url( WALNUT_FARM_URI . '/assets/images/' . $walnut_tile[0] ); ?>" alt="<?php echo esc_attr( $walnut_tile[2] ); ?>" loading="lazy">
					<figcaption>
						<span class="farm-life__label"><?php echo esc_html( $walnut_tile[1] ); ?></span>
						<span class="farm-life__sub"><?php echo esc_html( $walnut_tile[2] ); ?></span>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="wrap visit-split" data-reveal>
		<div class="visit-split__media">
			<img src="<?php echo esc_url( WALNUT_FARM_URI . '/assets/images/farmers-doorway.jpg' ); ?>" alt="<?php esc_attr_e( 'Farmers standing in the barn doorway', 'walnut-farm' ); ?>" loading="lazy">
		</div>
		<div class="visit-split__body">
			<p class="eyebrow"><?php esc_html_e( 'Plan your visit', 'walnut-farm' ); ?></p>
			<h2><?php esc_html_e( 'The gate is open — come see us', 'walnut-farm' ); ?></h2>
			<p><?php esc_html_e( 'Find us at the end of Orchard Ridge Road. The farm stand is open Friday through Sunday; guided tours run most weekends through the season.', 'walnut-farm' ); ?></p>
			<ul class="visit-split__list">
				<li><strong><?php esc_html_e( 'Where', 'walnut-farm' ); ?></strong> <?php esc_html_e( '1440 Orchard Ridge Road, Hollow Valley, VT', 'walnut-farm' ); ?></li>
				<li><strong><?php esc_html_e( 'Hours', 'walnut-farm' ); ?></strong> <?php esc_html_e( 'Fri–Sun, 9am–5pm', 'walnut-farm' ); ?></li>
				<li><strong><?php esc_html_e( 'Tours', 'walnut-farm' ); ?></strong> <?php esc_html_e( 'By appointment', 'walnut-farm' ); ?></li>
			</ul>
			<a class="btn" href="<?php echo esc_url( home_url( '/location/' ) ); ?>"><?php esc_html_e( 'Directions & hours', 'walnut-farm' ); ?></a>
		</div>
	</section>

</main>

<?php
get_footer();
