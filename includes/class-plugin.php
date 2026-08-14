<?php
/**
 * Main Orchestrator Class for Shrikant Article Engagement.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Plugin {

	/**
	 * Instance reference.
	 *
	 * @var Shrikant_Article_Engagement_Plugin|null
	 */
	private static ?Shrikant_Article_Engagement_Plugin $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return Shrikant_Article_Engagement_Plugin
	 */
	public static function get_instance(): Shrikant_Article_Engagement_Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->include_files();
	}

	/**
	 * Load dependency files.
	 */
	private function include_files(): void {
		require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'includes/class-settings.php';
		require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'includes/class-validation.php';
		require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'includes/class-security.php';
		require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'includes/class-rate-limiter.php';
		require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'includes/class-comments.php';
		require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'includes/class-likes.php';
		require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'includes/class-sharing.php';
		require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'includes/class-renderer.php';
		require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'includes/class-privacy.php';

		if ( is_admin() ) {
			require_once SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'admin/class-admin.php';
		}
	}

	/**
	 * Run plugin initialization and register hooks.
	 */
	public function run(): void {
		// Register frontend enqueues
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_public_assets' ) );

		// Initialize sub-components
		( new Shrikant_Article_Engagement_Comments() )->register_hooks();
		( new Shrikant_Article_Engagement_Likes() )->register_hooks();
		( new Shrikant_Article_Engagement_Renderer() )->register_hooks();
		( new Shrikant_Article_Engagement_Privacy() )->register_hooks();

		if ( is_admin() ) {
			( new Shrikant_Article_Engagement_Admin() )->register_hooks();
		}
	}

	/**
	 * Enqueue public styles and scripts conditionally.
	 */
	public function enqueue_public_assets(): void {
		if ( is_admin() || ! is_singular() ) {
			return;
		}

		$post_id = get_the_ID();
		if ( ! Shrikant_Article_Engagement_Renderer::is_enabled_for_post( $post_id ) ) {
			return;
		}

		// Public CSS
		wp_enqueue_style(
			'shrikant-article-engagement',
			SHRIKANT_ARTICLE_ENGAGEMENT_URL . 'public/css/article-engagement.css',
			array(),
			SHRIKANT_ARTICLE_ENGAGEMENT_VERSION
		);

		// Dynamic primary color CSS variable injection
		$primary_color = Shrikant_Article_Engagement_Settings::get( 'primary_color', '#5850ec' );
		$custom_css    = sprintf(
			':root {
				--shrikant-ae-primary: %1$s;
				--shrikant-ae-primary-hover: %2$s;
				--shrikant-ae-primary-light: %3$s;
				--shrikant-ae-primary-ultra-light: %4$s;
			}',
			esc_attr( $primary_color ),
			esc_attr( $primary_color ),
			'#eef2ff',
			'#f5f3ff'
		);
		wp_add_inline_style( 'shrikant-article-engagement', $custom_css );

		// Public JS
		wp_enqueue_script(
			'shrikant-article-engagement',
			SHRIKANT_ARTICLE_ENGAGEMENT_URL . 'public/js/article-engagement.js',
			array(),
			SHRIKANT_ARTICLE_ENGAGEMENT_VERSION,
			true
		);

		wp_localize_script(
			'shrikant-article-engagement',
			'ShrikantArticleEngagementData',
			array(
				'ajax_url'         => admin_url( 'admin-ajax.php' ),
				'nonce'            => Shrikant_Article_Engagement_Security::create_nonce(),
				'post_id'          => $post_id,
				'canonical_url'    => get_permalink( $post_id ),
				'use_native_share' => (bool) Shrikant_Article_Engagement_Settings::get( 'use_native_share', true ),
				'like_text'        => Shrikant_Article_Engagement_Settings::get( 'like_text', __( 'Like', 'shrikant-article-engagement' ) ),
				'liked_text'       => Shrikant_Article_Engagement_Settings::get( 'liked_text', __( 'Liked', 'shrikant-article-engagement' ) ),
				'like_aria'        => __( 'Like this article', 'shrikant-article-engagement' ),
				'liked_aria'       => __( 'Unlike this article', 'shrikant-article-engagement' ),
				'copied_msg'       => __( 'Link copied to clipboard!', 'shrikant-article-engagement' ),
				'error_msg'        => __( 'Unable to update. Please try again.', 'shrikant-article-engagement' ),
			)
		);
	}
}
