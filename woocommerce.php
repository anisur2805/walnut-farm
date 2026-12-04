<?php
/**
 * WooCommerce template wrapper.
 *
 * Used for shop, product and product-taxonomy views so they inherit the
 * theme's header, banner and footer instead of falling back to WordPress'
 * theme-compat templates.
 *
 * @package Walnut Farm
 */

get_header();

get_template_part( 'template-parts/page-banner' );
?>
<div class="wrap layout">
	<main id="main" class="layout__main">
		<?php woocommerce_content(); ?>
	</main>
</div>
<?php
get_footer();
