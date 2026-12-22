<?php
/**
 * "Emails for this order" panel on the WooCommerce order screen.
 *
 * Read-only: it lists what the email log recorded for the order. Only shown to
 * administrators, and only while the email log is on.
 *
 * @package CodeSir\EmailHealthCheck
 */

namespace CodeSir\EmailHealthCheck\Admin;

use CodeSir\EmailHealthCheck\Log\EmailLog;
use CodeSir\EmailHealthCheck\Log\EmailLogger;
use CodeSir\EmailHealthCheck\Log\LogSettings;
use CodeSir\EmailHealthCheck\Support\WooDiagnosis;

defined( 'ABSPATH' ) || exit;

class OrderEmailsPanel {

	const ID = 'ecehc_order_emails';

	public function register(): void {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
	}

	/**
	 * Screen ids of the order edit screen: HPOS and legacy post storage.
	 *
	 * @return string[]
	 */
	public static function screens(): array {
		$screens = array( 'shop_order' );

		if ( function_exists( 'wc_get_page_screen_id' ) ) {
			$screens[] = (string) wc_get_page_screen_id( 'shop-order' );
		}

		return array_values( array_unique( array_filter( $screens ) ) );
	}

	public function add_meta_box(): void {
		if ( ! function_exists( 'wc_get_order' ) || ! current_user_can( 'manage_options' ) || ! EmailLogger::is_enabled() ) {
			return;
		}

		add_meta_box(
			self::ID,
			__( 'Emails for this order', 'ecom-email-health-check' ),
			array( $this, 'render' ),
			self::screens(),
			'normal',
			'default'
		);
	}

	/**
	 * @param mixed $object WC_Order (HPOS) or WP_Post (legacy storage).
	 */
	public function render( $object ): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$order_id = 0;
		if ( is_object( $object ) && method_exists( $object, 'get_id' ) ) {
			$order_id = (int) $object->get_id();
		} elseif ( is_object( $object ) && isset( $object->ID ) ) {
			$order_id = (int) $object->ID;
		}

		$rows = EmailLog::for_order( $order_id );

		/** This filter is documented in includes/Log/EmailLog.php */
		$retention_days = max( 1, (int) apply_filters( 'ecehc_log_retention_days', LogSettings::retention_days() ) );
		$missing_since  = self::missing_completed_since( $order_id, $rows, $retention_days );
		$log_url        = add_query_arg(
			array(
				'page' => AdminPage::MENU_SLUG,
				'tab'  => 'log',
			),
			admin_url( 'admin.php' )
		);

		include ECEHC_PLUGIN_PATH . 'views/order-emails.php';
	}

	/**
	 * When the order was completed (UTC, Y-m-d H:i:s) if its Completed order
	 * email should be in the log and is not; an empty string otherwise.
	 *
	 * @param array<int, array<string, string>> $rows Log rows of the order.
	 */
	private static function missing_completed_since( int $order_id, array $rows, int $retention_days ): string {
		try {
			$order = $order_id > 0 ? wc_get_order( $order_id ) : false;
			if ( ! is_object( $order ) || ! method_exists( $order, 'get_date_completed' ) || ! $order->get_date_completed() ) {
				return '';
			}

			$facts = array(
				'status'        => (string) $order->get_status(),
				'completed_at'  => (int) $order->get_date_completed()->getTimestamp(),
			) + self::completed_email_facts( $order );

			if ( ! WooDiagnosis::completed_email_missing( $facts, $rows, $retention_days, time() ) ) {
				return '';
			}

			$completed = gmdate( 'Y-m-d H:i:s', $facts['completed_at'] );

			// Only if the log has seen this email before: otherwise it was off, or cannot see it.
			return EmailLog::has_order_email_before( WooDiagnosis::COMPLETED_EMAIL, $completed ) ? $completed : '';
		} catch ( \Throwable $e ) {
			return '';
		}
	}

	/**
	 * Whether WooCommerce would send the Completed order email for this order:
	 * stores can turn it off, or drop the recipient, per order through filters.
	 *
	 * @param object $order WC_Order.
	 * @return array{has_recipient: bool, email_enabled: bool}
	 */
	private static function completed_email_facts( $order ): array {
		$facts = array(
			'has_recipient' => false,
			'email_enabled' => false,
		);

		if ( ! function_exists( 'WC' ) ) {
			return $facts;
		}

		foreach ( WC()->mailer()->get_emails() as $email ) {
			if ( isset( $email->id ) && WooDiagnosis::COMPLETED_EMAIL === $email->id ) {
				// A copy, so the mailer's shared object is left as it was.
				$copy            = clone $email;
				$copy->object    = $order;
				$copy->recipient = (string) $order->get_billing_email();

				$facts['email_enabled'] = (bool) $copy->is_enabled();
				$facts['has_recipient'] = '' !== (string) $copy->get_recipient();
				break;
			}
		}

		return $facts;
	}
}
