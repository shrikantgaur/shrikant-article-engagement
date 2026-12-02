<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package Shrikant_Article_Engagement
 */

// If uninstall not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$shrikant_article_engagement_options = get_option( '_shrikant_article_engagement_options', array() );

// Only clean up options and metadata if explicitly configured in settings.
if ( ! empty( $shrikant_article_engagement_options['remove_data_on_uninstall'] ) && true === (bool) $shrikant_article_engagement_options['remove_data_on_uninstall'] ) {
	// Delete main option
	delete_option( '_shrikant_article_engagement_options' );

	// Delete post meta for likes
	delete_post_meta_by_key( '_shrikant_article_engagement_like_count' );
	delete_post_meta_by_key( '_shrikant_article_engagement_down_count' );
	delete_post_meta_by_key( '_shrikant_article_engagement_legacy_likes' );
	delete_option( '_shrikant_article_engagement_db_version' );

	// Delete user meta for likes
	delete_metadata( 'user', 0, '_shrikant_article_engagement_liked_posts', '', true );

	global $wpdb;
	// Votes table (1.1).
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.DirectDatabaseQuery.SchemaChange
	$wpdb->query( 'DROP TABLE IF EXISTS ' . $wpdb->prefix . 'shrikant_ae_votes' );

	// Delete plugin transients
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
			$wpdb->esc_like( '_transient_shrikant_ae_' ) . '%',
			$wpdb->esc_like( '_transient_timeout_shrikant_ae_' ) . '%'
		)
	);
}
