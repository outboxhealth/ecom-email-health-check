<?php
// Regression test for #152: uninstall.php must delete its options and transients on EVERY site of a network.

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	define( 'WP_UNINSTALL_PLUGIN', 'ecom-email-health-check/ecom-email-health-check.php' );
}

// Stubs record (blog id, call) pairs into $GLOBALS['ecehc_uninstall_calls'].
$GLOBALS['ecehc_uninstall_calls'] = array();
$GLOBALS['ecehc_uninstall_blog']  = 1;
$GLOBALS['ecehc_uninstall_sites'] = array( 1 );
$GLOBALS['ecehc_uninstall_multi'] = false;
$GLOBALS['ecehc_uninstall_stack'] = array();

if ( ! function_exists( 'ecehc_uninstall_record' ) ) {
	function ecehc_uninstall_record( $call ) {
		$GLOBALS['ecehc_uninstall_calls'][] = array( $GLOBALS['ecehc_uninstall_blog'], $call );
	}
	function is_multisite() {
		return $GLOBALS['ecehc_uninstall_multi'];
	}
	function get_sites( $args = array() ) {
		return $GLOBALS['ecehc_uninstall_sites'];
	}
	function get_current_blog_id() {
		return $GLOBALS['ecehc_uninstall_blog'];
	}
	function switch_to_blog( $id ) {
		$GLOBALS['ecehc_uninstall_stack'][] = $GLOBALS['ecehc_uninstall_blog'];
		$GLOBALS['ecehc_uninstall_blog']    = $id;
	}
	function restore_current_blog() {
		$GLOBALS['ecehc_uninstall_blog'] = array_pop( $GLOBALS['ecehc_uninstall_stack'] );
	}
	function delete_option( $name ) {
		ecehc_uninstall_record( 'option:' . $name );
	}
	function wp_clear_scheduled_hook( $hook ) {
		ecehc_uninstall_record( 'cron:' . $hook );
	}
	function delete_metadata( $type, $id, $key ) {
		ecehc_uninstall_record( 'meta:' . $key );
	}
}
if ( ! function_exists( 'esc_sql' ) ) {
	function esc_sql( $text ) {
		return $text;
	}
}

class Ecehc_Uninstall_Wpdb {
	public $prefix;
	public $options = 'wp_options';

	public function esc_like( $text ) {
		return addcslashes( $text, '_%\\' );
	}

	public function prepare( $sql, $value ) {
		return str_replace( '%s', "'" . $value . "'", $sql );
	}

	// Option names of the current blog that match the query's LIKE pattern ("_" and "%" are wildcards unless escaped).
	public function get_col( $sql ) {
		if ( ! preg_match( "/^SELECT option_name FROM wp_options WHERE option_name LIKE '(.*)'$/", $sql, $like ) ) {
			return array();
		}
		preg_match_all( '/\\\\.|./', $like[1], $tokens );
		$regex = '';
		foreach ( $tokens[0] as $token ) {
			$regex .= '%' === $token ? '.*' : ( '_' === $token ? '.' : preg_quote( substr( $token, -1 ), '/' ) );
		}
		$names = $GLOBALS['ecehc_uninstall_rows'][ $GLOBALS['ecehc_uninstall_blog'] ] ?? array();
		return array_values( preg_grep( '/^' . $regex . '$/', $names ) );
	}

	public function query( $sql ) {
		ecehc_uninstall_record( 'sql:' . $sql );
		return true;
	}
}

// Runs uninstall.php in a function scope; $wpdb is set as a global because the file declares "global $wpdb".
$ecehc_run_uninstall = static function ( array $site_ids, bool $multisite ) {
	$GLOBALS['ecehc_uninstall_calls'] = array();
	$GLOBALS['ecehc_uninstall_sites'] = $site_ids;
	$GLOBALS['ecehc_uninstall_multi'] = $multisite;
	$GLOBALS['ecehc_uninstall_blog']  = 1;
	$GLOBALS['ecehc_uninstall_stack'] = array();
	$GLOBALS['wpdb']                  = new Ecehc_Uninstall_Wpdb();
	// The prefix follows the current blog, like the real $wpdb after switch_to_blog().
	$GLOBALS['wpdb']->prefix = 'wp_';
	( static function () {
		include ECEHC_PLUGIN_PATH . 'uninstall.php';
	} )();
	unset( $GLOBALS['wpdb'] );
	return $GLOBALS['ecehc_uninstall_calls'];
};

