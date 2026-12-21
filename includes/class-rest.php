<?php
/**
 * REST API for likes and "was this helpful?" votes (1.1+). Used by the front end
 * and by apps.
 *
 *   GET  /wp-json/shrikant-ae/v1/state?ids=12,34         counts (+ your vote)
 *   POST /wp-json/shrikant-ae/v1/vote  {post_id, vote, reason?, note?}
 *   GET  /wp-json/shrikant-ae/v1/form-token               fresh comment-form timestamp (1.1.1+)
 *
 * The visitor is identified by the X-SAE-Voter header: an anonymous random id the
 * browser or app keeps (16–64 hex characters). No nonce is needed, so votes keep
 * working on pages served from a full-page cache; a request from another site is
 * refused by its Origin header, and votes are rate limited.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Rest {

	public const NS = 'shrikant-ae/v1';

	/**
	 * Register hooks.
	 */
	public function register_hooks(): void {
		add_action( 'rest_api_init', array( $this, 'routes' ) );
	}

	/**
	 * Register routes.
	 */
	public function routes(): void {
		register_rest_route(
			self::NS,
			'/state',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_state' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'ids' => array( 'required' => true, 'type' => 'string' ),
				),
			)
		);
		register_rest_route(
			self::NS,
			'/vote',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'post_vote' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'post_id' => array( 'required' => true, 'type' => 'integer' ),
					'vote'    => array( 'required' => true, 'type' => 'integer', 'enum' => array( -1, 0, 1 ) ),
					'reason'  => array( 'type' => 'string', 'default' => '' ),
					'note'    => array( 'type' => 'string', 'default' => '' ),
				),
			)
		);
		register_rest_route(
			self::NS,
			'/form-token',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_form_token' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	/**
	 * GET /form-token: a fresh timestamp token for the comment form.
	 *
	 * The token printed in the form is as old as the page, and a page from a
	 * full-page cache can be older than the token may be (24 hours). The front end
	 * swaps in this one when the visitor starts on the form.
	 */
	public function get_form_token(): WP_REST_Response {
		$this->no_cache();
		return $this->reply( array( 'token' => Shrikant_Article_Engagement_Security::generate_timestamp_token() ) );
	}

	/**
	 * Never let a page or REST cache store these answers.
	 */
	private function no_cache(): void {
		// LiteSpeed Cache's own hook (its name is theirs, not ours): skip caching this response.
		do_action( 'litespeed_control_set_nocache', 'shrikant-article-engagement vote state' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
		}
	}

	/**
	 * A response with no-store headers.
	 *
	 * @param mixed $data   Body.
	 * @param int   $status HTTP status.
	 */
	private function reply( $data, int $status = 200 ): WP_REST_Response {
		$r = new WP_REST_Response( $data, $status );
		$r->header( 'Cache-Control', 'no-store, max-age=0' );
		return $r;
	}

	/**
	 * Voter key from the request header, or ''.
	 *
	 * @param WP_REST_Request $req Request.
	 */
	private function voter( WP_REST_Request $req ): string {
		return Shrikant_Article_Engagement_Votes::voter_key( (string) $req->get_header( 'x_sae_voter' ) );
	}

	/**
	 * Whether votes can be cast on this post.
	 *
	 * @param int $post_id Post ID.
	 */
	public static function votable( int $post_id ): bool {
		$post = get_post( $post_id );
		return $post && 'publish' === $post->post_status && empty( $post->post_password )
			&& Shrikant_Article_Engagement_Settings::get( 'enable_likes', true )
			&& Shrikant_Article_Engagement_Renderer::is_enabled_for_post( $post_id );
	}

	/**
	 * The public shape of one post's counts.
	 *
	 * @param int   $id Post ID.
	 * @param array $s  State from Votes::state().
	 */
	private function shape( int $id, array $s ): array {
		$min   = (int) Shrikant_Article_Engagement_Settings::get( 'count_min', 0 );
		$show  = Shrikant_Article_Engagement_Settings::get( 'show_like_count', true ) && $s['up'] >= $min;
		return array(
			'post_id'    => $id,
			'up'         => $s['up'],
			'up_label'   => Shrikant_Article_Engagement_Likes::format_count( $s['up'] ),
			'show_count' => (bool) $show,
			'my'         => $s['my'],
		);
	}

	/**
	 * GET /state.
	 *
	 * @param WP_REST_Request $req Request.
	 */
	public function get_state( WP_REST_Request $req ): WP_REST_Response {
		$this->no_cache();
		$ids = array_slice( array_unique( array_filter( array_map( 'absint', explode( ',', (string) $req->get_param( 'ids' ) ) ) ) ), 0, 50 );
		$ids = array_values( array_filter( $ids, array( __CLASS__, 'votable' ) ) );
		$out = array();
		foreach ( Shrikant_Article_Engagement_Votes::state( $ids, $this->voter( $req ) ) as $id => $s ) {
			$out[] = $this->shape( (int) $id, $s );
		}
		return $this->reply( array( 'posts' => $out ) );
	}

	/**
	 * POST /vote.
	 *
	 * @param WP_REST_Request $req Request.
	 */
	public function post_vote( WP_REST_Request $req ): WP_REST_Response {
		$this->no_cache();

		// A browser on another site sends its own Origin: refuse it. Apps send none.
		$origin = (string) $req->get_header( 'origin' );
		if ( $origin && wp_parse_url( $origin, PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
			return $this->reply( array( 'message' => __( 'Votes from other sites are not accepted.', 'shrikant-article-engagement' ) ), 403 );
		}
		$voter = $this->voter( $req );
		if ( ! $voter ) {
			return $this->reply( array( 'message' => __( 'Missing visitor id.', 'shrikant-article-engagement' ) ), 400 );
		}
		$post_id = (int) $req->get_param( 'post_id' );
		if ( ! self::votable( $post_id ) ) {
			return $this->reply( array( 'message' => __( 'Invalid article.', 'shrikant-article-engagement' ) ), 404 );
		}
		$vote = (int) $req->get_param( 'vote' );
		if ( -1 === $vote && 'helpful' !== Shrikant_Article_Engagement_Settings::get( 'vote_style', 'like' ) ) {
			return $this->reply( array( 'message' => __( 'Not-helpful votes are switched off.', 'shrikant-article-engagement' ) ), 400 );
		}
		if ( Shrikant_Article_Engagement_Settings::get( 'rate_limiting_enabled', true ) ) {
			if ( ! Shrikant_Article_Engagement_Rate_Limiter::check_rate_limit( 'vote', 30, 1 ) ) {
				return $this->reply( array( 'message' => __( 'Too many requests. Please wait a moment.', 'shrikant-article-engagement' ) ), 429 );
			}
			Shrikant_Article_Engagement_Rate_Limiter::record_action( 'vote', 1 );
		}

		$reason = '';
		$note   = '';
		if ( -1 === $vote ) {
			$r       = sanitize_text_field( (string) $req->get_param( 'reason' ) );
			$reason  = in_array( $r, Shrikant_Article_Engagement_Votes::reasons(), true ) ? $r : '';
			$note    = trim( sanitize_textarea_field( (string) $req->get_param( 'note' ) ) );
			// A note is for telling us what was missing; links are where spam lives.
			if ( preg_match( '~https?://|www\.|\[url~i', $note ) ) {
				$note = '';
			}
			$note = mb_substr( $note, 0, 280 );
		}
		$source = 'app' === strtolower( (string) $req->get_header( 'x_sae_client' ) ) ? 'app' : 'web';

		$s = Shrikant_Article_Engagement_Votes::cast( $post_id, $voter, $vote, $reason, $note, $source );
		return $this->reply( $this->shape( $post_id, $s ) );
	}
}
