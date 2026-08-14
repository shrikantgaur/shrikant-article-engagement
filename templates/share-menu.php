<?php
/**
 * Share Menu Modal Template
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Variables passed from renderer:
 * $post_id, $share_items
 */
?>

<div class="shrikant-ae-share-modal" id="shrikant-ae-share-modal-<?php echo esc_attr( $post_id ); ?>" role="dialog" aria-modal="true" aria-labelledby="shrikant-ae-share-heading-<?php echo esc_attr( $post_id ); ?>" hidden>
	<div class="shrikant-ae-share-modal-backdrop"></div>
	<div class="shrikant-ae-share-modal-content">
		<div class="shrikant-ae-share-modal-header">
			<h3 class="shrikant-ae-share-modal-title" id="shrikant-ae-share-heading-<?php echo esc_attr( $post_id ); ?>">
				<?php esc_html_e( 'Share this article', 'shrikant-article-engagement' ); ?>
			</h3>
			<button type="button" class="shrikant-ae-share-modal-close" aria-label="<?php esc_attr_e( 'Close share dialog', 'shrikant-article-engagement' ); ?>">&times;</button>
		</div>

		<div class="shrikant-ae-share-modal-body">
			<ul class="shrikant-ae-share-grid">
				<?php foreach ( $share_items as $shrikant_article_engagement_item ) : ?>
					<li class="shrikant-ae-share-item">
						<a href="<?php echo esc_url( $shrikant_article_engagement_item['url'] ); ?>" 
							class="shrikant-ae-share-link shrikant-ae-share-link--<?php echo esc_attr( $shrikant_article_engagement_item['key'] ); ?>"
							data-service="<?php echo esc_attr( $shrikant_article_engagement_item['key'] ); ?>"
							<?php echo ! empty( $shrikant_article_engagement_item['is_external'] ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
							<span class="shrikant-ae-share-icon" aria-hidden="true"><?php echo wp_kses( $shrikant_article_engagement_item['icon'], Shrikant_Article_Engagement_Sharing::get_allowed_svg_tags() ); ?></span>
							<span class="shrikant-ae-share-name"><?php echo esc_html( $shrikant_article_engagement_item['label'] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="shrikant-ae-share-toast" aria-live="polite"></div>
	</div>
</div>
