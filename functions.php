<?php
/**
 * Walnut Hollow Farm — Theme bootstrap.
 *
 * A classic PHP theme for a working family farm: hero slideshow, events,
 * news, and interior pages with banners, breadcrumbs and section sidebars.
 *
 * @package Walnut Farm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WALNUT_FARM_VERSION', '1.0.0' );
define( 'WALNUT_FARM_DIR', get_template_directory() );
define( 'WALNUT_FARM_URI', get_template_directory_uri() );

/**
 * Core theme setup.
 */
function walnut_farm_setup() {
	load_theme_textdomain( 'walnut-farm', WALNUT_FARM_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	// WooCommerce (cart, checkout, product gallery).
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	// Editorial image crops used across the templates.
	add_image_size( 'walnut-hero', 1680, 945, true );
	add_image_size( 'walnut-banner', 1920, 720, true );
	add_image_size( 'walnut-card', 720, 480, true );
	add_image_size( 'walnut-square', 600, 600, true );

	// The main navigation is hard-coded in the theme (per brief); the footer
	// still exposes a widget-ready column.
	register_nav_menus(
		array(
			'footer' => __( 'Footer links', 'walnut-farm' ),
		)
	);
}
add_action( 'after_setup_theme', 'walnut_farm_setup' );

/**
 * Content width for oEmbeds.
 */
function walnut_farm_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'walnut_farm_content_width', 0 );

/**
 * Widgetised footer column.
 */
function walnut_farm_widgets_init() {
	register_sidebar(
		array(
			'id'            => 'footer-1',
			'name'          => __( 'Footer column', 'walnut-farm' ),
			'description'   => __( 'Optional widgets shown in the footer.', 'walnut-farm' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'walnut_farm_widgets_init' );

/**
 * Load theme includes.
 */
require_once WALNUT_FARM_DIR . '/inc/post-types.php';
require_once WALNUT_FARM_DIR . '/inc/scf-fields.php';
require_once WALNUT_FARM_DIR . '/inc/template-tags.php';
require_once WALNUT_FARM_DIR . '/inc/enqueue.php';
require_once WALNUT_FARM_DIR . '/inc/roles.php';
require_once WALNUT_FARM_DIR . '/inc/woocommerce.php';
