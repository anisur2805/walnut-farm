<?php
/**
 * Template tags and helper functions.
 *
 * @package Walnut Farm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Small data helpers
 * ---------------------------------------------------------------------- */

/**
 * Fetch a page object by slug.
 *
 * @param string $slug Page slug.
 * @return WP_Post|null
 */
function walnut_farm_page_by_slug( $slug ) {
	$page = get_page_by_path( $slug );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * The blog ("News") page object, if set.
 *
 * @return WP_Post|null
 */
function walnut_farm_posts_page() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_post( $id ) : null;
}

/**
 * Read a Farm Settings option with a sensible default.
 *
 * @param string $name    Field name.
 * @param mixed  $default Fallback value.
 * @return mixed
 */
function walnut_farm_option( $name, $default = '' ) {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $name, 'option' );
		if ( ! empty( $value ) || '0' === $value ) {
			return $value;
		}
	}
	return $default;
}

/**
 * URL of the shared fallback banner image.
 *
 * @return string
 */
function walnut_farm_default_banner() {
	return WALNUT_FARM_URI . '/assets/images/hero-sunset-barn.jpg';
}

/* -------------------------------------------------------------------------
 * Navigation
 * ---------------------------------------------------------------------- */

/**
 * Hard-coded primary navigation (per brief: not a WP menu).
 *
 * @return array[]
 */
function walnut_farm_nav_items() {
	$about = walnut_farm_page_by_slug( 'about-us' );
	$news  = walnut_farm_posts_page();
	$loc   = walnut_farm_page_by_slug( 'location' );
	$events_archive = get_post_type_archive_link( 'event' );

	return array(
		array(
			'label' => __( 'Home', 'walnut-farm' ),
			'url'   => home_url( '/' ),
			'match' => 'front',
		),
		array(
			'label' => __( 'About Us', 'walnut-farm' ),
			'url'   => $about ? get_permalink( $about ) : home_url( '/about-us/' ),
			'match' => 'about',
		),
		array(
			'label' => __( 'Events', 'walnut-farm' ),
			'url'   => $events_archive ? $events_archive : home_url( '/events/' ),
			'match' => 'event',
		),
		array(
			'label' => __( 'News', 'walnut-farm' ),
			'url'   => $news ? get_permalink( $news ) : home_url( '/news/' ),
			'match' => 'news',
		),
		array(
			'label' => __( 'Location', 'walnut-farm' ),
			'url'   => $loc ? get_permalink( $loc ) : home_url( '/location/' ),
			'match' => 'location',
		),
		array(
			'label' => __( 'Year Pass', 'walnut-farm' ),
			'url'   => function_exists( 'walnut_farm_year_pass_url' ) ? walnut_farm_year_pass_url() : home_url( '/product/year-pass/' ),
			'match' => 'year-pass',
		),
	);
}

/**
 * Whether a nav item is the current context.
 *
 * @param array $item Nav item.
 * @return bool
 */
function walnut_farm_is_nav_active( $item ) {
	switch ( $item['match'] ) {
		case 'front':
			return is_front_page();

		case 'about':
			if ( is_page() ) {
				$about = walnut_farm_page_by_slug( 'about-us' );
				if ( $about ) {
					$id        = get_queried_object_id();
					$ancestors = get_post_ancestors( $id );
					return ( (int) $id === $about->ID ) || in_array( $about->ID, $ancestors, true );
				}
			}
			return false;

		case 'event':
			return is_singular( 'event' ) || is_post_type_archive( 'event' ) || is_tax( 'event_type' );

		case 'news':
			return is_home() || is_singular( 'post' ) || is_category() || is_tag() || is_date() || is_author();

		case 'location':
			return is_page( 'location' );

		case 'year-pass':
			return function_exists( 'is_product' )
				&& is_product()
				&& (int) get_queried_object_id() === (int) walnut_farm_year_pass_product_id();

		default:
			return false;
	}
}

/* -------------------------------------------------------------------------
 * Breadcrumbs
 * ---------------------------------------------------------------------- */

