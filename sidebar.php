<?php
/**
 * Sidebar fallback.
 *
 * Walnut Farm uses purpose-built section sidebars (template-parts/page-sidebar.php)
 * rather than a classic widget sidebar. This file exists so themes/templates that
 * call get_sidebar() do not fall back to WordPress' theme-compat sidebar.
 *
 * @package Walnut Farm
 */

if ( ! is_active_sidebar( 'footer-1' ) ) {
	return;
}
?>
<div class="widget-area sidebar-fallback">
	<?php dynamic_sidebar( 'footer-1' ); ?>
</div>
