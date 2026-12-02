<?php
/**
 * Plugin Name:       Shrikant Article Engagement – Likes, Guest Comments & Social Sharing
 * Plugin URI:        https://github.com/shrikantgaur/shrikant-article-engagement
 * Description:       Lightweight 1-click likes, email-optional guest comments, and social sharing bar for WordPress articles.
 * Version:           1.1.0
 * Author:            shrikantgaur
 * Author URI:        https://profiles.wordpress.org/shrikantgaur/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       shrikant-article-engagement
 * Domain Path:       /languages
 * Requires at least: 6.5
 * Requires PHP:      8.1
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants.
define( 'SHRIKANT_ARTICLE_ENGAGEMENT_VERSION', '1.1.0' );
define( 'SHRIKANT_ARTICLE_ENGAGEMENT_FILE', __FILE__ );
define( 'SHRIKANT_ARTICLE_ENGAGEMENT_PATH', plugin_dir_path( __FILE__ ) );
define( 'SHRIKANT_ARTICLE_ENGAGEMENT_URL', plugin_dir_url( __FILE__ ) );
define( 'SHRIKANT_ARTICLE_ENGAGEMENT_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Autoload includes classes if needed.
 */
require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'includes/class-plugin.php';

/**
 * Plugin activation hook.
 */
function shrikant_article_engagement_activate() {
	require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'includes/class-settings.php';
	Shrikant_Article_Engagement_Settings::set_defaults();
	require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'includes/class-likes.php';
	require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'includes/class-votes.php';
	Shrikant_Article_Engagement_Votes::maybe_install();
}
register_activation_hook( __FILE__, 'shrikant_article_engagement_activate' );

/**
 * Plugin deactivation hook.
 */
function shrikant_article_engagement_deactivate() {
	// Clean up transients or temporary state if needed.
}
register_deactivation_hook( __FILE__, 'shrikant_article_engagement_deactivate' );

/**
 * Initialize the plugin.
 */
function shrikant_article_engagement_init() {
	$plugin = Shrikant_Article_Engagement_Plugin::get_instance();
	$plugin->run();
}
add_action( 'plugins_loaded', 'shrikant_article_engagement_init' );