/**
 * Build the breadcrumb trail as an array of [ label, url|null ].
 *
 * @return array[]
 */
function walnut_farm_breadcrumb_trail() {
	$trail = array(
		array(
			'label' => __( 'Home', 'walnut-farm' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_front_page() ) {
		return $trail;
	}

	if ( is_page() ) {
		$id        = get_queried_object_id();
		$ancestors = array_reverse( get_post_ancestors( $id ) );
		foreach ( $ancestors as $ancestor_id ) {
			$trail[] = array(
				'label' => get_the_title( $ancestor_id ),
				'url'   => get_permalink( $ancestor_id ),
			);
		}
		$trail[] = array(
			'label' => get_the_title( $id ),
			'url'   => null,
		);
	} elseif ( is_singular( 'event' ) ) {
		$archive = get_post_type_archive_link( 'event' );
		$trail[] = array(
			'label' => __( 'Events', 'walnut-farm' ),
			'url'   => $archive,
		);
		$trail[] = array(
			'label' => get_the_title(),
			'url'   => null,
		);
	} elseif ( is_singular( 'post' ) ) {
		$news    = walnut_farm_posts_page();
		$trail[] = array(
			'label' => __( 'News', 'walnut-farm' ),
			'url'   => $news ? get_permalink( $news ) : home_url( '/news/' ),
		);
		$cats = get_the_category();
		if ( ! empty( $cats ) ) {
			$trail[] = array(
				'label' => $cats[0]->name,
				'url'   => get_category_link( $cats[0]->term_id ),
			);
		}
		$trail[] = array(
			'label' => get_the_title(),
			'url'   => null,
		);
	} elseif ( is_post_type_archive( 'event' ) || is_tax( 'event_type' ) ) {
		$trail[] = array(
			'label' => __( 'Events', 'walnut-farm' ),
			'url'   => is_tax( 'event_type' ) ? get_post_type_archive_link( 'event' ) : null,
		);
		if ( is_tax( 'event_type' ) ) {
			$trail[] = array(
				'label' => single_term_title( '', false ),
				'url'   => null,
			);
		}
	} elseif ( is_home() ) {
		$trail[] = array(
			'label' => __( 'News', 'walnut-farm' ),
			'url'   => null,
		);
	} elseif ( is_category() || is_tag() || is_date() || is_author() || is_search() || is_404() ) {
		$trail[] = array(
			'label' => wp_strip_all_tags( wp_get_document_title() ),
			'url'   => null,
		);
	} elseif ( is_archive() ) {
		$trail[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => null,
		);
	}

	return $trail;
}

/**
 * Render the breadcrumb trail.
 */
function walnut_farm_breadcrumbs() {
	$trail = walnut_farm_breadcrumb_trail();
	if ( count( $trail ) < 2 ) {
		return;
	}

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'walnut-farm' ) . '"><ol>';
	$last = count( $trail ) - 1;
	foreach ( $trail as $i => $crumb ) {
		$is_last = ( $i === $last );
		echo '<li' . ( $is_last ? ' class="is-current" aria-current="page"' : '' ) . '>';
		if ( ! $is_last && ! empty( $crumb['url'] ) ) {
			echo '<a href="' . esc_url( $crumb['url'] ) . '">' . esc_html( $crumb['label'] ) . '</a>';
		} else {
			echo '<span>' . esc_html( $crumb['label'] ) . '</span>';
		}
		if ( ! $is_last ) {
			echo '<span class="sep" aria-hidden="true">/</span>';
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}

/* -------------------------------------------------------------------------
 * Section sidebar (children / siblings of the current page)
 * ---------------------------------------------------------------------- */

/**
 * Determine the section pages shown in the interior sidebar.
 *
 * @return array{section:WP_Post|null,parent:WP_Post|null,items:WP_Post[],current:int}
 */
function walnut_farm_section_pages() {
	$result = array(
		'section' => null,
		'parent'  => null,
		'items'   => array(),
		'current' => 0,
	);

	if ( ! is_page() ) {
		return $result;
	}

	$current_id = get_queried_object_id();
	$parent_id  = wp_get_post_parent_id( $current_id );
	$section_id = $parent_id ? $parent_id : $current_id;

	$children = get_pages(
		array(
			'child_of'    => $section_id,
			'parent'      => $section_id,
			'sort_column' => 'menu_order,post_title',
			'sort_order'  => 'ASC',
		)
	);

	// If the page has no children of its own, fall back to its siblings so
	// the sidebar is still useful inside a section.
	if ( empty( $children ) && $parent_id ) {
		$children = get_pages(
			array(
				'child_of'    => $parent_id,
				'parent'      => $parent_id,
				'sort_column' => 'menu_order,post_title',
			)
		);
	}

	$result['section'] = get_post( $section_id );
	$result['parent']  = $parent_id ? get_post( $parent_id ) : null;
	$result['items']   = $children;
	$result['current'] = $current_id;

	return $result;
}

/**
 * Does the current page belong to a section that should show a sidebar?
 *
 * @return bool
 */
function walnut_farm_has_section_sidebar() {
	if ( is_singular( 'event' ) || is_singular( 'post' ) ) {
		return true;
	}
	if ( ! is_page() ) {
		return false;
	}
	$section = walnut_farm_section_pages();
	return ! empty( $section['items'] ) || ! empty( $section['parent'] );
}

/* -------------------------------------------------------------------------
 * Page banner
 * ---------------------------------------------------------------------- */

/**
 * Resolve the banner display data for the current view.
 *
 * Priority: SCF banner image → featured image → default farm photo.
 *
 * @return array{url:string,heading:string,subheading:string}
 */
function walnut_farm_banner_data() {
	$url        = '';
	$heading    = '';
	$subheading = '';

	if ( is_page() ) {
		$id = get_queried_object_id();

		$banner_id = function_exists( 'get_field' ) ? get_field( 'banner_image', $id ) : 0;
		if ( $banner_id ) {
			$src = wp_get_attachment_image_url( $banner_id, 'walnut-banner' );
			if ( $src ) {
				$url = $src;
			}
		}
		if ( ! $url && has_post_thumbnail( $id ) ) {
			$url = get_the_post_thumbnail_url( $id, 'walnut-banner' );
		}

		$heading    = function_exists( 'get_field' ) ? (string) get_field( 'banner_heading', $id ) : '';
		$subheading = function_exists( 'get_field' ) ? (string) get_field( 'banner_subheading', $id ) : '';
		if ( '' === $heading ) {
			$heading = get_the_title( $id );
		}
	} elseif ( is_singular( 'event' ) ) {
		$url     = get_the_post_thumbnail_url( get_queried_object_id(), 'walnut-banner' );
		$heading = get_the_title();
	} elseif ( is_singular( 'post' ) ) {
		$url     = get_the_post_thumbnail_url( get_queried_object_id(), 'walnut-banner' );
		$heading = get_the_title();
	} elseif ( function_exists( 'is_product' ) && is_singular( 'product' ) ) {
		$url     = get_the_post_thumbnail_url( get_queried_object_id(), 'walnut-banner' );
		$heading = get_the_title();
	} elseif ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) ) {
		$heading = is_shop() ? __( 'Farm Shop', 'walnut-farm' ) : wp_strip_all_tags( get_the_archive_title() );
	} elseif ( is_post_type_archive( 'event' ) ) {
		$heading = __( 'Events at the Farm', 'walnut-farm' );
	} elseif ( is_home() ) {
		$heading = __( 'Farm News', 'walnut-farm' );
	} elseif ( is_archive() ) {
		$heading = wp_strip_all_tags( get_the_archive_title() );
	}

	if ( ! $url ) {
		$url = walnut_farm_default_banner();
	}

	return array(
		'url'        => $url,
		'heading'    => $heading,
		'subheading' => $subheading,
	);
}

/* -------------------------------------------------------------------------
 * Events
 * ---------------------------------------------------------------------- */

/**
 * Read an event custom field (via SCF when available).
 *
 * @param string $name    Field name.
 * @param int    $post_id Event ID.
 * @return mixed
 */
function walnut_farm_event_field( $name, $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $name, $post_id );
		if ( '' !== $value && null !== $value && false !== $value ) {
			return $value;
		}
	}
	return get_post_meta( $post_id, $name, true );
}

