<?php
/**
 * The order an Email Log row belongs to, for the log list.
 *
 * @package CodeSir\EmailHealthCheck
 */

namespace CodeSir\EmailHealthCheck\Admin;

defined( 'ABSPATH' ) || exit;

class OrderLink {

	/**
	 * Order number and, for a user who can open the order, its edit URL. Read
	 * through WooCommerce, so it works with HPOS and legacy post storage.
	 *
	 * @param int $order_id Order id stored in the log, 0 when there is none.
	 * @return array{number: string, url: string}|null Null without an order, or if WooCommerce cannot load it.
	 */
	public static function for_id( int $order_id ): ?array {
		if ( $order_id < 1 || ! function_exists( 'wc_get_order' ) ) {
			return null;
		}

		try {
			$order = wc_get_order( $order_id );
			// Refunds have no order number.
			if ( ! is_object( $order ) || ! method_exists( $order, 'get_order_number' ) ) {
				return null;
			}

			// The same rule WooCommerce applies to its order edit screen with HPOS, which also refuses trashed orders.
			$can_open = 'trash' !== $order->get_status()
				&& ( current_user_can( 'edit_shop_order', $order_id ) || current_user_can( 'manage_woocommerce' ) );

			return array(
				'number' => (string) $order->get_order_number(),
				'url'    => $can_open ? (string) $order->get_edit_order_url() : '',
			);
		} catch ( \Throwable $e ) {
			return null;
		}
	}
}
