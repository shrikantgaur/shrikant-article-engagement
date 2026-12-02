<?php
/**
 * Settings handler for Shrikant Article Engagement.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Settings {

	/**
	 * Option key stored in wp_options.
	 */
	public const OPTION_KEY = '_shrikant_article_engagement_options';

	/**
	 * Get default settings values.
	 *
	 * @return array
	 */
	public static function get_defaults(): array {
		return array(
			'enabled'                    => true,
			'post_types'                 => array( 'post', 'page' ),
			'show_engagement_section'    => true,
			'position'                   => 'after_content',
			'scroll_to_comments'         => true,
			'show_comment_count'         => true,
			'allow_guest_comments'       => true,
			'auto_approve_comments'     => false,
			'email_requirement'          => 'optional', // required | optional | disabled
			'enable_likes'               => true,
			'like_text'                  => __( 'Like', 'shrikant-article-engagement' ),
			'liked_text'                 => __( 'Liked', 'shrikant-article-engagement' ),
			'show_like_count'            => true,
			'vote_style'                 => 'like', // like | helpful (1.1)
			'helpful_question'           => __( 'Was this helpful?', 'shrikant-article-engagement' ),
			'down_text'                  => __( 'No', 'shrikant-article-engagement' ),
			'down_reasons'               => implode( "\n", array( __( 'Hard to understand', 'shrikant-article-engagement' ), __( 'Out of date', 'shrikant-article-engagement' ), __( 'Has a mistake', 'shrikant-article-engagement' ), __( 'Did not answer my question', 'shrikant-article-engagement' ) ) ),
			'thanks_text'                => __( 'Thanks for telling us!', 'shrikant-article-engagement' ),
			'count_min'                  => 0, // hide the like count until it reaches this (1.1)
			'enable_sharing'             => true,
			'share_services'             => array( 'whatsapp', 'facebook', 'x', 'telegram', 'copy_link' ),
			'use_native_share'           => true,
			'floating_comment_button'    => false,
			'mobile_sticky_bar'          => false,
			'mobile_sticky_style'        => 'floating_pill', // floating_pill | full_width | minimal_icons
			'honeypot_enabled'           => true,
			'submission_time_protection' => true,
			'min_submission_time'        => 2, // seconds
			'rate_limiting_enabled'      => true,
			'rate_limit_count'           => 10,
			'rate_limit_time'            => 1, // minutes
			'duplicate_protection'       => true,
			'captcha_enabled'            => false,
			'primary_color'              => '#5850ec',
			'engagement_style'           => 'outlined', // outlined | rounded | minimal
			'comment_heading'            => __( 'Comments', 'shrikant-article-engagement' ),
			'comment_cta'                => __( 'Leave a comment', 'shrikant-article-engagement' ),
			'name_placeholder'           => __( 'Your Name', 'shrikant-article-engagement' ),
			'email_placeholder'          => __( 'Email (optional)', 'shrikant-article-engagement' ),
			'comment_placeholder'        => __( 'Write your comment...', 'shrikant-article-engagement' ),
			'remove_data_on_uninstall'  => false,
		);
	}

	/**
	 * Set defaults in option database if not exists.
	 */
	public static function set_defaults(): void {
		$existing = get_option( self::OPTION_KEY, null );
		if ( null === $existing ) {
			update_option( self::OPTION_KEY, self::get_defaults() );
		}
	}

	/**
	 * Get all options merged with defaults.
	 *
	 * @return array
	 */
	public static function get_all(): array {
		$defaults = self::get_defaults();
		$options  = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $options ) ) {
			$options = array();
		}
		$merged = wp_parse_args( $options, $defaults );
		$merged['enabled'] = true;
		return $merged;
	}

	/**
	 * Get specific option value.
	 *
	 * @param string $key Option key.
	 * @param mixed  $default Optional default fallback value.
	 * @return mixed
	 */
	public static function get( string $key, mixed $default = null ): mixed {
		$all = self::get_all();
		if ( array_key_exists( $key, $all ) ) {
			return $all[ $key ];
		}
		return $default;
	}

	/**
	 * Sanitize submitted settings array.
	 *
	 * @param array $input Input data.
	 * @return array
	 */
	public static function sanitize( array $input ): array {
		$defaults   = self::get_defaults();
		$sanitized  = array();

		$sanitized['enabled']                 = true;
		$sanitized['show_engagement_section'] = ! empty( $input['show_engagement_section'] );
		$sanitized['scroll_to_comments']        = ! empty( $input['scroll_to_comments'] );
		$sanitized['show_comment_count']        = ! empty( $input['show_comment_count'] );
		$sanitized['allow_guest_comments']      = ! empty( $input['allow_guest_comments'] );
		$sanitized['auto_approve_comments']     = ! empty( $input['auto_approve_comments'] );
		$sanitized['enable_likes']              = ! empty( $input['enable_likes'] );
		$sanitized['show_like_count']           = ! empty( $input['show_like_count'] );
		$sanitized['enable_sharing']            = ! empty( $input['enable_sharing'] );
		$sanitized['use_native_share']          = true;
		$sanitized['floating_comment_button']   = ! empty( $input['floating_comment_button'] );
		$sanitized['mobile_sticky_bar']         = ! empty( $input['mobile_sticky_bar'] );
		$sanitized['honeypot_enabled']           = ! empty( $input['honeypot_enabled'] );
		$sanitized['submission_time_protection'] = $sanitized['honeypot_enabled'];
		$sanitized['rate_limiting_enabled']      = $sanitized['honeypot_enabled'];
		$sanitized['duplicate_protection']      = ! empty( $input['duplicate_protection'] );
		$sanitized['captcha_enabled']           = ! empty( $input['captcha_enabled'] );
		$sanitized['remove_data_on_uninstall']  = ! empty( $input['remove_data_on_uninstall'] );

		// Post Types
		$sanitized['post_types'] = array();
		if ( ! empty( $input['post_types'] ) && is_array( $input['post_types'] ) ) {
			foreach ( $input['post_types'] as $pt ) {
				$sanitized['post_types'][] = sanitize_key( $pt );
			}
		}

		// Position
		$allowed_positions = array( 'before_content', 'after_content', 'before_comments', 'after_comments' );
		$sanitized['position'] = in_array( $input['position'] ?? '', $allowed_positions, true ) ? $input['position'] : 'after_content';

		// Email requirement
		$allowed_emails = array( 'required', 'optional', 'disabled' );
		$sanitized['email_requirement'] = in_array( $input['email_requirement'] ?? '', $allowed_emails, true ) ? $input['email_requirement'] : 'optional';

		// Share services
		$allowed_services = array( 'whatsapp', 'facebook', 'x', 'telegram', 'copy_link' );
		$sanitized['share_services'] = array();
		if ( ! empty( $input['share_services'] ) && is_array( $input['share_services'] ) ) {
			foreach ( $input['share_services'] as $svc ) {
				if ( in_array( $svc, $allowed_services, true ) ) {
					$sanitized['share_services'][] = $svc;
				}
			}
		}

		// Numeric thresholds
		$sanitized['min_submission_time'] = isset( $input['min_submission_time'] ) ? max( 1, min( 60, (int) $input['min_submission_time'] ) ) : 2;
		$sanitized['rate_limit_count']    = isset( $input['rate_limit_count'] ) ? max( 1, min( 50, (int) $input['rate_limit_count'] ) ) : 10;
		$sanitized['rate_limit_time']     = isset( $input['rate_limit_time'] ) ? max( 1, min( 60, (int) $input['rate_limit_time'] ) ) : 1;

		$sanitized['like_text']           = ! empty( $input['like_text'] ) ? sanitize_text_field( $input['like_text'] ) : $defaults['like_text'];
		$sanitized['liked_text']          = ! empty( $input['liked_text'] ) ? sanitize_text_field( $input['liked_text'] ) : $defaults['liked_text'];
		$sanitized['comment_heading']     = ! empty( $input['comment_heading'] ) ? sanitize_text_field( $input['comment_heading'] ) : $defaults['comment_heading'];
		$sanitized['comment_cta']         = ! empty( $input['comment_cta'] ) ? sanitize_text_field( $input['comment_cta'] ) : $defaults['comment_cta'];
		$sanitized['name_placeholder']    = ! empty( $input['name_placeholder'] ) ? sanitize_text_field( $input['name_placeholder'] ) : $defaults['name_placeholder'];
		$sanitized['email_placeholder']   = ! empty( $input['email_placeholder'] ) ? sanitize_text_field( $input['email_placeholder'] ) : $defaults['email_placeholder'];
		$sanitized['comment_placeholder'] = ! empty( $input['comment_placeholder'] ) ? sanitize_text_field( $input['comment_placeholder'] ) : $defaults['comment_placeholder'];

		// 1.1: vote style, helpful texts, reasons, count threshold
		$sanitized['vote_style']       = in_array( $input['vote_style'] ?? '', array( 'like', 'helpful' ), true ) ? $input['vote_style'] : 'like';
		$sanitized['helpful_question'] = ! empty( $input['helpful_question'] ) ? sanitize_text_field( $input['helpful_question'] ) : $defaults['helpful_question'];
		$sanitized['down_text']        = ! empty( $input['down_text'] ) ? sanitize_text_field( $input['down_text'] ) : $defaults['down_text'];
		$sanitized['thanks_text']      = ! empty( $input['thanks_text'] ) ? sanitize_text_field( $input['thanks_text'] ) : $defaults['thanks_text'];
		$reasons                       = array_filter( array_map( 'sanitize_text_field', explode( "\n", (string) ( $input['down_reasons'] ?? '' ) ) ) );
		$sanitized['down_reasons']     = implode( "\n", array_slice( array_map( function ( $r ) { return mb_substr( $r, 0, 64 ); }, $reasons ), 0, 8 ) );
		$sanitized['count_min']        = isset( $input['count_min'] ) ? max( 0, min( 1000, (int) $input['count_min'] ) ) : 0;

		// Color
		$color = sanitize_hex_color( $input['primary_color'] ?? '' );
		$sanitized['primary_color'] = $color ? $color : '#5850ec';

		// Style
		$allowed_styles = array( 'outlined', 'rounded', 'minimal' );
		$sanitized['engagement_style'] = in_array( $input['engagement_style'] ?? '', $allowed_styles, true ) ? $input['engagement_style'] : 'outlined';

		// Mobile Sticky Style
		$allowed_sticky_styles = array( 'floating_pill', 'full_width', 'minimal_icons' );
		$sanitized['mobile_sticky_style'] = in_array( $input['mobile_sticky_style'] ?? '', $allowed_sticky_styles, true ) ? $input['mobile_sticky_style'] : 'floating_pill';

		return $sanitized;
	}
}