/**
 * Event start date as a timestamp, or 0.
 *
 * @param int $post_id Event ID.
 * @return int
 */
function walnut_farm_event_timestamp( $post_id = 0 ) {
	$date = walnut_farm_event_field( 'event_start_date', $post_id );
	if ( ! $date ) {
		return 0;
	}
	// ACF stores date pickers as Ymd; accept both Ymd and Y-m-d.
	$ts = strtotime( is_numeric( $date ) && 8 === strlen( (string) $date ) ? substr( (string) $date, 0, 4 ) . '-' . substr( (string) $date, 4, 2 ) . '-' . substr( (string) $date, 6, 2 ) : $date );
	return $ts ? $ts : 0;
}

/**
 * Human date label for an event, e.g. "Sat, June 14, 2026".
 *
 * @param int $post_id Event ID.
 * @return string
 */
function walnut_farm_event_date_label( $post_id = 0 ) {
	$start_ts = walnut_farm_event_timestamp( $post_id );
	$end_raw  = walnut_farm_event_field( 'event_end_date', $post_id );
	if ( ! $start_ts ) {
		return '';
	}

	$label = date_i18n( 'D, F j, Y', $start_ts );

	if ( $end_raw ) {
		$end_str = is_numeric( $end_raw ) && 8 === strlen( (string) $end_raw )
			? substr( (string) $end_raw, 0, 4 ) . '-' . substr( (string) $end_raw, 4, 2 ) . '-' . substr( (string) $end_raw, 6, 2 )
			: $end_raw;
		$end_ts  = strtotime( $end_str );
		if ( $end_ts && $end_ts !== $start_ts ) {
			$same_month = date_i18n( 'F Y', $start_ts ) === date_i18n( 'F Y', $end_ts );
			$label      = $same_month
				? date_i18n( 'F j', $start_ts ) . '–' . date_i18n( 'j, Y', $end_ts )
				: $label . ' – ' . date_i18n( 'M j, Y', $end_ts );
		}
	}
	return $label;
}

