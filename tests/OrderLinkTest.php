<?php
/**
 * The order shown for an Email Log row.
 */

use CodeSir\EmailHealthCheck\Admin\OrderLink;

if ( ! function_exists( 'current_user_can' ) ) {
	function current_user_can( $cap, ...$args ) {
		$GLOBALS['ecehc_test_caps'][] = array_merge( array( $cap ), $args );
		return ! empty( $GLOBALS['ecehc_test_can'] );
	}
}

class Ecehc_Link_Order {
	public $status = 'processing';

	public function get_status() {
		return $this->status;
	}

	public function get_order_number() {
		return 'A-77';
	}

	public function get_edit_order_url() {
		return 'http://example.test/wp-admin/admin.php?page=wc-orders&action=edit&id=77';
	}
}

if ( ! function_exists( 'wc_get_order' ) ) {
	function wc_get_order( $id ) {
		return $GLOBALS['ecehc_test_wc_order'] ?? false;
	}
}

$GLOBALS['ecehc_test_wc_order'] = new Ecehc_Link_Order();
$GLOBALS['ecehc_test_can']      = true;

ecehc_assert_same( null, OrderLink::for_id( 0 ), 'no order for a row without an order id' );
ecehc_assert_same(
	array(
		'number' => 'A-77',
		'url'    => 'http://example.test/wp-admin/admin.php?page=wc-orders&action=edit&id=77',
	),
	OrderLink::for_id( 77 ),
	'number and edit URL come from the WooCommerce order'
);

$GLOBALS['ecehc_test_can']  = false;
$GLOBALS['ecehc_test_caps'] = array();
ecehc_assert_same(
	array(
		'number' => 'A-77',
		'url'    => '',
	),
	OrderLink::for_id( 77 ),
	'no link for a user who cannot open the order'
);
ecehc_assert_same(
	array( array( 'edit_shop_order', 77 ), array( 'manage_woocommerce' ) ),
	$GLOBALS['ecehc_test_caps'],
	'the order capability is checked for this order, then manage_woocommerce'
);

$GLOBALS['ecehc_test_can']              = true;
$GLOBALS['ecehc_test_wc_order']->status = 'trash';
ecehc_assert_same( '', OrderLink::for_id( 77 )['url'], 'no link to a trashed order' );

$GLOBALS['ecehc_test_wc_order'] = false;
ecehc_assert_same( null, OrderLink::for_id( 77 ), 'a deleted order shows nothing' );

$GLOBALS['ecehc_test_wc_order'] = new stdClass();
ecehc_assert_same( null, OrderLink::for_id( 77 ), 'an object without an order number (a refund) shows nothing' );

unset( $GLOBALS['ecehc_test_wc_order'], $GLOBALS['ecehc_test_can'], $GLOBALS['ecehc_test_caps'] );
