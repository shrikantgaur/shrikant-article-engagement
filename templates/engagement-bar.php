<?php
/**
 * Engagement Bar Template
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Variables passed from renderer:
 * $post_id, $style, $enable_likes, $like_count, $like_count_fmt, $has_liked, $like_text, $liked_text, $show_like_count,
 * $scroll_comments, $comment_count, $comment_count_fmt, $show_comment_count, $enable_sharing, $share_items, $use_native_share
 */

$shrikant_article_engagement_bar_class = 'shrikant-article-engagement shrikant-ae-style-' . esc_attr( $style );
?>

<div class="<?php echo esc_attr( $shrikant_article_engagement_bar_class ); ?>" id="shrikant-ae-bar-<?php echo esc_attr( $post_id ); ?>">
	<div class="shrikant-ae-bar-inner">
		<?php if ( $enable_likes && 'helpful' === $vote_style ) : ?>
			<span class="shrikant-ae-question" id="shrikant-ae-q-<?php echo esc_attr( $post_id ); ?>"><?php echo esc_html( $helpful_question ); ?></span>
		<?php endif; ?>
		<?php if ( $enable_likes ) : ?>
			<button type="button" 
				class="shrikant-ae-btn shrikant-ae-btn--like <?php echo $has_liked ? 'is-liked' : ''; ?>" 
				data-post-id="<?php echo esc_attr( $post_id ); ?>"
				aria-label="<?php echo $has_liked ? esc_attr__( 'Unlike this article', 'shrikant-article-engagement' ) : esc_attr__( 'Like this article', 'shrikant-article-engagement' ); ?>"
				aria-pressed="<?php echo $has_liked ? 'true' : 'false'; ?>">
				<span class="shrikant-ae-icon shrikant-ae-icon--thumb" aria-hidden="true">
					<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M1 21h4V9H1v12zm22-11c0-1.1-.9-2-2-2h-6.31l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L14.17 1 7.58 7.59C7.22 7.95 7 8.45 7 9v10c0 1.1.9 2 2 2h9c.83 0 1.54-.5 1.84-1.22l3.02-7.05c.09-.23.14-.47.14-.73v-2z"/></svg>
				</span>
				<span class="shrikant-ae-btn-label">
					<span class="shrikant-ae-like-text"><?php echo esc_html( $has_liked ? $liked_text : $like_text ); ?></span>
					<?php if ( $show_like_count ) : ?>
						<span class="shrikant-ae-count shrikant-ae-like-count"><?php echo esc_html( $like_count_fmt ); ?></span>
					<?php endif; ?>
				</span>
			</button>
			<?php if ( 'helpful' === $vote_style ) : ?>
				<button type="button"
					class="shrikant-ae-btn shrikant-ae-btn--down"
					data-post-id="<?php echo esc_attr( $post_id ); ?>"
					aria-pressed="false"
					aria-controls="shrikant-ae-why-<?php echo esc_attr( $post_id ); ?>"
					aria-expanded="false">
					<span class="shrikant-ae-icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M15 3H6c-.83 0-1.54.5-1.84 1.22l-3.02 7.05c-.09.23-.14.47-.14.73v2c0 1.1.9 2 2 2h6.31l-.95 4.57-.03.32c0 .41.17.79.44 1.06L9.83 23l6.59-6.59c.36-.36.58-.86.58-1.41V5c0-1.1-.9-2-2-2zm4 0v12h4V3h-4z"/></svg>
					</span>
					<span class="shrikant-ae-btn-label"><?php echo esc_html( $down_text ); ?></span>
				</button>
			<?php endif; ?>
		<?php endif; ?>

		<a href="#comments" 
			class="shrikant-ae-btn shrikant-ae-btn--comment"
			aria-label="<?php
				/* translators: %s: number of comments */
				echo sprintf( esc_attr__( 'Scroll to %s comments', 'shrikant-article-engagement' ), esc_attr( $comment_count_fmt ) );
			?>">
			<span class="shrikant-ae-icon shrikant-ae-icon--comment" aria-hidden="true">
				<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 9h12v2H6V9zm8 5H6v-2h8v2zm4-6H6V6h12v2z"/></svg>
			</span>
			<span class="shrikant-ae-btn-label">
				<?php if ( $show_comment_count ) : ?>
					<span class="shrikant-ae-count shrikant-ae-comment-count"><?php echo esc_html( $comment_count_fmt ); ?></span>
				<?php endif; ?>
				<span class="shrikant-ae-comment-label"><?php esc_html_e( 'Comments', 'shrikant-article-engagement' ); ?></span>
			</span>
		</a>

		<?php if ( $enable_sharing ) : ?>
			<button type="button" 
				class="shrikant-ae-btn shrikant-ae-btn--share" 
				data-post-id="<?php echo esc_attr( $post_id ); ?>"
				data-share-url="<?php echo esc_url( get_permalink( $post_id ) ); ?>"
				data-share-title="<?php echo esc_attr( get_the_title( $post_id ) ); ?>"
				aria-label="<?php esc_attr_e( 'Share this article', 'shrikant-article-engagement' ); ?>"
				aria-haspopup="dialog"
				aria-expanded="false">
				<span class="shrikant-ae-icon shrikant-ae-icon--share" aria-hidden="true">
					<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92s2.92-1.31 2.92-2.92c0-1.61-1.31-2.92-2.92-2.92z"/></svg>
				</span>
				<span class="shrikant-ae-btn-label">
					<span class="shrikant-ae-share-label"><?php esc_html_e( 'Share', 'shrikant-article-engagement' ); ?></span>
				</span>
			</button>
		<?php endif; ?>
	</div>
	<?php if ( $enable_likes ) : ?>
		<p class="shrikant-ae-status" role="status" aria-live="polite"></p>
	<?php endif; ?>
	<?php if ( $enable_likes && 'helpful' === $vote_style ) : ?>
		<form class="shrikant-ae-why" id="shrikant-ae-why-<?php echo esc_attr( $post_id ); ?>" data-post-id="<?php echo esc_attr( $post_id ); ?>" hidden>
			<?php if ( $down_reasons ) : ?>
				<fieldset>
					<legend><?php esc_html_e( 'What was missing?', 'shrikant-article-engagement' ); ?></legend>
					<?php foreach ( $down_reasons as $shrikant_article_engagement_reason ) : ?>
						<label class="shrikant-ae-reason"><input type="radio" name="reason" value="<?php echo esc_attr( $shrikant_article_engagement_reason ); ?>"> <?php echo esc_html( $shrikant_article_engagement_reason ); ?></label>
					<?php endforeach; ?>
				</fieldset>
			<?php endif; ?>
			<label class="shrikant-ae-note-label" for="shrikant-ae-note-<?php echo esc_attr( $post_id ); ?>"><?php esc_html_e( 'Anything else? (optional)', 'shrikant-article-engagement' ); ?></label>
			<textarea id="shrikant-ae-note-<?php echo esc_attr( $post_id ); ?>" name="note" rows="2" maxlength="280"></textarea>
			<button type="submit" class="shrikant-ae-btn shrikant-ae-why-send"><?php esc_html_e( 'Send', 'shrikant-article-engagement' ); ?></button>
		</form>
	<?php endif; ?>
</div>
