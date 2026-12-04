<?php
/**
 * WooCommerce integration for the "Farm Year Pass".
 *
 * - A sandbox card payment gateway for testing purchases.
 * - Guest checkout with automatic account creation + set-password email.
 * - Customers are kept out of wp-admin entirely.
 * - A "Your Year Pass" panel on the product page and a My Account endpoint.
 *
 * @package Walnut Farm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Capability check: can this user reach wp-admin at all?
 *
 * Administrators, editors/authors (edit_posts) and shop managers qualify;
 * plain year-pass customers do not.
 *
 * @return bool
 */
function walnut_farm_user_can_access_admin() {
	return current_user_can( 'edit_posts' )
		|| current_user_can( 'manage_options' )
		|| current_user_can( 'manage_woocommerce' )
		|| current_user_can( 'view_admin_dashboard' );
}

/* =========================================================================
 * 1. Sandbox card payment gateway
 * ========================================================================= */
/**
 * Define the test gateway once WooCommerce is loaded.
 *
 * Hooked on `after_setup_theme` (not `plugins_loaded`) because a theme's
 * functions.php loads *after* `plugins_loaded` has already fired.
 */
add_action( 'after_setup_theme', 'walnut_farm_init_gateway', 5 );

/**
 * Define the test gateway once WooCommerce is loaded.
 */
