<?php
/**
 * One next step for a few well-known send errors.
 *
 * @package CodeSir\EmailHealthCheck
 */

namespace CodeSir\EmailHealthCheck\Support;

defined( 'ABSPATH' ) || exit;

/**
 * Matches the text of a send error to a plain-language hint. Local string
 * matching only, done when the error is shown: nothing is stored or sent.
 */
class SendErrorHint {

	/**
	 * The hint for an error message, or '' when the error is not recognised.
	 *
	 * @param string $error Error message from wp_mail_failed.
	 */
	public static function for_error( string $error ): string {
		if ( '' === $error ) {
			return '';
		}

		// OAuth 2.0 error codes (RFC 6749, section 5.2). Checked first: they are
		// more specific than the sign-in message that may surround them.
		if ( preg_match( '/\binvalid_(?:grant|client)\b/i', $error ) ) {
			return __( 'This usually means a token, client ID or secret for the mail account is wrong, expired or revoked. Check the connection in your mail plugin\'s settings.', 'ecom-email-health-check' );
		}

		if ( self::contains_phpmailer_message( $error, 'SMTP Error: Could not authenticate.' ) ) {
			return __( 'The mail server refused the sign-in. Check the username and password (or app password) in your mail settings.', 'ecom-email-health-check' );
		}

		if ( self::contains_phpmailer_message( $error, 'SMTP Error: Could not connect to SMTP host.' ) || self::contains_phpmailer_message( $error, 'SMTP connect() failed.' ) ) {
			return __( 'Your site could not set up a connection to the mail server. Check the server name, port and encryption setting, and ask your host whether that port is blocked.', 'ecom-email-health-check' );
		}

		if ( self::contains_phpmailer_message( $error, 'Could not instantiate mail function.' ) ) {
			return __( 'PHP\'s mail function did not take the message. This is usually a server setting: check with your host that PHP mail is enabled, or send through an SMTP service.', 'ecom-email-health-check' );
		}

		// Many causes are possible, so the hint names none. Spelled as in WordPress
		// core's string (PHPMailer has a lowercase "data"), so its translation is found.
		if ( self::contains_phpmailer_message( $error, 'SMTP Error: Data not accepted.' ) ) {
			return __( 'The mail server did not accept the message. Look for the server\'s reply in your mail service\'s log: it may say why.', 'ecom-email-health-check' );
		}

		return '';
	}

	/**
	 * Whether the error contains one of PHPMailer's messages, in English (as
	 * PHPMailer writes it) or translated by WordPress (WP_PHPMailer, since 6.8).
	 *
	 * @param string $error   Error message.
	 * @param string $message The message in English, spelled as in WP_PHPMailer.
	 */
	private static function contains_phpmailer_message( string $error, string $message ): bool {
		if ( false !== stripos( $error, $message ) ) {
			return true;
		}

		// WordPress core's own translation, so the default text domain is intended.
		$translated = __( $message, 'default' ); // phpcs:ignore WordPress.WP.I18n -- looks up core's translation of a PHPMailer message.

		return '' !== $translated && false !== strpos( $error, $translated );
	}
}
