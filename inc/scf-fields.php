<?php
/**
 * Secure Custom Fields (SCF) definitions.
 *
 * All fields are registered locally in code so the content model lives with
 * the theme. Site owners edit everything through the normal WP admin UI:
 *
 *  - "Farm Settings" options page  → homepage slideshow (repeater) + contact.
 *  - Pages                          → unique banner image + optional heading.
 *  - Events                         → date, time, location, cost, CTA.
 *
 * @package Walnut Farm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * "Farm Settings" options page (holds the editable homepage slideshow).
 */
function walnut_farm_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title'  => __( 'Farm Settings', 'walnut-farm' ),
			'menu_title'  => __( 'Farm Settings', 'walnut-farm' ),
			'menu_slug'   => 'walnut-farm-settings',
			'capability'  => 'edit_theme_options',
			'icon_url'    => 'dashicons-carrot',
			'position'    => 59,
			'redirect'    => false,
			'update_button' => __( 'Save settings', 'walnut-farm' ),
		)
	);
}
add_action( 'acf/init', 'walnut_farm_options_page' );

/**
 * Register all local field groups.
 */
function walnut_farm_register_field_groups() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	/* --------------------------------------------------------------------
	 * 1. Homepage slideshow + site contact details (options page)
	 * ------------------------------------------------------------------ */
	acf_add_local_field_group(
		array(
			'key'      => 'group_walnut_site_settings',
			'title'    => __( 'Homepage & Site Settings', 'walnut-farm' ),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'walnut-farm-settings',
					),
				),
			),
			'fields'   => array(
				array(
					'key'       => 'field_walnut_tab_slides',
					'label'     => __( 'Homepage Slideshow', 'walnut-farm' ),
					'type'      => 'tab',
					'placement' => 'top',
				),
				array(
					'key'          => 'field_walnut_hero_slides',
					'label'        => __( 'Slides', 'walnut-farm' ),
					'name'         => 'hero_slides',
					'type'         => 'repeater',
					'instructions' => __( 'Each slide shows a full-width image with a headline and short text. Choose the page, news post or event it should link to.', 'walnut-farm' ),
					'layout'       => 'block',
					'button_label' => __( 'Add slide', 'walnut-farm' ),
					'min'          => 1,
					'max'          => 6,
					'sub_fields'   => array(
						array(
							'key'           => 'field_walnut_slide_image',
							'label'         => __( 'Image', 'walnut-farm' ),
							'name'          => 'image',
							'type'          => 'image',
							'return_format' => 'id',
							'preview_size'  => 'medium',
							'required'      => 1,
							'wrapper'       => array( 'width' => '40' ),
						),
						array(
							'key'         => 'field_walnut_slide_eyebrow',
							'label'       => __( 'Eyebrow', 'walnut-farm' ),
							'name'        => 'eyebrow',
							'type'        => 'text',
							'placeholder' => __( 'e.g. Now open', 'walnut-farm' ),
							'wrapper'     => array( 'width' => '60' ),
						),
						array(
							'key'       => 'field_walnut_slide_headline',
							'label'     => __( 'Headline', 'walnut-farm' ),
							'name'      => 'headline',
							'type'      => 'text',
							'required'  => 1,
							'wrapper'   => array( 'width' => '60' ),
						),
						array(
							'key'       => 'field_walnut_slide_subtext',
							'label'     => __( 'Smaller text', 'walnut-farm' ),
							'name'      => 'subtext',
							'type'      => 'textarea',
							'rows'      => 2,
							'wrapper'   => array( 'width' => '60' ),
						),
						array(
							'key'           => 'field_walnut_slide_target',
							'label'         => __( 'Links to', 'walnut-farm' ),
							'name'          => 'target',
							'type'          => 'post_object',
							'post_type'     => array( 'page', 'post', 'event' ),
							'return_format' => 'id',
							'ui'            => 1,
							'allow_null'    => 1,
							'wrapper'       => array( 'width' => '40' ),
						),
						array(
							'key'         => 'field_walnut_slide_button',
							'label'       => __( 'Button label', 'walnut-farm' ),
							'name'        => 'button_label',
							'type'        => 'text',
							'placeholder' => __( 'Learn more', 'walnut-farm' ),
							'wrapper'     => array( 'width' => '60' ),
						),
					),
				),
				array(
					'key'   => 'field_walnut_tab_contact',
					'label' => __( 'Contact & Footer', 'walnut-farm' ),
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_walnut_address',
					'label'        => __( 'Farm address', 'walnut-farm' ),
					'name'         => 'farm_address',
					'type'         => 'textarea',
					'rows'         => 3,
					'wrapper'      => array( 'width' => '50' ),
					'default_value' => "Walnut Hollow Farm\n1440 Orchard Ridge Road\nHollow Valley, VT 05401",
				),
				array(
					'key'           => 'field_walnut_opening_hours',
					'label'         => __( 'Opening hours', 'walnut-farm' ),
					'name'          => 'opening_hours',
					'type'          => 'textarea',
					'rows'          => 3,
					'wrapper'       => array( 'width' => '50' ),
					'default_value' => "Farm stand: Fri–Sun, 9am–5pm\nTours: by appointment",
				),
				array(
					'key'     => 'field_walnut_contact_email',
					'label'   => __( 'Contact email', 'walnut-farm' ),
					'name'    => 'contact_email',
					'type'    => 'email',
					'wrapper' => array( 'width' => '33' ),
				),
				array(
					'key'     => 'field_walnut_contact_phone',
					'label'   => __( 'Contact phone', 'walnut-farm' ),
					'name'    => 'contact_phone',
					'type'    => 'text',
					'wrapper' => array( 'width' => '33' ),
				),
				array(
					'key'     => 'field_walnut_contact_instagram',
					'label'   => __( 'Instagram URL', 'walnut-farm' ),
					'name'    => 'instagram_url',
					'type'    => 'url',
					'wrapper' => array( 'width' => '33' ),
				),
			),
		)
	);

	/* --------------------------------------------------------------------
	 * 2. Page banner (interior pages)
	 * ------------------------------------------------------------------ */
	acf_add_local_field_group(
		array(
			'key'      => 'group_walnut_page_banner',
			'title'    => __( 'Page banner', 'walnut-farm' ),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'page',
					),
				),
			),
			'position' => 'side',
			'fields'   => array(
				array(
					'key'           => 'field_walnut_banner_image',
					'label'         => __( 'Banner image', 'walnut-farm' ),
					'name'          => 'banner_image',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'instructions'  => __( 'Optional. If left empty, the featured image is used, and if that is also empty a default farm photo is shown.', 'walnut-farm' ),
				),
				array(
					'key'          => 'field_walnut_banner_heading',
					'label'        => __( 'Banner heading', 'walnut-farm' ),
					'name'         => 'banner_heading',
					'type'         => 'text',
					'instructions' => __( 'Optional. Defaults to the page title.', 'walnut-farm' ),
				),
				array(
					'key'   => 'field_walnut_banner_subheading',
					'label' => __( 'Banner subheading', 'walnut-farm' ),
					'name'  => 'banner_subheading',
					'type'  => 'textarea',
					'rows'  => 2,
				),
			),
		)
	);

	/* --------------------------------------------------------------------
	 * 3. Event details
	 * ------------------------------------------------------------------ */
	acf_add_local_field_group(
		array(
			'key'      => 'group_walnut_event',
			'title'    => __( 'Event details', 'walnut-farm' ),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'event',
					),
				),
			),
			'fields'   => array(
				array(
					'key'            => 'field_walnut_event_start_date',
					'label'          => __( 'Start date', 'walnut-farm' ),
					'name'           => 'event_start_date',
					'type'           => 'date_picker',
					'required'       => 1,
					'display_format' => 'F j, Y',
					'return_format'  => 'Y-m-d',
					'first_day'      => 0,
					'wrapper'        => array( 'width' => '25' ),
				),
				array(
					'key'            => 'field_walnut_event_end_date',
					'label'          => __( 'End date', 'walnut-farm' ),
					'name'           => 'event_end_date',
					'type'           => 'date_picker',
					'display_format' => 'F j, Y',
					'return_format'  => 'Y-m-d',
					'first_day'      => 0,
					'wrapper'        => array( 'width' => '25' ),
				),
				array(
					'key'              => 'field_walnut_event_start_time',
					'label'            => __( 'Start time', 'walnut-farm' ),
					'name'             => 'event_start_time',
					'type'             => 'time_picker',
					'display_format'   => 'g:i a',
					'return_format'    => 'g:i a',
					'wrapper'          => array( 'width' => '25' ),
				),
				array(
					'key'            => 'field_walnut_event_end_time',
					'label'          => __( 'End time', 'walnut-farm' ),
					'name'           => 'event_end_time',
					'type'           => 'time_picker',
					'display_format' => 'g:i a',
					'return_format'  => 'g:i a',
					'wrapper'        => array( 'width' => '25' ),
				),
				array(
					'key'     => 'field_walnut_event_location',
					'label'   => __( 'Location name', 'walnut-farm' ),
					'name'    => 'event_location',
					'type'    => 'text',
					'wrapper' => array( 'width' => '50' ),
				),
				array(
					'key'     => 'field_walnut_event_cost',
					'label'   => __( 'Cost / admission', 'walnut-farm' ),
					'name'    => 'event_cost',
					'type'    => 'text',
					'wrapper' => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_walnut_event_address',
					'label'        => __( 'Address', 'walnut-farm' ),
					'name'         => 'event_address',
					'type'         => 'textarea',
					'rows'         => 2,
					'instructions' => __( 'Shown under the location on the event page.', 'walnut-farm' ),
				),
				array(
					'key'     => 'field_walnut_event_cta_label',
					'label'   => __( 'Button label', 'walnut-farm' ),
					'name'    => 'event_cta_label',
					'type'    => 'text',
					'wrapper' => array( 'width' => '50' ),
				),
				array(
					'key'     => 'field_walnut_event_cta_url',
					'label'   => __( 'Button URL', 'walnut-farm' ),
					'name'    => 'event_cta_url',
					'type'    => 'url',
					'wrapper' => array( 'width' => '50' ),
				),
			),
		)
	);
}
add_action( 'acf/init', 'walnut_farm_register_field_groups' );
