<?php
/**
 * Child process for SiteHealthGatingTest.php: a function cannot be redefined, so
 * each wp_mail() scenario needs its own PHP process. Prints JSON.
 *
 * Usage: php site-health-gating.php <log: on|off|unsupported> <wp_mail: core|plugin|dropin>
 */

// Never run from a web request.
'cli' === PHP_SAPI || exit;

require dirname( __DIR__ ) . '/bootstrap.php';

use CodeSir\EmailHealthCheck\Admin\SiteHealth;
use CodeSir\EmailHealthCheck\Log\LogSettings;

list( , $log, $mail ) = $argv;

// ABSPATH is tests/, so core's pluggable.php is the fixture.
define( 'WPINC', 'fixtures/wp-includes' );
define( 'WP_PLUGIN_DIR', __DIR__ . '/plugins' );
define( 'WPMU_PLUGIN_DIR', __DIR__ . '/mu-plugins' );

function get_bloginfo() {
	return 'unsupported' === $GLOBALS['log'] ? '5.8' : '6.0';
}

function trailingslashit( $path ) {
	return rtrim( $path, '/\\' ) . '/';
}

$files = array(
	'core'   => __DIR__ . '/wp-includes/pluggable.php',
	'plugin' => __DIR__ . '/plugins/acme-mailer/wp-mail.php',
	'dropin' => __DIR__ . '/dropin/wp-mail.php',
);
require $files[ $mail ];

update_option(
	LogSettings::OPTION,
	array(
		'enabled'        => 'off' !== $log,
		'retention_days' => 7,
	)
);
set_transient( 'ecehc_plugin_names', array( 'acme-mailer' => 'Acme "Mail" <script>alert(1)</script> & Co' ) );

$tests  = ( new SiteHealth() )->add_test( array() );
$direct = $tests['direct'] ?? array();
$result = isset( $direct[ SiteHealth::MAIL_FUNCTION_TEST ] )
	? call_user_func( $direct[ SiteHealth::MAIL_FUNCTION_TEST ]['test'] )
	: null;

echo json_encode(
	array(
		'async'  => array_keys( $tests['async'] ?? array() ),
		'direct' => array_keys( $direct ),
		'result' => $result,
	)
);
