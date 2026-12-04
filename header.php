<?php
/**
 * Site header — hard-coded primary navigation (per brief).
 *
 * @package Walnut Farm
 */

$walnut_nav        = walnut_farm_nav_items();
$walnut_phone      = walnut_farm_option( 'contact_phone', '(802) 555-0142' );
$walnut_email      = walnut_farm_option( 'contact_email', 'hello@walnuthollowfarm.com' );
$walnut_hours_raw  = walnut_farm_option( 'opening_hours', "Farm stand: Fri–Sun, 9am–5pm" );
$walnut_hours_line = trim( strtok( (string) $walnut_hours_raw, "\n" ) );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#243026">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'walnut-farm' ); ?></a>

<header id="masthead" class="site-header" data-header>
	<div class="header-bar">
		<div class="wrap header-bar__inner">
			<span class="header-bar__note">
				<span class="dot" aria-hidden="true"></span>
				<?php echo esc_html( $walnut_hours_line ); ?>
			</span>
			<span class="header-bar__contact">
				<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $walnut_phone ) ); ?>"><?php echo esc_html( $walnut_phone ); ?></a>
				<span class="header-bar__sep" aria-hidden="true">·</span>
				<a href="mailto:<?php echo esc_attr( $walnut_email ); ?>"><?php echo esc_html( $walnut_email ); ?></a>
			</span>
		</div>
	</div>

	<div class="header-main">
		<div class="wrap header-main__inner">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<span class="brand__mark" aria-hidden="true">
					<svg viewBox="0 0 32 32" role="img" focusable="false">
						<path d="M16 30V13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
						<path d="M16 15C16 8.5 10.5 4 3.5 4c0 6.5 5.5 11 12.5 11Z" fill="currentColor"/>
						<path d="M16 20c0-5.5 4.5-9.5 10.5-9.5 0 5.8-4.5 9.8-10.5 9.5Z" fill="currentColor" opacity=".65"/>
					</svg>
				</span>
				<span class="brand__text">
					<span class="brand__name"><?php bloginfo( 'name' ); ?></span>
					<span class="brand__tag"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></span>
				</span>
			</a>

			<nav id="primary-nav" class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'walnut-farm' ); ?>">
				<button class="nav-close" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'walnut-farm' ); ?>">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
					<span><?php esc_html_e( 'Close', 'walnut-farm' ); ?></span>
				</button>
				<ul>
					<?php foreach ( $walnut_nav as $walnut_item ) : ?>
						<li class="<?php echo walnut_farm_is_nav_active( $walnut_item ) ? 'is-active' : ''; ?>">
							<a href="<?php echo esc_url( $walnut_item['url'] ); ?>"<?php echo walnut_farm_is_nav_active( $walnut_item ) ? ' aria-current="page"' : ''; ?>>
								<?php echo esc_html( $walnut_item['label'] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<a class="btn btn--small header-cta" href="<?php echo esc_url( home_url( '/location/' ) ); ?>">
				<?php esc_html_e( 'Plan a visit', 'walnut-farm' ); ?>
			</a>

			<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">
				<span class="nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
				<span class="nav-toggle__label"><?php esc_html_e( 'Menu', 'walnut-farm' ); ?></span>
			</button>
		</div>
	</div>
</header>

<div id="content" class="site-content-wrap">
