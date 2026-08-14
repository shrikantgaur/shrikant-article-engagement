<?php
/**
 * Rate Limiter utility for Shrikant Article Engagement.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Rate_Limiter {

	/**
	 * Get an anonymized identifier for the current visitor.
	 *
	 * @return string Hashed identifier.
	 */
	public static function get_visitor_hash(): string {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '127.0.0.1';
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
		return wp_hash( $ip . '|' . $ua, 'shrikant_ae_rate_limit' );
	}

	/**
	 * Check if visitor exceeds rate limit.
	 *
	 * @param string $action Action key (e.g. 'comment', 'like').
	 * @param int    $max_requests Maximum allowed requests within window.
	 * @param int    $window_minutes Time window in minutes.
	 * @return bool True if allowed, false if limit exceeded.
	 */
	public static function check_rate_limit( string $action = 'comment', int $max_requests = 3, int $window_minutes = 5 ): bool {
		$hash          = self::get_visitor_hash();
		$transient_key = 'shrikant_ae_rl_' . substr( md5( $action . '_' . $hash ), 0, 20 );

		$current_count = (int) get_transient( $transient_key );

		if ( $current_count >= $max_requests ) {
			return false;
		}

		return true;
	}

	/**
	 * Increment action count for rate limiter.
	 *
	 * @param string $action Action key.
	 * @param int    $window_minutes Time window in minutes.
	 * @return void
	 */
	public static function record_action( string $action = 'comment', int $window_minutes = 5 ): void {
		$hash          = self::get_visitor_hash();
		$transient_key = 'shrikant_ae_rl_' . substr( md5( $action . '_' . $hash ), 0, 20 );

		$current_count = (int) get_transient( $transient_key );
		$new_count     = $current_count + 1;
		$expiration    = max( 60, $window_minutes * MINUTE_IN_SECONDS );

		set_transient( $transient_key, $new_count, $expiration );
	}
}
