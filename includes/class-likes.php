<?php
/**
 * Likes for Shrikant Article Engagement.
 *
 * Since 1.1 votes live in their own table (see class-votes.php) and the front end
 * talks to the REST API (class-rest.php). This class keeps the count helpers and the
 * 1.0 admin-ajax endpoint, which now writes to the same table, so a page cached
 * before the update still counts correctly.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Likes {

	public const META_LIKE_COUNT = '_shrikant_article_engagement_like_count';
	public const USER_META_LIKES = '_shrikant_article_engagement_liked_posts';
	public const VOTER_COOKIE    = 'shrikant_ae_vid';

	/**
	 * Register hooks.
	 */
	public function register_hooks(): void {
		add_action( 'wp_ajax_shrikant_ae_toggle_like', array( $this, 'ajax_toggle_like' ) );
		add_action( 'wp_ajax_nopriv_shrikant_ae_toggle_like', array( $this, 'ajax_toggle_like' ) );
		add_action( 'before_delete_post', array( 'Shrikant_Article_Engagement_Votes', 'delete_for_post' ) );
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
	 * Whether this visitor has liked the post, as known on the server.
	 *
	 * Pages are often served from a full-page cache, so the button is rendered
	 * neutral and the browser fills in the visitor's own state after load. This
	 * stays for themes that call it directly.
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	public static function has_user_liked( int $post_id ): bool {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$raw   = isset( $_COOKIE[ self::VOTER_COOKIE ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ self::VOTER_COOKIE ] ) ) : '';
		$voter = Shrikant_Article_Engagement_Votes::voter_key( $raw );
		if ( ! $voter ) {
			return false;
		}
		$state = Shrikant_Article_Engagement_Votes::state( array( $post_id ), $voter );
		return 1 === ( $state[ $post_id ]['my'] ?? 0 );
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
	 * 1.0 admin-ajax endpoint, kept for pages cached before the update. Toggles a like
	 * for the visitor id in the shrikant_ae_vid cookie.
	 */
	public function ajax_toggle_like(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! Shrikant_Article_Engagement_Security::verify_nonce( $nonce ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed. Please refresh the page.', 'shrikant-article-engagement' ) ), 403 );
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		$post_id = isset( $_POST['post_id'] ) ? (int) $_POST['post_id'] : 0;
		if ( ! Shrikant_Article_Engagement_Rest::votable( $post_id ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid article.', 'shrikant-article-engagement' ) ), 404 );
		}
		if ( Shrikant_Article_Engagement_Settings::get( 'rate_limiting_enabled', true ) ) {
			if ( ! Shrikant_Article_Engagement_Rate_Limiter::check_rate_limit( 'vote', 30, 1 ) ) {
				wp_send_json_error( array( 'message' => __( 'Too many requests. Please wait a moment.', 'shrikant-article-engagement' ) ), 429 );
			}
			Shrikant_Article_Engagement_Rate_Limiter::record_action( 'vote', 1 );
		}
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$raw = isset( $_COOKIE[ self::VOTER_COOKIE ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ self::VOTER_COOKIE ] ) ) : '';
		if ( ! Shrikant_Article_Engagement_Votes::voter_key( $raw ) ) {
			$raw = bin2hex( random_bytes( 16 ) );
			setcookie( self::VOTER_COOKIE, $raw, time() + 2 * YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), false );
		}
		$voter = Shrikant_Article_Engagement_Votes::voter_key( $raw );
		$now   = Shrikant_Article_Engagement_Votes::state( array( $post_id ), $voter )[ $post_id ]['my'] ?? 0;
		$s     = Shrikant_Article_Engagement_Votes::cast( $post_id, $voter, 1 === $now ? 0 : 1 );

		$like_text  = Shrikant_Article_Engagement_Settings::get( 'like_text', __( 'Like', 'shrikant-article-engagement' ) );
		$liked_text = Shrikant_Article_Engagement_Settings::get( 'liked_text', __( 'Liked', 'shrikant-article-engagement' ) );
		wp_send_json_success(
			array(
				'count'           => $s['up'],
				'count_formatted' => self::format_count( $s['up'] ),
				'liked'           => 1 === $s['my'],
				'btn_text'        => 1 === $s['my'] ? $liked_text : $like_text,
			)
		);
	}
}
