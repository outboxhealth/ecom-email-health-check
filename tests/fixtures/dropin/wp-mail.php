<?php
/**
 * A replaced wp_mail(), for site-health-gating.php.
 */

defined( 'ABSPATH' ) || exit;

function wp_mail() {
	return true;
}
