<?php
/**
 * Front-end assets.
 *
 * @package Walnut Farm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cache-busting version string for a theme asset.
 *
 * @param string $relative Path relative to the theme root.
 * @return string
 */
function walnut_farm_asset_version( $relative ) {
	$path = WALNUT_FARM_DIR . '/' . ltrim( $relative, '/' );
	return file_exists( $path ) ? (string) filemtime( $path ) : WALNUT_FARM_VERSION;
}

/**
 * Enqueue styles and scripts.
 */
function walnut_farm_enqueue_assets() {
	// Web fonts (graceful fallback to system stacks if offline).
	wp_enqueue_style(
		'walnut-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'walnut-style',
		get_stylesheet_uri(),
		array(),
		walnut_farm_asset_version( 'style.css' )
	);

	// Vendor libraries, self-hosted so the site works offline.
	wp_enqueue_script(
		'gsap',
		WALNUT_FARM_URI . '/assets/vendor/gsap.min.js',
		array(),
		'3.12.5',
		true
	);
	wp_enqueue_script(
		'scrolltrigger',
		WALNUT_FARM_URI . '/assets/vendor/ScrollTrigger.min.js',
		array( 'gsap' ),
		'3.12.5',
		true
	);

	wp_enqueue_script(
		'walnut-main',
		WALNUT_FARM_URI . '/assets/js/main.js',
		array( 'gsap', 'scrolltrigger' ),
		walnut_farm_asset_version( 'assets/js/main.js' ),
		true
	);

	wp_localize_script(
		'walnut-main',
		'walnutFarm',
		array(
			'homeUrl'    => esc_url( home_url( '/' ) ),
			'isFront'    => is_front_page() ? 1 : 0,
			'reduced'    => 0,
		)
	);

	// Subtle Three.js scene — homepage only, kept lightweight.
	if ( is_front_page() ) {
		wp_enqueue_script(
			'three',
			WALNUT_FARM_URI . '/assets/vendor/three.min.js',
			array(),
			'r128',
			true
		);
		wp_enqueue_script(
			'walnut-three-scene',
			WALNUT_FARM_URI . '/assets/js/three-scene.js',
			array( 'three' ),
			walnut_farm_asset_version( 'assets/js/three-scene.js' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'walnut_farm_enqueue_assets' );

/**
 * Add resource hints for the font origins.
 *
 * @param array  $urls          Hints.
 * @param string $relation_type Relation type.
 * @return array
 */
function walnut_farm_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'walnut_farm_resource_hints', 10, 2 );

/**
 * Preload the first hero image on the homepage for a faster LCP.
 */
function walnut_farm_preload_hero() {
	if ( ! is_front_page() ) {
		return;
	}
	$slides = walnut_farm_get_hero_slides();
	if ( ! empty( $slides[0]['image'] ) ) {
		printf(
			'<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n",
			esc_url( $slides[0]['image'] )
		);
	}
}
add_action( 'wp_head', 'walnut_farm_preload_hero', 1 );
