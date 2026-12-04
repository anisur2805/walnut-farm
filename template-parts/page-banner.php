<?php
/**
 * Interior page banner with breadcrumbs.
 *
 * Uses the page's SCF banner image, falling back to its featured image and
 * then to a shared default farm photo.
 *
 * @package Walnut Farm
 */

$walnut_banner = walnut_farm_banner_data();

if ( empty( $walnut_banner['url'] ) ) {
	return;
}
?>
<header class="page-banner">
	<div class="page-banner__media" style="background-image:url('<?php echo esc_url( $walnut_banner['url'] ); ?>');" role="img" aria-label="<?php echo esc_attr( $walnut_banner['heading'] ); ?>"></div>
	<span class="page-banner__scrim" aria-hidden="true"></span>
	<div class="wrap page-banner__content">
		<?php walnut_farm_breadcrumbs(); ?>
		<?php if ( ! empty( $walnut_banner['heading'] ) ) : ?>
			<h1 class="page-banner__title" data-banner-title><?php echo esc_html( $walnut_banner['heading'] ); ?></h1>
		<?php endif; ?>
		<?php if ( ! empty( $walnut_banner['subheading'] ) ) : ?>
			<p class="page-banner__sub"><?php echo esc_html( $walnut_banner['subheading'] ); ?></p>
		<?php endif; ?>
	</div>
</header>
