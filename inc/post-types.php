<?php
/**
 * Custom post types & taxonomies.
 *
 * @package Walnut Farm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the "Event" post type.
 *
 * Registered in theme code (rather than via the admin UI) so the content
 * model is version-controlled and reproducible. Field editing is handled by
 * Secure Custom Fields — see inc/scf-fields.php.
 */
function walnut_farm_register_event_cpt() {
	$labels = array(
		'name'                  => _x( 'Events', 'Post type general name', 'walnut-farm' ),
		'singular_name'         => _x( 'Event', 'Post type singular name', 'walnut-farm' ),
		'menu_name'             => _x( 'Events', 'Admin menu text', 'walnut-farm' ),
		'name_admin_bar'        => _x( 'Event', 'Add new on toolbar', 'walnut-farm' ),
		'add_new'               => __( 'Add New', 'walnut-farm' ),
		'add_new_item'          => __( 'Add New Event', 'walnut-farm' ),
		'new_item'              => __( 'New Event', 'walnut-farm' ),
		'edit_item'             => __( 'Edit Event', 'walnut-farm' ),
		'view_item'             => __( 'View Event', 'walnut-farm' ),
		'all_items'             => __( 'All Events', 'walnut-farm' ),
		'search_items'          => __( 'Search Events', 'walnut-farm' ),
		'not_found'             => __( 'No events found.', 'walnut-farm' ),
		'not_found_in_trash'    => __( 'No events found in Trash.', 'walnut-farm' ),
		'featured_image'        => __( 'Event image', 'walnut-farm' ),
		'set_featured_image'    => __( 'Set event image', 'walnut-farm' ),
		'archives'              => __( 'Event archives', 'walnut-farm' ),
		'item_published'        => __( 'Event published.', 'walnut-farm' ),
		'item_updated'          => __( 'Event updated.', 'walnut-farm' ),
	);

	register_post_type(
		'event',
		array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'rest_base'          => 'events',
			'menu_position'      => 20,
			'menu_icon'          => 'dashicons-calendar-alt',
			'has_archive'        => 'events',
			'rewrite'            => array( 'slug' => 'events', 'with_front' => false ),
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			// Give events their own capability set (event / events) so access can
			// be granted independently of standard posts and pages.
			'capability_type'    => 'event',
			'map_meta_cap'       => true,
		)
	);
}
add_action( 'init', 'walnut_farm_register_event_cpt' );

/**
 * Register the "Event type" taxonomy (Workshops, Markets, Family Days…).
 */
function walnut_farm_register_event_taxonomy() {
	register_taxonomy(
		'event_type',
		'event',
		array(
			'labels'            => array(
				'name'          => _x( 'Event Types', 'taxonomy general name', 'walnut-farm' ),
				'singular_name' => _x( 'Event Type', 'taxonomy singular name', 'walnut-farm' ),
				'search_items'  => __( 'Search Event Types', 'walnut-farm' ),
				'all_items'     => __( 'All Event Types', 'walnut-farm' ),
				'edit_item'     => __( 'Edit Event Type', 'walnut-farm' ),
				'add_new_item'  => __( 'Add New Event Type', 'walnut-farm' ),
				'menu_name'     => __( 'Event Types', 'walnut-farm' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'event-type', 'with_front' => false ),
			// Dedicated term caps so managing event types does not leak into the
			// core "categories" capability. Assigning is tied to editing events.
			'capabilities'      => array(
				'manage_terms' => 'manage_event_types',
				'edit_terms'   => 'manage_event_types',
				'delete_terms' => 'manage_event_types',
				'assign_terms' => 'edit_events',
			),
		)
	);
}
add_action( 'init', 'walnut_farm_register_event_taxonomy' );

/**
 * Make events appear in the main archive/order queries where relevant.
 */
function walnut_farm_event_order( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( is_post_type_archive( 'event' ) || is_tax( 'event_type' ) ) {
		$query->set( 'meta_key', 'event_start_date' );
		$query->set( 'orderby', 'meta_value' );
		$query->set( 'order', 'ASC' );
		$query->set( 'posts_per_page', 12 );
	}
}
add_action( 'pre_get_posts', 'walnut_farm_event_order' );

/**
 * Flush rewrite rules once after activation so /events/ resolves immediately.
 */
function walnut_farm_maybe_flush_rewrites() {
	if ( get_option( 'walnut_farm_rewrites_version' ) !== WALNUT_FARM_VERSION ) {
		flush_rewrite_rules();
		update_option( 'walnut_farm_rewrites_version', WALNUT_FARM_VERSION );
	}
}
add_action( 'after_switch_theme', 'walnut_farm_maybe_flush_rewrites' );
