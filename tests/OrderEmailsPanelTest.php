<?php
use CodeSir\EmailHealthCheck\Admin\OrderEmailsPanel;

// The order screen panel: screens, meta box gating and render input handling.
// wc_get_page_screen_id() and wc_get_order() cannot be undefined once declared, so the
// "WooCommerce missing" cases run first.

if ( ! class_exists( 'WC_Order' ) ) {
	class WC_Order {
		private $id;

		public function __construct( $id ) {
			$this->id = $id;
		}

		public function get_id() {
			return $this->id;
		}
	}
}
if ( ! defined( 'ARRAY_A' ) ) {
	define( 'ARRAY_A', 'ARRAY_A' );
}
if ( ! function_exists( 'esc_sql' ) ) {
	function esc_sql( $text ) {
		return $text;
	}
}
if ( ! function_exists( 'esc_html_e' ) ) {
	function esc_html_e( $text ) {
		echo esc_html( $text );
	}
}
if ( ! function_exists( 'get_bloginfo' ) ) {
	function get_bloginfo( $show ) {
		return '6.5';
	}
}
if ( ! function_exists( 'current_user_can' ) ) {
	function current_user_can( $cap, ...$args ) {
		$GLOBALS['ecehc_test_caps'][] = array_merge( array( $cap ), $args );
		return ! empty( $GLOBALS['ecehc_test_can'] );
	}
}
if ( ! function_exists( 'add_meta_box' ) ) {
	function add_meta_box( ...$args ) {
		$GLOBALS['ecehc_test_meta_boxes'][] = $args;
	}
}
if ( ! function_exists( 'add_query_arg' ) ) {
	function add_query_arg( $args, $url ) {
		return $url . '?' . http_build_query( $args );
	}
}
if ( ! function_exists( 'admin_url' ) ) {
	function admin_url( $path ) {
		return 'http://example.test/wp-admin/' . $path;
	}
}
if ( ! function_exists( 'get_date_from_gmt' ) ) {
	function get_date_from_gmt( $date, $format ) {
		return $date;
	}
}

class Ecehc_Panel_Completed_Order {
	public $completed;

	public function __construct( $completed ) {
		$this->completed = $completed;
	}

	public function get_status() {
		return 'completed';
	}

	public function get_billing_email() {
		return 'buyer@example.test';
	}

	public function get_date_completed() {
		return ( new DateTime() )->setTimestamp( $this->completed );
	}
}

class Ecehc_Panel_Email {
	public $id = 'customer_completed_order';
	public $object;
	public $recipient = '';
	private $enabled;

	public function __construct( $enabled ) {
		$this->enabled = $enabled;
	}

	public function is_enabled() {
		// A closure stands for a per-order filter.
		return $this->enabled instanceof Closure ? ( $this->enabled )( $this->object ) : $this->enabled;
	}

	public function get_recipient() {
		return empty( $GLOBALS['ecehc_test_drop_recipient'] ) ? $this->recipient : '';
	}
}

if ( ! function_exists( 'WC' ) ) {
	function WC() {
		return new class() {
			public function mailer() {
				return $this;
			}

			public function get_emails() {
				return $GLOBALS['ecehc_test_wc_emails'] ?? array();
			}
		};
	}
}

class Ecehc_Panel_Wpdb {
	public $prefix = 'wp_';
	public $args;

	public function suppress_errors( $suppress ) {
		return false;
	}

	public function prepare( $sql, ...$args ) {
		$this->args = $args;
		return 'PREPARED';
	}

	public $earlier;

	public function get_var( $sql ) {
		return $this->earlier;
	}

	public function get_results( $sql, $output = null ) {
		return $this->rows;
	}

	public $rows = array();
}

$wpdb            = new Ecehc_Panel_Wpdb();
$GLOBALS['wpdb'] = $wpdb;
$panel           = new OrderEmailsPanel();

$register = static function () use ( $panel ) {
	$GLOBALS['ecehc_test_meta_boxes'] = array();
	$panel->add_meta_box();
	return $GLOBALS['ecehc_test_meta_boxes'];
};
$render = static function ( $object ) use ( $panel ) {
	ob_start();
	$panel->render( $object );
	return ob_get_clean();
};

// Without WooCommerce helpers.
$GLOBALS['ecehc_test_can'] = true;
ecehc_assert_same( array( 'shop_order' ), OrderEmailsPanel::screens(), 'screens is only shop_order without wc_get_page_screen_id' );
ecehc_assert_same( array(), $register(), 'no meta box without wc_get_order' );

if ( ! function_exists( 'wc_get_page_screen_id' ) ) {
	function wc_get_page_screen_id( $name ) {
		return 'woocommerce_page_wc-orders';
	}
}
if ( ! function_exists( 'wc_get_order' ) ) {
	function wc_get_order( $id ) {
		return $GLOBALS['ecehc_test_wc_order'] ?? false;
	}
}

// Screens.
ecehc_assert_same( array( 'shop_order', 'woocommerce_page_wc-orders' ), OrderEmailsPanel::screens(), 'screens lists legacy and HPOS ids' );

// Registration gating.
$boxes = $register();
ecehc_assert_same( 1, count( $boxes ), 'the meta box is registered when all conditions hold' );
ecehc_assert_same( OrderEmailsPanel::ID, $boxes[0][0], 'the meta box id' );
ecehc_assert_same( array( $panel, 'render' ), $boxes[0][2], 'the meta box renders through the panel' );
ecehc_assert_same( array( 'shop_order', 'woocommerce_page_wc-orders' ), $boxes[0][3], 'the meta box is added to both order screens' );
ecehc_assert_same( 'normal', $boxes[0][4], 'the meta box sits in the wide main column, so the table fits' );

