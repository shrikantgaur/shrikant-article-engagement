<?php
/**
 * Sharing management class for Shrikant Article Engagement.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Sharing {

	/**
	 * Get list of available share links for a given post.
	 *
	 * @param int $post_id Post ID.
	 * @return array List of share service items.
	 */
	public static function get_share_items( int $post_id ): array {
		$url   = get_permalink( $post_id );
		$title = get_the_title( $post_id );

		$encoded_url   = rawurlencode( $url );
		$encoded_title = rawurlencode( html_entity_decode( $title, ENT_QUOTES, 'UTF-8' ) );

		$configured_services = (array) Shrikant_Article_Engagement_Settings::get( 'share_services', array( 'whatsapp', 'facebook', 'x', 'telegram', 'copy_link' ) );

		$all_items = array(
			'whatsapp'  => array(
				'key'        => 'whatsapp',
				'label'      => __( 'WhatsApp', 'shrikant-article-engagement' ),
				'url'        => sprintf( 'https://api.whatsapp.com/send?text=%s%%20%s', $encoded_title, $encoded_url ),
				'icon'       => '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M12.012 2c-5.506 0-9.989 4.478-9.99 9.984a9.94 9.94 0 001.356 5.02L2 22l5.12-1.336A9.957 9.957 0 0012.012 22c5.51 0 9.99-4.479 9.99-9.984A9.994 9.994 0 0012.012 2zM12.01 20.32c-1.52 0-3.003-.41-4.301-1.18l-.308-.183-3.197.835.852-3.111-.2-.317A8.307 8.307 0 013.69 11.98c0-4.588 3.734-8.319 8.32-8.319 4.585 0 8.317 3.731 8.317 8.319 0 4.587-3.732 8.321-8.317 8.321zm4.562-6.225c-.25-.125-1.482-.73-1.711-.813-.23-.083-.397-.125-.564.125-.167.25-.646.813-.792.98-.146.166-.292.187-.542.062a6.85 6.85 0 01-2.018-1.246 7.55 7.55 0 01-1.397-1.741c-.146-.25-.016-.385.109-.509.112-.112.25-.292.375-.438.125-.146.167-.25.25-.417.083-.166.042-.312-.02-.437-.063-.125-.564-1.36-.773-1.862-.204-.49-.412-.423-.564-.43-.146-.008-.313-.008-.479-.008s-.438.062-.667.312c-.23.25-.876.855-.876 2.086 0 1.23.897 2.418 1.022 2.584.125.166 1.764 2.693 4.274 3.777.597.257 1.064.411 1.428.526.6.19 1.146.163 1.577.099.48-.071 1.482-.605 1.69-1.189.208-.584.208-1.084.146-1.189-.063-.104-.23-.166-.48-.291z"/></svg>',
				'is_external' => true,
			),
			'facebook'  => array(
				'key'        => 'facebook',
				'label'      => __( 'Facebook', 'shrikant-article-engagement' ),
				'url'        => sprintf( 'https://www.facebook.com/sharer/sharer.php?u=%s', $encoded_url ),
				'icon'       => '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.891h-2.33v6.988C18.343 21.129 22 16.99 22 12z"/></svg>',
				'is_external' => true,
			),
			'x'         => array(
				'key'        => 'x',
				'label'      => __( 'X', 'shrikant-article-engagement' ),
				'url'        => sprintf( 'https://x.com/intent/tweet?text=%s&url=%s', $encoded_title, $encoded_url ),
				'icon'       => '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
				'is_external' => true,
			),
			'telegram'  => array(
				'key'        => 'telegram',
				'label'      => __( 'Telegram', 'shrikant-article-engagement' ),
				'url'        => sprintf( 'https://t.me/share/url?url=%s&text=%s', $encoded_url, $encoded_title ),
				'icon'       => '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.96 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.831-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>',
				'is_external' => true,
			),
			'copy_link' => array(
				'key'        => 'copy_link',
				'label'      => __( 'Copy Link', 'shrikant-article-engagement' ),
				'url'        => '#copy-link',
				'icon'       => '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>',
				'is_external' => false,
			),
		);

		$items = array();
		foreach ( $configured_services as $service_key ) {
			if ( isset( $all_items[ $service_key ] ) ) {
				$items[] = $all_items[ $service_key ];
			}
		}

		return apply_filters( 'shrikant_article_engagement_share_items', $items, $post_id );
	}

	/**
	 * Get allowed SVG tags array for wp_kses escaping.
	 *
	 * @return array Allowed SVG tags and attributes.
	 */
	public static function get_allowed_svg_tags(): array {
		return array(
			'svg'  => array(
				'viewbox'         => true,
				'width'           => true,
				'height'          => true,
				'fill'            => true,
				'stroke'          => true,
				'stroke-width'    => true,
				'stroke-linecap'  => true,
				'stroke-linejoin' => true,
				'aria-hidden'      => true,
				'class'           => true,
			),
			'path' => array(
				'd'    => true,
				'fill' => true,
			),
		);
	}

	/**
	 * Sanitize SVG icon markup safely using wp_kses.
	 *
	 * @param string $svg_html SVG HTML markup.
	 * @return string Sanitized SVG markup.
	 */
	public static function sanitize_svg( string $svg_html ): string {
		return wp_kses( $svg_html, self::get_allowed_svg_tags() );
	}
}
