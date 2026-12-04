<?php
/**
 * Site footer.
 *
 * @package Walnut Farm
 */

$walnut_nav     = walnut_farm_nav_items();
$walnut_phone   = walnut_farm_option( 'contact_phone', '(802) 555-0142' );
$walnut_email   = walnut_farm_option( 'contact_email', 'hello@walnuthollowfarm.com' );
$walnut_address = walnut_farm_option( 'farm_address', "Walnut Hollow Farm\n1440 Orchard Ridge Road\nHollow Valley, VT 05401" );
$walnut_hours   = walnut_farm_option( 'opening_hours', "Farm stand: Fri–Sun, 9am–5pm\nTours: by appointment" );
$walnut_insta   = walnut_farm_option( 'instagram_url', 'https://instagram.com/' );
?>
</div><!-- #content -->

<footer id="colophon" class="site-footer">
	<div class="wrap footer-cta" data-reveal>
		<div class="footer-cta__text">
			<h2><?php esc_html_e( 'Come and see the farm for yourself', 'walnut-farm' ); ?></h2>
			<p><?php esc_html_e( 'Pick your own in summer, meet the animals, and take home whatever is ripe at the stand.', 'walnut-farm' ); ?></p>
		</div>
		<div class="footer-cta__actions">
			<a class="btn" href="<?php echo esc_url( home_url( '/location/' ) ); ?>"><?php esc_html_e( 'Plan a visit', 'walnut-farm' ); ?></a>
			<a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'event' ) ); ?>"><?php esc_html_e( 'See events', 'walnut-farm' ); ?></a>
		</div>
	</div>

	<div class="wrap footer-grid">
		<div class="footer-brand">
			<span class="brand__mark" aria-hidden="true">
				<svg viewBox="0 0 32 32" role="img" focusable="false">
					<path d="M16 30V13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
					<path d="M16 15C16 8.5 10.5 4 3.5 4c0 6.5 5.5 11 12.5 11Z" fill="currentColor"/>
					<path d="M16 20c0-5.5 4.5-9.5 10.5-9.5 0 5.8-4.5 9.8-10.5 9.5Z" fill="currentColor" opacity=".65"/>
				</svg>
			</span>
			<p class="footer-brand__name"><?php bloginfo( 'name' ); ?></p>
			<p class="footer-brand__blurb"><?php esc_html_e( 'A four-generation family farm growing fruit, vegetables and pasture-raised livestock in the green hills of Vermont.', 'walnut-farm' ); ?></p>
			<a class="footer-social" href="<?php echo esc_url( $walnut_insta ); ?>" rel="noopener noreferrer" target="_blank">
				<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.9"/><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.9"/><circle cx="17.3" cy="6.7" r="1.25" fill="currentColor"/></svg>
				<?php esc_html_e( 'Follow on Instagram', 'walnut-farm' ); ?>
			</a>
		</div>

		<div class="footer-col">
			<h3 class="footer-col__title"><?php esc_html_e( 'Explore', 'walnut-farm' ); ?></h3>
			<ul class="footer-links">
				<?php foreach ( $walnut_nav as $walnut_item ) : ?>
					<li><a href="<?php echo esc_url( $walnut_item['url'] ); ?>"><?php echo esc_html( $walnut_item['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="footer-col">
			<h3 class="footer-col__title"><?php esc_html_e( 'Visit', 'walnut-farm' ); ?></h3>
			<address class="footer-col__address"><?php echo nl2br( esc_html( $walnut_address ) ); ?></address>
			<p class="footer-col__hours"><?php echo nl2br( esc_html( $walnut_hours ) ); ?></p>
		</div>

		<div class="footer-col">
			<h3 class="footer-col__title"><?php esc_html_e( 'Get in touch', 'walnut-farm' ); ?></h3>
			<p><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $walnut_phone ) ); ?>"><?php echo esc_html( $walnut_phone ); ?></a></p>
			<p><a href="mailto:<?php echo esc_attr( $walnut_email ); ?>"><?php echo esc_html( $walnut_email ); ?></a></p>
			<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
				<div class="footer-widgets"><?php dynamic_sidebar( 'footer-1' ); ?></div>
			<?php endif; ?>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="wrap footer-bottom__inner">
			<p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'walnut-farm' ); ?></p>
			<p class="footer-bottom__note"><?php esc_html_e( 'Grown, raised and cared for in Hollow Valley, Vermont.', 'walnut-farm' ); ?></p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
