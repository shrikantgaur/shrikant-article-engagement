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

	// Delete user meta for likes
	delete_metadata( 'user', 0, '_shrikant_article_engagement_liked_posts', '', true );

	// Delete plugin transients
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
			$wpdb->esc_like( '_transient_shrikant_ae_' ) . '%',
			$wpdb->esc_like( '_transient_timeout_shrikant_ae_' ) . '%'
		)
	);
}
