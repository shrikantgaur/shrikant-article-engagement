<?php
/**
 * Validation utility for Shrikant Article Engagement.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Validation {

	/**
	 * Validate author name.
	 *
	 * @param string $name Name value.
	 * @return WP_Error|string Returns sanitized name or WP_Error.
	 */
	public static function validate_name( string $name ): WP_Error|string {
		$trimmed = trim( sanitize_text_field( $name ) );
		$length  = mb_strlen( $trimmed, 'UTF-8' );

		if ( 0 === $length ) {
			return new WP_Error(
				'empty_name',
				__( 'Please enter your name.', 'shrikant-article-engagement' )
			);
		}

		if ( $length < 2 ) {
			return new WP_Error(
				'name_too_short',
				__( 'Name must be at least 2 characters.', 'shrikant-article-engagement' )
			);
		}

		if ( $length > 60 ) {
			return new WP_Error(
				'name_too_long',
				__( 'Name cannot exceed 60 characters.', 'shrikant-article-engagement' )
			);
		}

		return $trimmed;
	}

	/**
	 * Validate email address according to plugin email requirement mode.
	 *
	 * @param string $email Email input.
	 * @param string $mode 'required' | 'optional' | 'disabled'.
	 * @return WP_Error|string Returns sanitized email or WP_Error.
	 */
	public static function validate_email( string $email, string $mode = 'optional' ): WP_Error|string {
		$trimmed = trim( sanitize_email( $email ) );

		if ( 'disabled' === $mode ) {
			return '';
		}

		if ( 'required' === $mode ) {
			if ( empty( $trimmed ) || ! is_email( $trimmed ) ) {
				return new WP_Error(
					'invalid_email',
					__( 'Please enter a valid email address.', 'shrikant-article-engagement' )
				);
			}
			return $trimmed;
		}

		// 'optional' mode: If valid email supplied, keep it. Otherwise default to empty string so comment is never blocked.
		if ( ! empty( $trimmed ) && is_email( $trimmed ) ) {
			return $trimmed;
		}

		return '';
	}

	/**
	 * Validate comment body content.
	 *
	 * @param string $comment Comment text.
	 * @param int    $min_length Minimum character limit.
	 * @param int    $max_length Maximum character limit.
	 * @return WP_Error|string Returns sanitized comment text or WP_Error.
	 */
	public static function validate_comment( string $comment, int $min_length = 2, int $max_length = 2000 ): WP_Error|string {
		$trimmed = trim( $comment );
		$length  = mb_strlen( $trimmed, 'UTF-8' );

		if ( 0 === $length ) {
			return new WP_Error(
				'empty_comment',
				__( 'Please enter a comment.', 'shrikant-article-engagement' )
			);
		}

		if ( $length < $min_length ) {
			return new WP_Error(
				'comment_too_short',
				sprintf(
					/* translators: %d: Minimum character length */
					__( 'Comment must be at least %d characters long.', 'shrikant-article-engagement' ),
					$min_length
				)
			);
		}

		if ( $length > $max_length ) {
			return new WP_Error(
				'comment_too_long',
				sprintf(
					/* translators: %d: Maximum character length */
					__( 'Comment cannot exceed %d characters.', 'shrikant-article-engagement' ),
					$max_length
				)
			);
		}

		return $trimmed;
	}
}
