<?php
/**
 * Empty DNS answers: "no record" only when lookups demonstrably work.
 */

use CodeSir\EmailHealthCheck\Checks\DmarcCheck;
use CodeSir\EmailHealthCheck\Checks\SpfCheck;
use CodeSir\EmailHealthCheck\Support\Dns;

// The same stub RunChecksApiTest uses; SPF and DMARC need it to work out the From domain.
if ( ! function_exists( 'network_home_url' ) ) {
	function network_home_url() {
		return 'https://shop.example.com';
	}
}

// Dns probes once per request; each scenario starts as a new request.
$ecehc_dns_scenario = static function ( callable $answer ) {
	foreach ( array( 'answers_work', 'lookups_work' ) as $name ) {
		$property = new ReflectionProperty( Dns::class, $name );
		$property->setAccessible( true );
		$property->setValue( null, null );
	}
	$GLOBALS['ecehc_test_dns']         = $answer;
	$GLOBALS['ecehc_test_dns_queries'] = array();
};

// Every lookup answers with nothing (WordPress Playground).
$ecehc_dns_scenario( static function () {
	return array();
} );
ecehc_assert_same( null, Dns::txt_records( 'example.com' ), 'dead DNS: TXT is unavailable' );
ecehc_assert_same( null, Dns::a_records( 'example.com' ), 'dead DNS: A is unavailable' );
ecehc_assert_same( null, Dns::ns_records( 'example.com' ), 'dead DNS: NS is unavailable' );
ecehc_assert_same( null, Dns::ptr_records( '203.0.113.7' ), 'dead DNS: PTR is unavailable' );
ecehc_assert_same( 1, count( array_keys( $GLOBALS['ecehc_test_dns_queries'], 'com.', true ) ), 'the probe runs once per request' );
ecehc_assert_same( 'unknown', ( new SpfCheck() )->run()->get_status(), 'dead DNS: SPF is not checked' );
ecehc_assert_same( 'unknown', ( new DmarcCheck() )->run()->get_status(), 'dead DNS: DMARC is not checked' );

// Lookups work and the domain has no record.
$ecehc_dns_scenario( static function ( $host ) {
	return 'com.' === $host ? array( array( 'target' => 'a.gtld-servers.net' ) ) : array();
} );
ecehc_assert_same( array(), Dns::txt_records( 'example.com' ), 'working DNS: no TXT record' );
ecehc_assert_same( array(), Dns::ptr_records( '203.0.113.7' ), 'working DNS: no PTR record' );
ecehc_assert_same( 'fail', ( new SpfCheck() )->run()->get_status(), 'working DNS: missing SPF still fails' );
ecehc_assert_same( 'fail', ( new DmarcCheck() )->run()->get_status(), 'working DNS: missing DMARC still fails' );

// A domain with records needs no probe.
$ecehc_dns_scenario( static function () {
	return array( array( 'txt' => 'v=spf1 -all' ) );
} );
ecehc_assert_same( array( 'v=spf1 -all' ), Dns::txt_records( 'example.com' ), 'records are returned' );
ecehc_assert_same( array( 'example.com' ), $GLOBALS['ecehc_test_dns_queries'], 'no extra query when there are records' );

unset( $GLOBALS['ecehc_test_dns'], $GLOBALS['ecehc_test_dns_queries'] );
