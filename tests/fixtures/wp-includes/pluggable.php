<?php
/**
 * Stands in for core's pluggable.php in site-health-gating.php.
 */

defined( 'ABSPATH' ) || exit;

function wp_mail() {
	return true;
}