function walnut_farm_init_gateway() {
	if ( ! class_exists( 'WC_Payment_Gateway' ) || class_exists( 'Walnut_Test_Gateway' ) ) {
		return;
	}

	/**
	 * A sandbox card gateway. No real processor — it approves known test
	 * numbers and declines known decline numbers so the whole purchase flow
	 * (account creation, emails, downloads) can be exercised end to end.
	 */
	class Walnut_Test_Gateway extends WC_Payment_Gateway {

		/** @var string[] Cards that always succeed. */
		public $approved = array( '4242424242424242', '4111111111111111' );

		/** @var string[] Cards that always decline. */
		public $declined = array( '4000000000000002', '4000000000009995' );

		public function __construct() {
			$this->id                 = 'walnut_test';
			$this->method_title       = __( 'Test Payment (Card)', 'walnut-farm' );
			$this->method_description = __( 'Sandbox card gateway for testing. No real money moves. Use card 4242 4242 4242 4242.', 'walnut-farm' );
			$this->has_fields         = true;
			$this->supports           = array( 'products' );

			$this->init_form_fields();
			$this->init_settings();

			$this->title       = $this->get_option( 'title', __( 'Credit / debit card', 'walnut-farm' ) );
			$this->description = $this->get_option( 'description' );

			add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
		}

		public function init_form_fields() {
			$this->form_fields = array(
				'enabled'     => array(
					'title'   => __( 'Enable / disable', 'walnut-farm' ),
					'type'    => 'checkbox',
					'label'   => __( 'Enable the test card gateway', 'walnut-farm' ),
					'default' => 'yes',
				),
				'title'       => array(
					'title'   => __( 'Title', 'walnut-farm' ),
					'type'    => 'text',
					'default' => __( 'Credit / debit card', 'walnut-farm' ),
				),
				'description' => array(
					'title'   => __( 'Description', 'walnut-farm' ),
					'type'    => 'textarea',
					'default' => __( 'Sandbox gateway — no real payment is taken. Use test card 4242 4242 4242 4242.', 'walnut-farm' ),
				),
			);
		}

		/**
		 * Card fields shown at checkout.
		 */
		public function payment_fields() {
			if ( $this->description ) {
				echo '<p>' . esc_html( $this->description ) . '</p>';
			}
			?>
			<fieldset class="walnut-card-fields">
				<p class="form-row form-row-wide">
					<label for="walnut_test_card_number"><?php esc_html_e( 'Card number', 'walnut-farm' ); ?> <span class="required">*</span></label>
					<input id="walnut_test_card_number" name="walnut_test_card_number" type="text" inputmode="numeric" autocomplete="cc-number" placeholder="4242 4242 4242 4242" maxlength="23" />
				</p>
				<p class="form-row form-row-first">
					<label for="walnut_test_card_expiry"><?php esc_html_e( 'Expiry (MM/YY)', 'walnut-farm' ); ?> <span class="required">*</span></label>
					<input id="walnut_test_card_expiry" name="walnut_test_card_expiry" type="text" autocomplete="cc-exp" placeholder="12/30" maxlength="7" />
				</p>
				<p class="form-row form-row-last">
					<label for="walnut_test_card_cvc"><?php esc_html_e( 'CVC', 'walnut-farm' ); ?> <span class="required">*</span></label>
					<input id="walnut_test_card_cvc" name="walnut_test_card_cvc" type="text" inputmode="numeric" autocomplete="cc-csc" placeholder="123" maxlength="4" />
				</p>
				<p class="walnut-card-fields__hint">
					<?php esc_html_e( 'Test cards — success: 4242 4242 4242 4242 · decline: 4000 0000 0000 0002. Any future expiry and any CVC.', 'walnut-farm' ); ?>
				</p>
			</fieldset>
			<?php
		}

		/**
		 * Read a posted card field.
		 *
		 * @param string $key Field name.
		 * @return string
		 */
		private function posted( $key ) {
			return isset( $_POST[ $key ] ) ? wc_clean( wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		/**
		 * Validate the sandbox card fields.
		 *
		 * @return bool
		 */
		public function validate_fields() {
			$number = preg_replace( '/\D/', '', $this->posted( 'walnut_test_card_number' ) );
			$expiry = trim( $this->posted( 'walnut_test_card_expiry' ) );
			$cvc    = preg_replace( '/\D/', '', $this->posted( 'walnut_test_card_cvc' ) );

			if ( '' === $number ) {
				wc_add_notice( __( 'Please enter a card number.', 'walnut-farm' ), 'error' );
				return false;
			}
			if ( in_array( $number, $this->declined, true ) ) {
				wc_add_notice( __( 'This test card is declined. Use 4242 4242 4242 4242.', 'walnut-farm' ), 'error' );
				return false;
			}
			if ( ! in_array( $number, $this->approved, true ) ) {
				wc_add_notice( __( 'Unknown card. Use test card 4242 4242 4242 4242.', 'walnut-farm' ), 'error' );
				return false;
			}
			if ( ! preg_match( '#^\d{2}\s*/\s*\d{2,4}$#', $expiry ) ) {
				wc_add_notice( __( 'Enter the expiry as MM/YY (for example 12/30).', 'walnut-farm' ), 'error' );
				return false;
			}
			if ( ! preg_match( '/^\d{3,4}$/', $cvc ) ) {
				wc_add_notice( __( 'Enter a 3 or 4 digit CVC.', 'walnut-farm' ), 'error' );
				return false;
			}
			return true;
		}

		/**
		 * "Charge" the card.
		 *
		 * @param int $order_id Order ID.
		 * @return array
		 */
		public function process_payment( $order_id ) {
			$order  = wc_get_order( $order_id );
			$number = preg_replace( '/\D/', '', $this->posted( 'walnut_test_card_number' ) );

			if ( ! $order || in_array( $number, $this->declined, true ) ) {
				wc_add_notice( __( 'Payment was declined by the test gateway.', 'walnut-farm' ), 'error' );
				return array( 'result' => 'failure' );
			}

			$order->add_order_note( __( 'Test gateway: sandbox payment approved.', 'walnut-farm' ) );
			$order->payment_complete( 'TEST' . strtoupper( wp_generate_password( 10, false ) ) );
			wc_reduce_stock_levels( $order_id );
			if ( WC()->cart ) {
				WC()->cart->empty_cart();
			}

			return array(
				'result'   => 'success',
				'redirect' => $order->get_checkout_order_received_url(),
			);
		}
	}
}

add_filter(
	'woocommerce_payment_gateways',
	function ( $gateways ) {
		$gateways[] = 'Walnut_Test_Gateway';
		return $gateways;
	}
);

/* =========================================================================
 * 2. Guest checkout → automatic account + set-password email
 * ========================================================================= */

/**
 * Pre-tick the "create an account" box when a guest checks out, so a WP user
 * is created and WooCommerce emails the set-password link.
 */
add_filter( 'woocommerce_create_account_default_checked', '__return_true' );

/* =========================================================================
 * 3. Customers never see wp-admin
 * ========================================================================= */

/**
 * Keep year-pass customers out of the dashboard, redirecting to My Account.
 */
add_action(
	'admin_init',
	function () {
		if ( wp_doing_ajax() || ! is_user_logged_in() || walnut_farm_user_can_access_admin() ) {
			return;
		}
		$url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' );
		wp_safe_redirect( $url );
		exit;
	}
);

/**
 * Reinforce WooCommerce's own admin lock-down for customers.
 */
add_filter(
	'woocommerce_prevent_admin_access',
	function ( $prevent ) {
		return walnut_farm_user_can_access_admin() ? false : true;
	}
);

/**
 * Hide the admin toolbar for anyone who cannot reach the dashboard.
 */
add_filter(
	'show_admin_bar',
	function ( $show ) {
		return walnut_farm_user_can_access_admin() ? $show : false;
	}
);

/**
 * The page banner already renders breadcrumbs — drop WooCommerce's duplicate.
 */
add_action(
	'init',
	function () {
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	},
	99
);

/* =========================================================================
 * 4. The Year Pass — helpers, product page panel, My Account endpoint
 * ========================================================================= */

/**
 * The Year Pass product ID (cached option, with slug fallback).
 *
 * @return int
 */
function walnut_farm_year_pass_product_id() {
	$id = (int) get_option( 'walnut_farm_year_pass_product_id' );
	if ( $id && get_post( $id ) ) {
		return $id;
	}
	$page = get_page_by_path( 'year-pass', OBJECT, 'product' );
	return $page ? (int) $page->ID : 0;
}

/**
 * URL of the Year Pass page (the product permalink).
 *
 * @return string
 */
function walnut_farm_year_pass_url() {
	$id = walnut_farm_year_pass_product_id();
	return $id ? get_permalink( $id ) : home_url( '/product/year-pass/' );
}

/**
 * Details of a user's year pass, or null if they do not own one.
 *
 * @param int $user_id    User ID.
 * @param int $product_id Optional product ID.
 * @return array|null
 */
function walnut_farm_year_pass_details( $user_id, $product_id = 0 ) {
	if ( ! function_exists( 'wc_get_orders' ) ) {
		return null;
	}
	$product_id = $product_id ? $product_id : walnut_farm_year_pass_product_id();

	$orders = wc_get_orders(
		array(
			'customer_id' => $user_id,
			'status'      => wc_get_is_paid_statuses(),
			'limit'       => -1,
			'orderby'     => 'date',
			'order'       => 'DESC',
		)
	);

	foreach ( $orders as $order ) {
		foreach ( $order->get_items() as $item ) {
			if ( (int) $item->get_product_id() === (int) $product_id || (int) $item->get_variation_id() === (int) $product_id ) {
				$purchased = $order->get_date_paid() ? $order->get_date_paid() : $order->get_date_created();
				$expires   = $purchased ? ( clone $purchased )->modify( '+1 year' ) : null;

				return array(
					'order_id'  => $order->get_id(),
					'purchased' => $purchased,
					'expires'   => $expires,
					'number'    => sprintf( 'WHF-%s-%04d', $purchased ? $purchased->date( 'Y' ) : gmdate( 'Y' ), $order->get_id() ),
					'downloads' => $order->get_downloadable_items(),
				);
			}
		}
	}

	return null;
}

/**
 * Render the "Your Year Pass" panel for owners on the product page.
 */
add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		if ( ! $product instanceof WC_Product || (int) $product->get_id() !== walnut_farm_year_pass_product_id() ) {
			return;
		}

		if ( ! is_user_logged_in() ) {
			printf(
				'<p class="year-pass-login">%s <a href="%s">%s</a>.</p>',
				esc_html__( 'Already a pass holder?', 'walnut-farm' ),
				esc_url( wc_get_page_permalink( 'myaccount' ) ),
				esc_html__( 'Log in to view your pass', 'walnut-farm' )
			);
			return;
		}

		$details = walnut_farm_year_pass_details( get_current_user_id(), $product->get_id() );
		if ( ! $details ) {
			return;
		}
		walnut_farm_render_pass_card( $details, get_current_user_id() );
	},
	35
);

