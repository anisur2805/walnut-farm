<?php
/**
 * Roles & capabilities.
 *
 * Defines a tightly-scoped "Event Manager" role that can only work with the
 * "event" post type — no standard posts, pages, or settings. Runs on `init`
 * after the post types are registered so the event_* capabilities exist.
 *
 * @package Walnut Farm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Capabilities that make up full control of the event post type.
 *
 * These are the meta/primitive caps derived from `capability_type => event`
 * with `map_meta_cap => true`.
 *
 * @return string[]
 */
function walnut_farm_event_capabilities() {
	return array(
		'edit_events',
		'edit_others_events',
		'edit_published_events',
		'edit_private_events',
		'publish_events',
		'read_private_events',
		'delete_events',
		'delete_others_events',
		'delete_published_events',
		'delete_private_events',
	);
}

/**
 * Install/sync the roles.
 *
 * - Administrators keep full access to the now capability-isolated event type.
 * - The "Event Manager" role is created once with only the event capabilities
 *   (plus `read` for admin access and `upload_files` for event featured images).
 *   Existing roles are left untouched, so the Members plugin can customise it.
 */
function walnut_farm_register_roles() {
	$admin = get_role( 'administrator' );
	if ( $admin ) {
		foreach ( walnut_farm_event_capabilities() as $cap ) {
			$admin->add_cap( $cap );
		}
		$admin->add_cap( 'manage_event_types' );
	}

	// Baseline capabilities for the role:
	//  - read                  → standard admin access
	//  - view_admin_dashboard  → satisfy WooCommerce's wp-admin gate without
	//                            granting edit_posts/manage_options
	//  - upload_files          → set the event featured image
	$baseline = array( 'read', 'view_admin_dashboard', 'upload_files' );
	$caps     = array_merge( $baseline, walnut_farm_event_capabilities() );

	if ( ! get_role( 'event_manager' ) ) {
		add_role( 'event_manager', 'Event Manager', array_fill_keys( $caps, true ) );
		return;
	}

	// Role already exists (e.g. customised via Members) — only make sure the
	// baseline admin-access caps are present.
	$role = get_role( 'event_manager' );
	foreach ( $baseline as $cap ) {
		if ( ! $role->has_cap( $cap ) ) {
			$role->add_cap( $cap );
		}
	}
}
add_action( 'init', 'walnut_farm_register_roles', 20 );
