<?php
/**
 * Floating Comment Button Template
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Variables passed from renderer:
 * $post_id, $comment_count, $comment_count_fmt
 */
?>

<a href="#comments" 
	class="shrikant-ae-floating-btn" 
	aria-label="<?php
		/* translators: %s: number of comments */
		echo sprintf( esc_attr__( 'Scroll to %s comments', 'shrikant-article-engagement' ), esc_attr( $comment_count_fmt ) );
	?>"
	id="shrikant-ae-floating-btn">
	<span class="shrikant-ae-floating-icon" aria-hidden="true">
		<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 9h12v2H6V9zm8 5H6v-2h8v2zm4-6H6V6h12v2z"/></svg>
	</span>
	<span class="shrikant-ae-floating-count"><?php echo esc_html( $comment_count_fmt ); ?></span>
</a>
