<?php
/**
 * Lets a test decide what Support\Dns gets from dns_get_record(). Dns calls it unqualified, so PHP
 * finds this one first. Without a fake set it is the real function.
 */

namespace CodeSir\EmailHealthCheck\Support;

function dns_get_record( $host, $type ) {
	if ( isset( $GLOBALS['ecehc_test_dns'] ) ) {
		$GLOBALS['ecehc_test_dns_queries'][] = $host;
		return call_user_func( $GLOBALS['ecehc_test_dns'], $host, $type );
	}

	return \dns_get_record( $host, $type );
}
