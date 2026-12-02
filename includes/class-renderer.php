<?php
/**
 * UI Renderer for Shrikant Article Engagement.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Renderer {

	/**
	 * Track if engagement bar was rendered to avoid duplicates.
	 *
	 * @var bool
	 */
	private static bool $rendered = false;

	/**
	 * Register renderer hooks.
	 */
	public function register_hooks(): void {
		add_filter( 'the_content', array( $this, 'inject_engagement_bar' ), 20 );
		add_shortcode( 'shrikant_article_engagement', array( $this, 'shortcode_render' ) );
		add_action( 'wp_footer', array( $this, 'render_footer_elements' ) );
	}

	/**
	 * Check if engagement bar should be rendered for current post.
	 *
	 * @param int|null $post_id Post ID.
	 * @return bool
	 */
	public static function is_enabled_for_post( ?int $post_id = null ): bool {
		if ( ! Shrikant_Article_Engagement_Settings::get( 'enabled', true ) ) {
			return false;
		}

		if ( ! Shrikant_Article_Engagement_Settings::get( 'show_engagement_section', true ) ) {
			return false;
		}

		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}

		if ( ! $post_id ) {
			return false;
		}

		$enabled_post_types = (array) Shrikant_Article_Engagement_Settings::get( 'post_types', array( 'post' ) );
		$current_post_type  = get_post_type( $post_id );

		$is_enabled = in_array( $current_post_type, $enabled_post_types, true );

		return apply_filters( 'shrikant_article_engagement_enabled', $is_enabled, $post_id );
	}

	/**
	 * Render engagement bar markup.
	 *
	 * @param int|null $post_id Optional post ID.
	 * @return string
	 */
	public static function render_engagement_bar( ?int $post_id = null ): string {
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}

		if ( ! $post_id || ! self::is_enabled_for_post( $post_id ) ) {
			return '';
		}

		$style              = Shrikant_Article_Engagement_Settings::get( 'engagement_style', 'outlined' );
		$enable_likes       = Shrikant_Article_Engagement_Settings::get( 'enable_likes', true );
		$like_count         = Shrikant_Article_Engagement_Likes::get_like_count( $post_id );
		$like_count_fmt     = Shrikant_Article_Engagement_Likes::format_count( $like_count );
		// Rendered neutral: the page may be cached for everyone, so the visitor's own
		// vote is filled in by the browser after load (1.1).
		$has_liked          = false;
		$like_text          = Shrikant_Article_Engagement_Settings::get( 'like_text', __( 'Like', 'shrikant-article-engagement' ) );
		$vote_style         = Shrikant_Article_Engagement_Settings::get( 'vote_style', 'like' );
		$helpful_question   = Shrikant_Article_Engagement_Settings::get( 'helpful_question', __( 'Was this helpful?', 'shrikant-article-engagement' ) );
		$down_text          = Shrikant_Article_Engagement_Settings::get( 'down_text', __( 'No', 'shrikant-article-engagement' ) );
		$down_reasons       = Shrikant_Article_Engagement_Votes::reasons();
		$liked_text         = Shrikant_Article_Engagement_Settings::get( 'liked_text', __( 'Liked', 'shrikant-article-engagement' ) );
		$show_like_count    = Shrikant_Article_Engagement_Settings::get( 'show_like_count', true )
			&& $like_count >= (int) Shrikant_Article_Engagement_Settings::get( 'count_min', 0 );

		$scroll_comments    = Shrikant_Article_Engagement_Settings::get( 'scroll_to_comments', true );
		$comment_count      = get_comments_number( $post_id );
		$comment_count_fmt  = Shrikant_Article_Engagement_Likes::format_count( (int) $comment_count );
		$show_comment_count = Shrikant_Article_Engagement_Settings::get( 'show_comment_count', true );

		$enable_sharing     = Shrikant_Article_Engagement_Settings::get( 'enable_sharing', true );
		$share_items        = Shrikant_Article_Engagement_Sharing::get_share_items( $post_id );
		$use_native_share   = Shrikant_Article_Engagement_Settings::get( 'use_native_share', true );

		ob_start();
		do_action( 'shrikant_article_engagement_before', $post_id );

		$template = SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'templates/engagement-bar.php';
		if ( file_exists( $template ) ) {
			include $template;
		}

		do_action( 'shrikant_article_engagement_after', $post_id );
		return ob_get_clean();
	}

	/**
	 * Inject engagement bar into article content filter.
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	public function inject_engagement_bar( string $content ): string {
		if ( is_admin() || ! is_main_query() || ! is_singular() ) {
			return $content;
		}

		if ( self::$rendered ) {
			return $content;
		}

		$post_id = get_the_ID();
		if ( ! self::is_enabled_for_post( $post_id ) ) {
			return $content;
		}

		$position = Shrikant_Article_Engagement_Settings::get( 'position', 'after_content' );
		$bar_html = self::render_engagement_bar( $post_id );

		if ( empty( $bar_html ) ) {
			return $content;
		}

		self::$rendered = true;

		if ( 'before_content' === $position ) {
			return $bar_html . $content;
		}

		// 'after_content' default
		return $content . $bar_html;
	}

	/**
	 * Shortcode callback [shrikant_article_engagement].
	 *
	 * @param array $atts Attributes.
	 * @return string
	 */
	public function shortcode_render( array $atts = array() ): string {
		$atts = shortcode_atts(
			array(
				'post_id' => get_the_ID(),
			),
			$atts,
			'shrikant_article_engagement'
		);

		return self::render_engagement_bar( (int) $atts['post_id'] );
	}

	/**
	 * Render modal, floating button & mobile sticky bar in wp_footer for full-viewport coverage.
	 */
	public function render_footer_elements(): void {
		if ( is_admin() || ! is_singular() ) {
			return;
		}

		$post_id = get_the_ID();
		if ( ! self::is_enabled_for_post( $post_id ) ) {
			return;
		}

		// 1. Render Share Modal at body root to prevent theme transform container clipping
		$enable_sharing = Shrikant_Article_Engagement_Settings::get( 'enable_sharing', true );
		if ( $enable_sharing ) {
			$share_items         = Shrikant_Article_Engagement_Sharing::get_share_items( $post_id );
			$share_menu_template = SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'templates/share-menu.php';
			if ( file_exists( $share_menu_template ) ) {
				include $share_menu_template;
			}
		}

		// 2. Render Floating Comment Button
		$show_floating = Shrikant_Article_Engagement_Settings::get( 'floating_comment_button', false );
		if ( $show_floating ) {
			$comment_count     = get_comments_number( $post_id );
			$comment_count_fmt = Shrikant_Article_Engagement_Likes::format_count( (int) $comment_count );
			$template          = SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'templates/floating-button.php';
			if ( file_exists( $template ) ) {
				include $template;
			}
		}

		// 3. Render Mobile Sticky Bar
		$show_sticky = Shrikant_Article_Engagement_Settings::get( 'mobile_sticky_bar', false );
		if ( $show_sticky ) {
			$enable_likes       = Shrikant_Article_Engagement_Settings::get( 'enable_likes', true );
			$like_count         = Shrikant_Article_Engagement_Likes::get_like_count( $post_id );
			$like_count_fmt     = Shrikant_Article_Engagement_Likes::format_count( $like_count );
			$has_liked          = false; // filled in by the browser (1.1)
			$comment_count      = get_comments_number( $post_id );
			$comment_count_fmt  = Shrikant_Article_Engagement_Likes::format_count( (int) $comment_count );
			$mobile_sticky_style= Shrikant_Article_Engagement_Settings::get( 'mobile_sticky_style', 'floating_pill' );

			$template = SHRIKANT_ARTICLE_ENGAGEMENT_PATH . 'templates/mobile-sticky-bar.php';
			if ( file_exists( $template ) ) {
				include $template;
			}
		}
	}
}
