<?php
/**
 * Likes management class for Shrikant Article Engagement.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Likes {

	public const META_LIKE_COUNT = '_shrikant_article_engagement_like_count';
	public const USER_META_LIKES = '_shrikant_article_engagement_liked_posts';

	/**
	 * Register hooks.
	 */
	public function register_hooks(): void {
		add_action( 'wp_ajax_shrikant_ae_toggle_like', array( $this, 'ajax_toggle_like' ) );
		add_action( 'wp_ajax_nopriv_shrikant_ae_toggle_like', array( $this, 'ajax_toggle_like' ) );
	}

	/**
	 * Get total like count for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	public static function get_like_count( int $post_id ): int {
		$count = (int) get_post_meta( $post_id, self::META_LIKE_COUNT, true );
		$count = apply_filters( 'shrikant_article_engagement_like_count', max( 0, $count ), $post_id );
		return max( 0, (int) $count );
	}

	/**
	 * Check if current user or guest has liked the post.
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	public static function has_user_liked( int $post_id ): bool {
		if ( is_user_logged_in() ) {
			$user_id     = get_current_user_id();
			$liked_posts = (array) get_user_meta( $user_id, self::USER_META_LIKES, true );
			return in_array( $post_id, $liked_posts, true );
		}

		// Guest user cookie check
		$cookie_name = 'shrikant_ae_liked_' . $post_id;
		return ! empty( $_COOKIE[ $cookie_name ] );
	}

	/**
	 * Format like count for display (e.g. 1.2k, 126).
	 *
	 * @param int $count Like count.
	 * @return string
	 */
	public static function format_count( int $count ): string {
		if ( $count >= 1000000 ) {
			return round( $count / 1000000, 1 ) . 'M';
		}
		if ( $count >= 1000 ) {
			return round( $count / 1000, 1 ) . 'k';
		}
		return (string) $count;
	}

	/**
	 * AJAX handler for toggling Like state.
	 */
	public function ajax_toggle_like(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! Shrikant_Article_Engagement_Security::verify_nonce( $nonce ) ) {
			wp_send_json_error(
				array( 'message' => __( 'Security check failed. Please refresh the page.', 'shrikant-article-engagement' ) ),
				403
			);
		}

		// Check if likes are enabled
		if ( ! Shrikant_Article_Engagement_Settings::get( 'enable_likes', true ) ) {
			wp_send_json_error(
				array( 'message' => __( 'Likes are currently disabled.', 'shrikant-article-engagement' ) ),
				400
			);
		}

		// Validate Post ID
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$post_id = isset( $_POST['post_id'] ) ? (int) $_POST['post_id'] : 0;
		$post    = get_post( $post_id );
		if ( ! $post || 'publish' !== $post->post_status ) {
			wp_send_json_error(
				array( 'message' => __( 'Invalid article.', 'shrikant-article-engagement' ) ),
				404
			);
		}

		// Rate limiting check
		if ( Shrikant_Article_Engagement_Settings::get( 'rate_limiting_enabled', true ) ) {
			if ( ! Shrikant_Article_Engagement_Rate_Limiter::check_rate_limit( 'like', 30, 1 ) ) {
				wp_send_json_error(
					array( 'message' => __( 'Too many requests. Please wait a moment.', 'shrikant-article-engagement' ) ),
					429
				);
			}
			Shrikant_Article_Engagement_Rate_Limiter::record_action( 'like', 1 );
		}

		$current_count = self::get_like_count( $post_id );
		$is_liked      = self::has_user_liked( $post_id );

		if ( $is_liked ) {
			// Unlike operation
			$new_count = max( 0, $current_count - 1 );
			update_post_meta( $post_id, self::META_LIKE_COUNT, $new_count );

			if ( is_user_logged_in() ) {
				$user_id     = get_current_user_id();
				$liked_posts = (array) get_user_meta( $user_id, self::USER_META_LIKES, true );
				$liked_posts = array_diff( $liked_posts, array( $post_id ) );
				update_user_meta( $user_id, self::USER_META_LIKES, array_values( $liked_posts ) );
			}

			// Clear cookie response
			setcookie( 'shrikant_ae_liked_' . $post_id, '', time() - 3600, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
			$now_liked = false;
		} else {
			// Like operation
			$new_count = $current_count + 1;
			update_post_meta( $post_id, self::META_LIKE_COUNT, $new_count );

			if ( is_user_logged_in() ) {
				$user_id     = get_current_user_id();
				$liked_posts = (array) get_user_meta( $user_id, self::USER_META_LIKES, true );
				if ( ! in_array( $post_id, $liked_posts, true ) ) {
					$liked_posts[] = $post_id;
					update_user_meta( $user_id, self::USER_META_LIKES, array_values( $liked_posts ) );
				}
			}

			// Set cookie response (valid for 1 year)
			setcookie( 'shrikant_ae_liked_' . $post_id, '1', time() + YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
			$now_liked = true;
		}

		$like_text  = Shrikant_Article_Engagement_Settings::get( 'like_text', __( 'Like', 'shrikant-article-engagement' ) );
		$liked_text = Shrikant_Article_Engagement_Settings::get( 'liked_text', __( 'Liked', 'shrikant-article-engagement' ) );

		wp_send_json_success(
			array( 'count'           => $new_count,
				'count_formatted' => self::format_count( $new_count ),
				'liked'           => $now_liked,
				'btn_text'        => $now_liked ? $liked_text : $like_text,
				'message'         => $now_liked ? __( 'Article liked!', 'shrikant-article-engagement' ) : __( 'Article unliked.', 'shrikant-article-engagement' ),
			)
		);
	}
}