$GLOBALS['ecehc_test_can'] = false;
ecehc_assert_same( array(), $register(), 'no meta box without manage_options' );
$GLOBALS['ecehc_test_can'] = true;

$GLOBALS['ecehc_test_options']['ecehc_log_settings'] = array( 'enabled' => false );
ecehc_assert_same( array(), $register(), 'no meta box with the email log turned off' );
$GLOBALS['ecehc_test_options'] = array();
ecehc_assert_same( 1, count( $register() ), 'the meta box returns when the log is on again' );

// Render.
$html = $render( new WC_Order( 41 ) );
ecehc_assert_same( array( 41, 20 ), $wpdb->args, 'render looks up a WC_Order by its id' );
ecehc_assert_true( false !== strpos( $html, 'No emails are logged for this order' ), 'render shows the empty message' );
ecehc_assert_true( false !== strpos( $html, 'tab=log' ), 'render links to the email log tab' );

$wpdb->args = null;
$render( (object) array( 'ID' => '42' ) );
ecehc_assert_same( array( 42, 20 ), $wpdb->args, 'render looks up a WP_Post-like object by its ID' );

$GLOBALS['ecehc_test_can'] = false;
$wpdb->args                = null;
ecehc_assert_same( '', $render( new WC_Order( 43 ) ), 'render outputs nothing without manage_options' );
ecehc_assert_same( null, $wpdb->args, 'render runs no query without manage_options' );

// The suggested next step under a failed email's error.
$GLOBALS['ecehc_test_can'] = true;
$render_row                = static function ( $status, $error ) use ( $render, $wpdb ) {
	$wpdb->rows = array(
		array(
			'created_at'       => '2026-12-28 10:00:00',
			'email_type_label' => 'New order',
			'recipient'        => 'j***@example.com',
			'status'           => $status,
			'error'            => $error,
		),
	);
	return $render( new WC_Order( 45 ) );
};
$row_html = $render_row( 'failed', 'SMTP Error: data not accepted.' );
ecehc_assert_true( false !== strpos( $row_html, 'SMTP Error: data not accepted.' ), 'the panel still shows the error itself' );
ecehc_assert_true( false !== strpos( $row_html, '<p class="description">The mail server did not accept the message.' ), 'the panel shows the hint for a failed email' );
ecehc_assert_true( false !== strpos( $render_row( 'failed', 'SMTP Error: Could not authenticate.' ), 'refused the sign-in' ), 'the panel shows the existing hints too' );
ecehc_assert_true( false === strpos( $render_row( 'failed', '550 5.7.1 Message rejected' ), 'class="description"' ), 'no hint for an unrecognised error' );
ecehc_assert_true( false === strpos( $render_row( 'failed', '' ), 'class="description"' ), 'no hint without an error message' );
ecehc_assert_true( false === strpos( $render_row( 'sent', 'SMTP Error: data not accepted.' ), 'class="description"' ), 'no hint for an accepted email' );
$wpdb->rows = array();

// The "Completed order email not in the log" line.
ecehc_assert_true( false === strpos( $html, 'not in the log' ), 'no hint for an order without a completion time' );

$GLOBALS['ecehc_test_can'] = true;
$GLOBALS['ecehc_test_wc_order'] = new Ecehc_Panel_Completed_Order( time() - 2 * HOUR_IN_SECONDS );
$GLOBALS['ecehc_test_wc_emails'] = array( (object) array() );
$wpdb->earlier = null;
ecehc_assert_true( false === strpos( $render( new WC_Order( 44 ) ), 'not in the log' ), 'no hint without a known, enabled Completed email' );

$GLOBALS['ecehc_test_wc_emails'] = array( new Ecehc_Panel_Email( true ) );
ecehc_assert_true( false === strpos( $render( new WC_Order( 44 ) ), 'not in the log' ), 'no hint when the log never held this email before' );
$wpdb->earlier = '7';
ecehc_assert_true( false !== strpos( $render( new WC_Order( 44 ) ), 'Completed order email not in the log' ), 'hint when earlier ones were logged and this one was not' );
ecehc_assert_same( 'customer_completed_order', $wpdb->args[0], 'the earlier-email lookup asks for the Completed order email' );
ecehc_assert_same( gmdate( 'Y-m-d H:i:s', $GLOBALS['ecehc_test_wc_order']->completed ), $wpdb->args[1], 'and only before the completion' );

$GLOBALS['ecehc_test_wc_emails'] = array( new Ecehc_Panel_Email( false ) );
ecehc_assert_true( false === strpos( $render( new WC_Order( 44 ) ), 'not in the log' ), 'no hint when the email is turned off' );

$per_order                          = new Ecehc_Panel_Email(
	static function ( $order ) {
		return null === $order;
	}
);
$GLOBALS['ecehc_test_wc_emails']    = array( $per_order );
ecehc_assert_true( false === strpos( $render( new WC_Order( 44 ) ), 'not in the log' ), 'no hint when a filter turns the email off for this order' );
ecehc_assert_same( null, $per_order->object, 'the shared email object is not changed' );

$GLOBALS['ecehc_test_wc_emails']     = array( new Ecehc_Panel_Email( true ) );
$GLOBALS['ecehc_test_drop_recipient'] = true;
ecehc_assert_true( false === strpos( $render( new WC_Order( 44 ) ), 'not in the log' ), 'no hint when a filter drops the recipient for this order' );

unset( $GLOBALS['ecehc_test_drop_recipient'], $GLOBALS['ecehc_test_wc_order'], $GLOBALS['ecehc_test_wc_emails'] );
unset( $GLOBALS['wpdb'], $GLOBALS['ecehc_test_can'], $GLOBALS['ecehc_test_meta_boxes'] );
