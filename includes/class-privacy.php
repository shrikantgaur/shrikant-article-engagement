<?php
/**
 * Privacy & GDPR integration for Shrikant Article Engagement.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Privacy {

	/**
	 * Register privacy hooks.
	 */
	public function register_hooks(): void {
		add_action( 'admin_init', array( $this, 'add_privacy_policy_content' ) );
		add_filter( 'wp_privacy_personal_data_exporters', array( $this, 'register_exporter' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( $this, 'register_eraser' ) );
	}

	/**
	 * Add suggested privacy policy content to WordPress privacy guide.
	 */
	public function add_privacy_policy_content(): void {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}

		$content = sprintf(
			'<h2>%s</h2><p>%s</p>',
			esc_html__( 'Shrikant Article Engagement', 'shrikant-article-engagement' ),
			esc_html__( 'When visitors engage with articles on this website using the Shrikant Article Engagement features (Likes, Comments, Sharing), we store lightweight data strictly required for site functionality. Likes by registered users are associated with their user profile. Likes by guest visitors utilize temporary secure cookies. Comment submissions are processed via the native WordPress comment system and respect site moderation rules. We do not store raw IP addresses permanently or transmit engagement data to external third parties.', 'shrikant-article-engagement' )
		);

		wp_add_privacy_policy_content( __( 'Shrikant Article Engagement', 'shrikant-article-engagement' ), $content );
	}

	/**
	 * Register personal data exporter for WP privacy tools.
	 *
	 * @param array $exporters Exporters list.
	 * @return array
	 */
	public function register_exporter( array $exporters ): array {
		$exporters['shrikant-article-engagement'] = array(
			'exporter_friendly_name' => __( 'Shrikant Article Engagement Data', 'shrikant-article-engagement' ),
			'callback'               => array( $this, 'export_user_data' ),
		);
		return $exporters;
	}

	/**
	 * Export user likes data.
	 *
	 * @param string $email_address Email address.
	 * @param int    $page Page index.
	 * @return array
	 */
	public function export_user_data( string $email_address, int $page = 1 ): array {
		$user = get_user_by( 'email', $email_address );
		if ( ! $user ) {
			return array(
				'data' => array(),
				'done' => true,
			);
		}

		$liked_posts = (array) get_user_meta( $user->ID, Shrikant_Article_Engagement_Likes::USER_META_LIKES, true );
		$export_data = array();

		foreach ( $liked_posts as $post_id ) {
			$post_title = get_the_title( $post_id );
			if ( $post_title ) {
				$export_data[] = array(
					'name'  => __( 'Liked Article', 'shrikant-article-engagement' ),
					'value' => sprintf( '%s (ID: %d)', $post_title, $post_id ),
				);
			}
		}

		$items = array();
		if ( ! empty( $export_data ) ) {
			$items[] = array(
				'group_id'    => 'shrikant_article_engagement',
				'group_label' => __( 'Article Likes', 'shrikant-article-engagement' ),
				'item_id'     => 'user-likes-' . $user->ID,
				'data'        => $export_data,
			);
		}

		return array(
			'data' => $items,
			'done' => true,
		);
	}

	/**
	 * Register personal data eraser.
	 *
	 * @param array $erasers Erasers list.
	 * @return array
	 */
	public function register_eraser( array $erasers ): array {
		$erasers['shrikant-article-engagement'] = array(
			'eraser_friendly_name' => __( 'Shrikant Article Engagement Data', 'shrikant-article-engagement' ),
			'callback'             => array( $this, 'erase_user_data' ),
		);
		return $erasers;
	}

	/**
	 * Erase user likes data.
	 *
	 * @param string $email_address Email address.
	 * @param int    $page Page index.
	 * @return array
	 */
	public function erase_user_data( string $email_address, int $page = 1 ): array {
		$user = get_user_by( 'email', $email_address );
		if ( ! $user ) {
			return array(
				'items_removed'  => false,
				'items_retained' => false,
				'messages'       => array(),
				'done'           => true,
			);
		}

		delete_user_meta( $user->ID, Shrikant_Article_Engagement_Likes::USER_META_LIKES );

		return array(
			'items_removed'  => true,
			'items_retained' => false,
			'messages'       => array( __( 'Removed user article likes history.', 'shrikant-article-engagement' ) ),
			'done'           => true,
		);
	}
}
