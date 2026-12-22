<?php
use CodeSir\EmailHealthCheck\Log\EmailLog;
use CodeSir\EmailHealthCheck\Support\WooDiagnosis;

// When the order screen may say the Completed order email is not in the log.

$now     = 1000000000;
$order   = array(
	'status'        => 'completed',
	'completed_at'  => $now - 2 * HOUR_IN_SECONDS,
	'has_recipient' => true,
	'email_enabled' => true,
);
$missing = static function ( array $change = array(), array $rows = array(), int $days = 7 ) use ( $order, $now ) {
	return WooDiagnosis::completed_email_missing( array_merge( $order, $change ), $rows, $days, $now );
};

ecehc_assert_true( $missing(), 'a completed order with no logged email is flagged' );
ecehc_assert_true( $missing( array(), array( array( 'email_type' => 'customer_processing_order' ) ) ), 'other order emails do not count' );
ecehc_assert_true( ! $missing( array( 'status' => 'processing' ) ), 'only completed orders' );
ecehc_assert_true( ! $missing( array( 'has_recipient' => false ) ), 'no billing email, nothing to send' );
ecehc_assert_true( ! $missing( array( 'email_enabled' => false ) ), 'the email is turned off' );
ecehc_assert_true( ! $missing( array( 'completed_at' => 0 ) ), 'unknown completion time' );
ecehc_assert_true( ! $missing( array( 'completed_at' => $now - 60 ) ), 'a queued email gets time to go out' );
ecehc_assert_true( ! $missing( array( 'completed_at' => $now - DAY_IN_SECONDS ), array(), 1 ), 'older than the retention, the row may be purged' );
ecehc_assert_true( ! $missing( array(), array( array( 'email_type' => 'customer_completed_order', 'status' => 'failed' ) ) ), 'a logged failure is already visible in the table' );
ecehc_assert_true( ! $missing( array(), array( array( 'email_type' => 'customer_completed_renewal_order' ) ) ), 'a renewal completed email counts' );
ecehc_assert_true( ! $missing( array(), array_fill( 0, EmailLog::ORDER_LIMIT, array( 'email_type' => 'new_order' ) ) ), 'a cut-off list proves nothing' );
