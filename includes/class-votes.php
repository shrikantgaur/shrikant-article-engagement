<?php
/**
 * Votes store for Shrikant Article Engagement (1.1+).
 *
 * One row per visitor per post: +1 (like / helpful) or -1 (not helpful), with an
 * optional reason and note. Counts are recounted from the table after every write
 * and cached in post meta, so two visitors voting at the same moment cannot lose a
 * vote. A visitor is an anonymous random id kept in their browser or app — never a
 * name, email or IP address. The id is hashed before it is stored.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Votes {

	public const DB_VERSION        = '1.1.0';
	public const DB_VERSION_OPTION = '_shrikant_article_engagement_db_version';
	public const META_DOWN_COUNT   = '_shrikant_article_engagement_down_count';
	public const META_LEGACY_LIKES = '_shrikant_article_engagement_legacy_likes';

	/**
	 * Table name.
	 */
	public static function table(): string {
		global $wpdb;
		return $wpdb->prefix . 'shrikant_ae_votes';
	}

	/**
	 * Create or upgrade the table. Safe to call on every load: it only runs when the
	 * stored schema version is older.
	 */
	public static function maybe_install(): void {
		if ( get_option( self::DB_VERSION_OPTION ) === self::DB_VERSION ) {
			return;
		}
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$charset = $wpdb->get_charset_collate();
		$table   = self::table();
		dbDelta(
			"CREATE TABLE {$table} (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				post_id bigint(20) unsigned NOT NULL,
				voter char(64) NOT NULL,
				vote tinyint(4) NOT NULL,
				reason varchar(64) NOT NULL DEFAULT '',
				note varchar(280) NOT NULL DEFAULT '',
				source varchar(8) NOT NULL DEFAULT 'web',
				created_at datetime NOT NULL,
				updated_at datetime NOT NULL,
				PRIMARY KEY  (id),
				UNIQUE KEY post_voter (post_id,voter),
				KEY post_vote (post_id,vote),
				KEY updated_at (updated_at)
			) {$charset};"
		);

		// 1.0 kept only a number per post. Keep those likes as a fixed base so no
		// existing count goes down when the table takes over.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value > 0",
				Shrikant_Article_Engagement_Likes::META_LIKE_COUNT
			)
		);
		foreach ( (array) $rows as $row ) {
			if ( '' === get_post_meta( (int) $row->post_id, self::META_LEGACY_LIKES, true ) ) {
				update_post_meta( (int) $row->post_id, self::META_LEGACY_LIKES, (int) $row->meta_value );
			}
		}
		update_option( self::DB_VERSION_OPTION, self::DB_VERSION, false );
	}

	/**
	 * Turn the id a browser or app sends into what is stored. Accepts 16–64 hex or
	 * dash characters (a UUID or random hex); anything else is refused.
	 *
	 * @param string $raw Raw id from the request.
	 * @return string Empty when invalid.
	 */
	public static function voter_key( string $raw ): string {
		$raw = strtolower( trim( $raw ) );
		if ( ! preg_match( '/^[a-f0-9-]{16,64}$/', $raw ) ) {
			return '';
		}
		return hash_hmac( 'sha256', $raw, wp_salt( 'auth' ) );
	}

	/**
	 * Record, change or remove a vote.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $voter   Stored voter key (from voter_key()).
	 * @param int    $vote    1, -1, or 0 to remove.
	 * @param string $reason  Reason label (not-helpful only).
	 * @param string $note    Free text (not-helpful only), max 280 characters.
	 * @param string $source  'web' or 'app'.
	 * @return array{up:int,down:int,my:int}
	 */
	public static function cast( int $post_id, string $voter, int $vote, string $reason = '', string $note = '', string $source = 'web' ): array {
		global $wpdb;
		$table = self::table();
		$now   = current_time( 'mysql', true );
		if ( 0 === $vote ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->delete( $table, array( 'post_id' => $post_id, 'voter' => $voter ), array( '%d', '%s' ) );
		} else {
			if ( 1 === $vote ) {
				$reason = '';
				$note   = '';
			}
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->query(
				$wpdb->prepare(
					'INSERT INTO %i (post_id, voter, vote, reason, note, source, created_at, updated_at)
					 VALUES (%d, %s, %d, %s, %s, %s, %s, %s)
					 ON DUPLICATE KEY UPDATE vote = VALUES(vote), reason = VALUES(reason), note = VALUES(note), source = VALUES(source), updated_at = VALUES(updated_at)',
					$table, $post_id, $voter, $vote, $reason, $note, $source, $now, $now
				)
			);
		}
		$counts = self::recount( $post_id );
		/**
		 * Fires after a visitor votes. $vote is 1, -1 or 0 (removed).
		 */
		do_action( 'shrikant_article_engagement_voted', $post_id, $vote, $reason, $source );
		return array( 'up' => $counts['up'], 'down' => $counts['down'], 'my' => $vote );
	}

	/**
	 * Count the table and store the result in post meta.
	 *
	 * @param int $post_id Post ID.
	 * @return array{up:int,down:int}
	 */
	public static function recount( int $post_id ): array {
		global $wpdb;
		$table = self::table();
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$row  = $wpdb->get_row( $wpdb->prepare( 'SELECT SUM(vote = 1) AS up, SUM(vote = -1) AS down FROM %i WHERE post_id = %d', $table, $post_id ) );
		$up   = (int) ( $row->up ?? 0 ) + (int) get_post_meta( $post_id, self::META_LEGACY_LIKES, true );
		$down = (int) ( $row->down ?? 0 );
		update_post_meta( $post_id, Shrikant_Article_Engagement_Likes::META_LIKE_COUNT, $up );
		update_post_meta( $post_id, self::META_DOWN_COUNT, $down );
		return array( 'up' => $up, 'down' => $down );
	}

	/**
	 * Counts and this visitor's vote for several posts.
	 *
	 * @param int[]  $post_ids Post IDs.
	 * @param string $voter    Stored voter key, or '' for counts only.
	 * @return array<int,array{up:int,down:int,my:int}>
	 */
	public static function state( array $post_ids, string $voter = '' ): array {
		global $wpdb;
		$out = array();
		foreach ( $post_ids as $id ) {
			$out[ $id ] = array(
				'up'   => Shrikant_Article_Engagement_Likes::get_like_count( $id ),
				'down' => (int) get_post_meta( $id, self::META_DOWN_COUNT, true ),
				'my'   => 0,
			);
		}
		if ( $voter && $post_ids ) {
			$table = self::table();
			$ids   = array_map( 'intval', $post_ids );
			$marks = implode( ',', array_fill( 0, count( $ids ), '%d' ) );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- $marks is one %d per id; the table, the voter and every id are passed in the array.
			$mine = $wpdb->get_results( $wpdb->prepare( "SELECT post_id, vote FROM %i WHERE voter = %s AND post_id IN ({$marks})", array_merge( array( $table, $voter ), $ids ) ) );
			foreach ( (array) $mine as $m ) {
				$out[ (int) $m->post_id ]['my'] = (int) $m->vote;
			}
		}
		return $out;
	}

	/**
	 * The reasons a visitor can pick after "not helpful", from the settings.
	 *
	 * @return string[]
	 */
	public static function reasons(): array {
		$raw   = (string) Shrikant_Article_Engagement_Settings::get( 'down_reasons', '' );
		$lines = array_values( array_filter( array_map( 'trim', explode( "\n", $raw ) ) ) );
		return apply_filters( 'shrikant_article_engagement_down_reasons', array_slice( $lines, 0, 8 ) );
	}

	/**
	 * Delete every vote for a post (used when a post is deleted).
	 *
	 * @param int $post_id Post ID.
	 */
	public static function delete_for_post( int $post_id ): void {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->delete( self::table(), array( 'post_id' => $post_id ), array( '%d' ) );
	}
}
