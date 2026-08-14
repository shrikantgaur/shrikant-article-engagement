<?php
/**
 * Security helper class for Shrikant Article Engagement.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Security {

	public const NONCE_ACTION = 'shrikant_ae_action_nonce';
	public const NONCE_NAME   = 'shrikant_ae_nonce';

	/**
	 * Create nonce token.
	 *
	 * @return string
	 */
	public static function create_nonce(): string {
		return wp_create_nonce( self::NONCE_ACTION );
	}

	/**
	 * Verify nonce token.
	 *
	 * @param string $nonce Token.
	 * @return bool
	 */
	public static function verify_nonce( string $nonce ): bool {
		return (bool) wp_verify_nonce( $nonce, self::NONCE_ACTION );
	}

	/**
	 * Generate signed timestamp payload for form render.
	 *
	 * @return string
	 */
	public static function generate_timestamp_token(): string {
		$time = time();
		$hash = wp_hash( $time . '|shrikant_ae_time', 'shrikant_ae_security' );
		return base64_encode( $time . ':' . $hash );
	}

	/**
	 * Verify submission timestamp token.
	 *
	 * @param string $token Encoded timestamp token.
	 * @param int    $min_seconds Minimum allowed seconds between form render & submit.
	 * @return bool True if valid human timing, false if bot / too fast.
	 */
	public static function verify_timestamp_token( string $token, int $min_seconds = 2 ): bool {
		if ( empty( $token ) ) {
			return false;
		}

		$decoded = base64_decode( $token, true );
		if ( false === $decoded || ! str_contains( $decoded, ':' ) ) {
			return false;
		}

		list( $timestamp, $hash ) = explode( ':', $decoded, 2 );
		$timestamp = (int) $timestamp;

		$expected_hash = wp_hash( $timestamp . '|shrikant_ae_time', 'shrikant_ae_security' );
		if ( ! hash_equals( $expected_hash, $hash ) ) {
			return false;
		}

		$elapsed = time() - $timestamp;

		if ( $elapsed < $min_seconds ) {
			return false;
		}

		// Expire forms older than 24 hours
		if ( $elapsed > DAY_IN_SECONDS ) {
			return false;
		}

		return true;
	}

	/**
	 * Verify honeypot field.
	 *
	 * @param string $honeypot_value Value submitted in hidden honeypot field.
	 * @return bool True if clean (field is empty), false if bot filled it.
	 */
	public static function verify_honeypot( string $honeypot_value ): bool {
		return empty( trim( $honeypot_value ) );
	}
}
