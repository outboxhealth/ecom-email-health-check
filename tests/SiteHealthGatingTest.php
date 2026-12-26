<?php
use CodeSir\EmailHealthCheck\Admin\SiteHealth;

// When add_test() registers the replaced wp_mail() test, and what that test then prints.
$run = static function ( $log, $mail ) {
	$command = implode(
		' ',
		array_map( 'escapeshellarg', array( PHP_BINARY, '-d', 'error_reporting=-1', '-d', 'display_errors=1', __DIR__ . '/fixtures/site-health-gating.php', $log, $mail ) )
	);
	$output  = (string) shell_exec( $command );
	$decoded = json_decode( $output, true );
	ecehc_assert_true( is_array( $decoded ), "$log/$mail: the child process returns JSON, got: $output" );

	return (array) $decoded;
};

$failures = SiteHealth::FAILURES_TEST;
$replaced = SiteHealth::MAIL_FUNCTION_TEST;

// Log off, or not supported: neither direct test, whatever defines wp_mail().
foreach ( array( 'off', 'unsupported' ) as $log ) {
	foreach ( array( 'core', 'plugin' ) as $mail ) {
		$tests = $run( $log, $mail );
		ecehc_assert_same( array(), $tests['direct'] ?? null, "$log/$mail: no direct tests" );
		ecehc_assert_same( array( SiteHealth::TEST ), $tests['async'] ?? null, "$log/$mail: the deliverability test stays" );
	}
}

// Core's wp_mail(): only the failures test.
$tests = $run( 'on', 'core' );
ecehc_assert_same( array( $failures ), $tests['direct'] ?? null, 'core wp_mail(): no replaced note' );

// Replaced by a plugin, or by a file outside the plugins folders.
$sources = array(
	'plugin' => 'Acme &quot;Mail&quot; &lt;script&gt;alert(1)&lt;/script&gt; &amp; Co defines its own wp_mail()',
	'dropin' => 'A file outside the plugins folders defines its own wp_mail()',
);

foreach ( $sources as $mail => $source ) {
	$tests = $run( 'on', $mail );
	ecehc_assert_same( array( $failures, $replaced ), $tests['direct'] ?? null, "$mail: the replaced note is registered" );

	$result = $tests['result'] ?? array();
	ecehc_assert_same( 'good', $result['status'] ?? null, "$mail: information, not a problem" );
	ecehc_assert_true( false !== strpos( $result['description'] ?? '', $source ), "$mail: names the source, escaped" );
	ecehc_assert_true( false === strpos( $result['description'] ?? '', '<script' ), "$mail: no markup from the plugin name" );

	$printed = implode( ' ', array( $result['label'] ?? '', $result['description'] ?? '', $result['actions'] ?? '' ) );
	foreach ( array( dirname( __DIR__ ) . '/', 'fixtures', 'wp-mail.php', 'acme-mailer' ) as $part ) {
		ecehc_assert_true( false === strpos( $printed, $part ), "$mail: the output has no path ($part)" );
	}
}