$ecehc_count = static function ( array $calls, int $blog, string $call ) {
	return count( array_filter( $calls, static function ( $c ) use ( $blog, $call ) {
		return $c[0] === $blog && $c[1] === $call;
	} ) );
};

$per_site = array(
	'option:ecehc_last_test_email',
	'transient:ecehc_smtp_probe',
	'transient:ecehc_blacklist',
	'transient:ecehc_host_ptr',
	'transient:ecehc_dns_provider',
	'transient:ecehc_redirect_to_dashboard',
	'option:ecehc_db_version',
	'option:ecehc_log_settings',
	'option:ecehc_installed_at',
	'option:ecehc_report_passed',
	'option:ecehc_show_checklist',
	'transient:ecehc_plugin_names',
	'transient:ecehc_log_stats_86400',
	'transient:ecehc_log_stats_604800',
	'cron:ecehc_purge_email_log',
	'sql:DROP TABLE IF EXISTS `wp_ecehc_email_log`',
);
$user_meta = array( 'meta:ecehc_review_prompt', 'meta:ecehc_checklist_hidden', 'meta:ecehc_checklist_saw_log' );

// Test email rate limit: one transient per user, different users on different sites, plus look-alike rows.
$GLOBALS['ecehc_uninstall_rows'] = array(
	1 => array(
		'_transient_ecehc_test_rate_1',
		'_transient_timeout_ecehc_test_rate_1',
		'_transient_ecehc_test_rate_27',
		'_transient_ecehcXtest_rate_1',
		'_transient_other_plugin',
	),
	3 => array( '_transient_ecehc_test_rate_5' ),
);
$rate = array(
	1 => array( 'transient:ecehc_test_rate_1', 'transient:ecehc_test_rate_27' ),
	3 => array( 'transient:ecehc_test_rate_5' ),
);

// Three-site network.
$calls = $ecehc_run_uninstall( array( 1, 2, 3 ), true );
foreach ( array( 1, 2, 3 ) as $blog ) {
	foreach ( $per_site as $call ) {
		ecehc_assert_same( 1, $ecehc_count( $calls, $blog, $call ), "network: blog $blog runs $call once" );
	}
}
foreach ( $user_meta as $call ) {
	$total = count( array_filter( $calls, static function ( $c ) use ( $call ) {
		return $c[1] === $call;
	} ) );
	ecehc_assert_same( 1, $total, "network: $call once in total" );
}

foreach ( $rate as $blog => $expected ) {
	foreach ( $expected as $call ) {
		ecehc_assert_same( 1, $ecehc_count( $calls, $blog, $call ), "network: blog $blog runs $call once" );
	}
}
$rate_calls = array_filter( $calls, static function ( $c ) {
	return 0 === strpos( $c[1], 'transient:ecehc_test_rate_' );
} );
ecehc_assert_same( 3, count( $rate_calls ), 'network: only the rate limit transients of each site, no look-alikes' );

// Single site.
$calls = $ecehc_run_uninstall( array( 1 ), false );
foreach ( $per_site as $call ) {
	ecehc_assert_same( 1, $ecehc_count( $calls, 1, $call ), "single site: $call once" );
}
foreach ( $user_meta as $call ) {
	ecehc_assert_same( 1, $ecehc_count( $calls, 1, $call ), "single site: $call once" );
}
foreach ( $rate[1] as $call ) {
	ecehc_assert_same( 1, $ecehc_count( $calls, 1, $call ), "single site: $call once" );
}
ecehc_assert_same( count( $per_site ) + count( $user_meta ) + count( $rate[1] ), count( $calls ), 'single site: no other calls' );
unset( $GLOBALS['ecehc_uninstall_rows'] );