/**
 * Time label for an event, e.g. "10:00 am – 3:00 pm".
 *
 * @param int $post_id Event ID.
 * @return string
 */
function walnut_farm_event_time_label( $post_id = 0 ) {
	$start = walnut_farm_event_field( 'event_start_time', $post_id );
	$end   = walnut_farm_event_field( 'event_end_time', $post_id );
	if ( ! $start ) {
		return '';
	}
	$start_ts = strtotime( $start );
	$out      = $start_ts ? date_i18n( 'g:i a', $start_ts ) : $start;
	if ( $end ) {
		$end_ts = strtotime( $end );
		$out   .= ' – ' . ( $end_ts ? date_i18n( 'g:i a', $end_ts ) : $end );
	}
	return $out;
}

/**
 * Whether an event's start date is today or later.
 *
 * @param int $post_id Event ID.
 * @return bool
 */
function walnut_farm_event_is_upcoming( $post_id = 0 ) {
	$ts = walnut_farm_event_timestamp( $post_id );
	if ( ! $ts ) {
		return false;
	}
	return $ts >= strtotime( 'today' );
}

/* -------------------------------------------------------------------------
 * Homepage slides
 * ---------------------------------------------------------------------- */

/**
 * Normalised hero slides for the homepage.
 *
 * Reads the SCF repeater on the Farm Settings page and falls back to a
 * sensible default set when nothing has been configured yet.
 *
 * @return array[]
 */