/**
 * Output a formatted year-pass card.
 *
 * @param array $details   Pass details from walnut_farm_year_pass_details().
 * @param int   $user_id   User ID.
 */
function walnut_farm_render_pass_card( $details, $user_id ) {
	$user  = get_userdata( $user_id );
	$name  = $user ? $user->display_name : '';
	$link  = '';
	$label = __( 'Download pass', 'walnut-farm' );
	if ( ! empty( $details['downloads'] ) ) {
		$link = $details['downloads'][0]['download_url'];
	}
	?>
	<div class="year-pass-card">
		<div class="year-pass-card__badge"><?php esc_html_e( 'Member', 'walnut-farm' ); ?></div>
		<div class="year-pass-card__body">
			<p class="year-pass-card__eyebrow"><?php esc_html_e( 'Walnut Hollow Farm', 'walnut-farm' ); ?></p>
			<h3 class="year-pass-card__title"><?php esc_html_e( 'Year Pass', 'walnut-farm' ); ?></h3>
			<dl class="year-pass-card__meta">
				<div><dt><?php esc_html_e( 'Holder', 'walnut-farm' ); ?></dt><dd><?php echo esc_html( $name ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Pass number', 'walnut-farm' ); ?></dt><dd><?php echo esc_html( $details['number'] ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Issued', 'walnut-farm' ); ?></dt><dd><?php echo esc_html( $details['purchased'] ? wc_format_datetime( $details['purchased'], 'F j, Y' ) : '' ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Valid until', 'walnut-farm' ); ?></dt><dd><?php echo esc_html( $details['expires'] ? wc_format_datetime( $details['expires'], 'F j, Y' ) : '' ); ?></dd></div>
			</dl>
			<p class="year-pass-card__note"><?php esc_html_e( 'Show this pass at the gate. Unlimited visits for one year.', 'walnut-farm' ); ?></p>
			<?php if ( $link ) : ?>
				<a class="btn btn--small" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Add a "Year Pass" item to the My Account navigation.
 *
 * @param array $items Menu items.
 * @return array
 */
add_filter(
	'woocommerce_account_menu_items',
	function ( $items ) {
		$new = array();
		foreach ( $items as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'dashboard' === $key ) {
				$new['year-pass'] = __( 'Year Pass', 'walnut-farm' );
			}
		}
		return $new;
	}
);

/**
 * Register the My Account "year-pass" endpoint.
 */
add_action(
	'init',
	function () {
		add_rewrite_endpoint( 'year-pass', EP_ROOT | EP_PAGES );
	}
);

/**
 * Content for the My Account "year-pass" endpoint.
 */
add_action(
	'woocommerce_account_year-pass_endpoint',
	function () {
		$details = walnut_farm_year_pass_details( get_current_user_id() );
		if ( $details ) {
			walnut_farm_render_pass_card( $details, get_current_user_id() );
		} else {
			printf(
				'<p>%s</p><p><a class="btn" href="%s">%s</a></p>',
				esc_html__( 'You do not have a Year Pass yet.', 'walnut-farm' ),
				esc_url( walnut_farm_year_pass_url() ),
				esc_html__( 'Get a Year Pass', 'walnut-farm' )
			);
		}
	}
);
