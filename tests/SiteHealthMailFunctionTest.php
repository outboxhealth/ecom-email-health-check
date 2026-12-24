<?php
use CodeSir\EmailHealthCheck\Admin\SiteHealth;
use CodeSir\EmailHealthCheck\Support\SmtpDetector;

// The Site Health note for a replaced wp_mail(). PluginLocator needs the plugin directories.
if ( ! defined( 'WP_PLUGIN_DIR' ) ) {
	define( 'WP_PLUGIN_DIR', '/srv/wp-content/plugins' );
}
if ( ! defined( 'WPMU_PLUGIN_DIR' ) ) {
	define( 'WPMU_PLUGIN_DIR', '/srv/wp-content/mu-plugins' );
}
if ( ! function_exists( 'esc_html' ) ) {
	function esc_html( $text ) {
		return htmlspecialchars( (string) $text, ENT_QUOTES );
	}
}
if ( ! function_exists( 'trailingslashit' ) ) {
	function trailingslashit( $path ) {
		return rtrim( $path, '/\\' ) . '/';
	}
}

$health = new SiteHealth();

set_transient( 'ecehc_plugin_names', array( 'acme-mailer' => 'Acme <Mailer>' ) );

$result = $health->mail_function_result( WP_PLUGIN_DIR . '/acme-mailer/mail.php' );
ecehc_assert_same( 'good', $result['status'], 'a replaced wp_mail() is information, not a problem' );
ecehc_assert_same( SiteHealth::MAIL_FUNCTION_TEST, $result['test'], 'the result names its test' );
ecehc_assert_true( false !== strpos( $result['description'], 'Acme &lt;Mailer&gt;' ), 'the plugin is named, escaped' );
ecehc_assert_true( false !== strpos( $result['description'], 'may not appear in the email log' ), 'the description says mail may be missing' );

$result = $health->mail_function_result( '/srv/wp-content/db.php' );
ecehc_assert_true( false !== strpos( $result['description'], 'A file outside the plugins folders' ), 'a file outside the plugins folders is not attributed to a plugin' );
ecehc_assert_true( false === strpos( $result['description'], '/srv/' ), 'no server path is shown' );