function walnut_farm_get_hero_slides() {
	$slides = array();

	if ( function_exists( 'get_field' ) ) {
		$rows = get_field( 'hero_slides', 'option' );
		if ( is_array( $rows ) ) {
			foreach ( $rows as $row ) {
				$image_id = isset( $row['image'] ) ? (int) $row['image'] : 0;
				$target   = isset( $row['target'] ) ? (int) $row['target'] : 0;

				$url   = '';
				$label = '';
				if ( $target ) {
					$url   = get_permalink( $target );
					$label = get_the_title( $target );
				}

				$slides[] = array(
					'image'   => $image_id ? wp_get_attachment_image_url( $image_id, 'walnut-hero' ) : '',
					'eyebrow' => isset( $row['eyebrow'] ) ? $row['eyebrow'] : '',
					'headline' => isset( $row['headline'] ) ? $row['headline'] : '',
					'subtext' => isset( $row['subtext'] ) ? $row['subtext'] : '',
					'url'     => $url,
					'label'   => $label,
					'button'  => ! empty( $row['button_label'] ) ? $row['button_label'] : '',
				);
			}
		}
	}

	// Drop any rows that ended up without an image or headline.
	$slides = array_values(
		array_filter(
			$slides,
			function ( $slide ) {
				return ! empty( $slide['image'] ) && ! empty( $slide['headline'] );
			}
		)
	);

	if ( ! empty( $slides ) ) {
		return $slides;
	}

	// Fallback slides so the homepage looks complete before editing.
	return array(
		array(
			'image'    => WALNUT_FARM_URI . '/assets/images/hero-red-barn.jpg',
			'eyebrow'  => __( 'Welcome', 'walnut-farm' ),
			'headline' => __( 'A working family farm, open to wander', 'walnut-farm' ),
			'subtext'  => __( 'Come meet the animals, walk the orchards and see where your food grows.', 'walnut-farm' ),
			'url'      => home_url( '/about-us/' ),
			'label'    => __( 'About Us', 'walnut-farm' ),
			'button'   => __( 'Our story', 'walnut-farm' ),
		),
		array(
			'image'    => WALNUT_FARM_URI . '/assets/images/hero-sunflower-barn.jpg',
			'eyebrow'  => __( 'This season', 'walnut-farm' ),
			'headline' => __( 'Sunflowers, harvest & long golden afternoons', 'walnut-farm' ),
			'subtext'  => __( 'Join a guided tour or drop by the farm stand for what is fresh this week.', 'walnut-farm' ),
			'url'      => get_post_type_archive_link( 'event' ),
			'label'    => __( 'Events', 'walnut-farm' ),
			'button'   => __( 'See what is on', 'walnut-farm' ),
		),
		array(
			'image'    => WALNUT_FARM_URI . '/assets/images/hero-sunset-barn.jpg',
			'eyebrow'  => __( 'Find us', 'walnut-farm' ),
			'headline' => __( 'Tucked between the ridge and the river', 'walnut-farm' ),
			'subtext'  => __( 'Plan your visit — directions, opening hours and everything to expect.', 'walnut-farm' ),
			'url'      => home_url( '/location/' ),
			'label'    => __( 'Location', 'walnut-farm' ),
			'button'   => __( 'Plan a visit', 'walnut-farm' ),
		),
	);
}

/* -------------------------------------------------------------------------
 * Misc
 * ---------------------------------------------------------------------- */

/**
 * Render a post thumbnail with a graceful image fallback.
 *
 * @param string $size    Image size.
 * @param string $fallback Fallback image file in assets/images.
 */
function walnut_farm_card_thumbnail( $size = 'walnut-card', $fallback = 'barn-trees.jpg' ) {
	if ( has_post_thumbnail() ) {
		the_post_thumbnail(
			$size,
			array(
				'loading' => 'lazy',
				'alt'     => the_title_attribute( array( 'echo' => false ) ),
			)
		);
		return;
	}
	printf(
		'<img src="%s" alt="%s" loading="lazy" class="is-fallback">',
		esc_url( WALNUT_FARM_URI . '/assets/images/' . $fallback ),
		esc_attr( get_the_title() )
	);
}

/**
 * Rough reading time in minutes for the current post.
 *
 * @return int
 */
function walnut_farm_reading_time() {
	$content = wp_strip_all_tags( get_the_content() );
	$words   = str_word_count( $content );
	return max( 1, (int) round( $words / 220 ) );
}
