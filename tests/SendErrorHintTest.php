<?php
use CodeSir\EmailHealthCheck\Support\SendErrorHint;

$ecehc_hint = static function ( $error ) {
	return SendErrorHint::for_error( $error );
};

// PHPMailer's own English messages (PHPMailer.php, getTranslations()).
ecehc_assert_same( true, false !== strpos( $ecehc_hint( 'SMTP Error: Could not authenticate.' ), 'sign-in' ), 'sign-in refused' );
ecehc_assert_same( true, false !== strpos( $ecehc_hint( 'SMTP Error: Could not connect to SMTP host. SMTP server error: Failed to connect to server' ), 'connection' ), 'cannot connect' );
ecehc_assert_same( true, false !== strpos( $ecehc_hint( 'SMTP connect() failed. https://github.com/PHPMailer/PHPMailer/wiki/Troubleshooting' ), 'connection' ), 'connect() failed' );
ecehc_assert_same( true, false !== strpos( $ecehc_hint( 'Could not instantiate mail function.' ), 'PHP' ), 'PHP mail function' );

// PHPMailer writes "data", WordPress's WP_PHPMailer (since 6.8) writes "Data".
$ecehc_data_hint = $ecehc_hint( 'SMTP Error: data not accepted.' );
ecehc_assert_same( true, false !== strpos( $ecehc_data_hint, 'did not accept the message' ), 'data not accepted (PHPMailer)' );
ecehc_assert_same( $ecehc_data_hint, $ecehc_hint( 'SMTP Error: Data not accepted.' ), 'data not accepted (WordPress)' );

// Only WordPress's spelling is in core's translations.
$GLOBALS['ecehc_test_translations'] = array( 'SMTP Error: Data not accepted.' => 'Erreur SMTP : données non acceptées.' );
ecehc_assert_same( $ecehc_data_hint, $ecehc_hint( 'Erreur SMTP : données non acceptées.' ), 'data not accepted (translated by WordPress)' );
unset( $GLOBALS['ecehc_test_translations'] );

// OAuth 2.0 codes win over the surrounding sign-in message.
ecehc_assert_same( true, false !== strpos( $ecehc_hint( '{"error":"invalid_grant"}' ), 'client ID or secret' ), 'invalid_grant' );
ecehc_assert_same( true, false !== strpos( $ecehc_hint( 'SMTP Error: Could not authenticate. invalid_client' ), 'client ID or secret' ), 'invalid_client' );

// Anything else gets no hint.
foreach ( array(
	'',
	'450 4.7.1 Try again later',
	'550 5.7.1 Message rejected',
	'SMTP Error: The following recipients failed: j***@example.com',
	'Invalid address: (From): wordpress@localhost',
	'Could not execute: /usr/sbin/sendmail',
	'my_invalid_grants_table is missing',
	'Something went wrong',
) as $ecehc_unknown ) {
	ecehc_assert_same( '', $ecehc_hint( $ecehc_unknown ), 'no hint for: ' . $ecehc_unknown );
}
