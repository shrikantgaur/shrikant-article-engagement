<?php
/**
 * Comments integration for Shrikant Article Engagement.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Comments {

	/**
	 * Register comments hooks.
	 */
	public function register_hooks(): void {
		add_filter( 'comment_form_default_fields', array( $this, 'customize_comment_fields' ), 20 );
		add_filter( 'comment_form_defaults', array( $this, 'customize_comment_form_defaults' ), 20 );
		add_action( 'comment_form_after_fields', array( $this, 'render_security_fields' ) );
		add_action( 'comment_form_logged_in_after', array( $this, 'render_security_fields' ) );

		add_filter( 'preprocess_comment', array( $this, 'preprocess_comment_submission' ), 10 );
		add_filter( 'option_require_name_email', array( $this, 'filter_require_name_email_option' ) );
		add_filter( 'comment_flood_filter', array( $this, 'filter_comment_flood' ), 10, 3 );
		add_filter( 'pre_comment_approved', array( $this, 'filter_auto_approve_comment' ), 20, 2 );
	}

	/**
	 * Auto approve comment if option is enabled.
	 *
	 * @param int|string|WP_Error $approved Approved status.
	 * @param array               $commentdata Comment data.
	 * @return int|string|WP_Error
	 */
	public function filter_auto_approve_comment( int|string|WP_Error $approved, array $commentdata ): int|string|WP_Error {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$post_id = $commentdata['comment_post_ID'] ?? ( isset( $_POST['comment_post_ID'] ) ? (int) wp_unslash( $_POST['comment_post_ID'] ) : 0 );
		if ( ! Shrikant_Article_Engagement_Renderer::is_enabled_for_post( (int) $post_id ) ) {
			return $approved;
		}

		if ( Shrikant_Article_Engagement_Settings::get( 'auto_approve_comments', false ) ) {
			if ( 'spam' !== $approved && ! is_wp_error( $approved ) ) {
				return 1; // Auto approve comment immediately
			}
		}

		return $approved;
	}

	/**
	 * Defer WordPress core 15s comment flood check to plugin rate limiter.
	 *
	 * @param bool $is_flood Whether WP considers request a flood.
	 * @param int  $time_last Time of last comment.
	 * @param int  $time_new Time of new comment.
	 * @return bool
	 */
	public function filter_comment_flood( bool $is_flood, $time_last, $time_new ): bool {
		// When plugin rate limiting is enabled, defer to plugin transient rate limiter
		if ( Shrikant_Article_Engagement_Settings::get( 'rate_limiting_enabled', true ) ) {
			return false;
		}
		return $is_flood;
	}

	/**
	 * Override WordPress core require_name_email option based on plugin setting.
	 *
	 * @param mixed $value Option value.
	 * @return mixed
	 */
	public function filter_require_name_email_option( mixed $value ): mixed {
		$post_id = 0;
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( isset( $_POST['comment_post_ID'] ) ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$post_id = (int) wp_unslash( $_POST['comment_post_ID'] );
		} elseif ( is_singular() ) {
			$post_id = get_the_ID();
		}

		if ( $post_id && ! Shrikant_Article_Engagement_Renderer::is_enabled_for_post( $post_id ) ) {
			return $value;
		}

		$email_mode = Shrikant_Article_Engagement_Settings::get( 'email_requirement', 'optional' );
		if ( 'optional' === $email_mode || 'disabled' === $email_mode ) {
			return 0; // Do not force email in WP core validation
		}
		return $value;
	}

	/**
	 * Customize guest fields (Name, Email, Url).
	 *
	 * @param array $fields Form fields.
	 * @return array
	 */
	public function customize_comment_fields( array $fields ): array {
		if ( is_admin() || ! Shrikant_Article_Engagement_Renderer::is_enabled_for_post() ) {
			return $fields;
		}

		$email_mode        = Shrikant_Article_Engagement_Settings::get( 'email_requirement', 'optional' );
		$name_placeholder  = Shrikant_Article_Engagement_Settings::get( 'name_placeholder', __( 'Your Name', 'shrikant-article-engagement' ) );
		$email_placeholder = Shrikant_Article_Engagement_Settings::get( 'email_placeholder', __( 'Email (optional)', 'shrikant-article-engagement' ) );
		$commenter         = wp_get_current_commenter();

		$name_req_attr = 'required="required"';

		$fields['author'] = sprintf(
			'<p class="comment-form-author shrikant-ae-form-group">
				<label for="author" class="shrikant-ae-label">%s <span class="required" aria-hidden="true">*</span></label>
				<input id="author" name="author" type="text" value="%s" size="30" maxlength="60" placeholder="%s" %s aria-required="true" class="shrikant-ae-input" />
			</p>',
			esc_html__( 'Your Name', 'shrikant-article-engagement' ),
			esc_attr( $commenter['comment_author'] ),
			esc_attr( $name_placeholder ),
			$name_req_attr
		);

		if ( 'disabled' === $email_mode ) {
			unset( $fields['email'] );
		} elseif ( 'required' === $email_mode ) {
			$fields['email'] = sprintf(
				'<p class="comment-form-email shrikant-ae-form-group">
					<label for="email" class="shrikant-ae-label">%s <span class="required" aria-hidden="true">*</span></label>
					<input id="email" name="email" type="email" value="%s" size="30" maxlength="100" placeholder="%s" required="required" aria-required="true" class="shrikant-ae-input" />
				</p>',
				esc_html__( 'Email', 'shrikant-article-engagement' ),
				esc_attr( $commenter['comment_author_email'] ),
				esc_attr( $email_placeholder )
			);
		} else {
			// Optional mode: Use type="text" with inputmode="email" so HTML5 browser validation never blocks submission on arbitrary input or empty input
			$fields['email'] = sprintf(
				'<p class="comment-form-email shrikant-ae-form-group">
					<label for="email" class="shrikant-ae-label">%s</label>
					<input id="email" name="email" type="text" inputmode="email" value="%s" size="30" maxlength="100" placeholder="%s" class="shrikant-ae-input" />
				</p>',
				esc_html__( 'Email (optional)', 'shrikant-article-engagement' ),
				esc_attr( $commenter['comment_author_email'] ),
				esc_attr( $email_placeholder )
			);
		}

		if ( isset( $fields['url'] ) ) {
			unset( $fields['url'] );
		}

		if ( isset( $fields['cookies'] ) ) {
			unset( $fields['cookies'] );
		}

		return $fields;
	}

	/**
	 * Customize main comment form defaults (title, text area, submit button text).
	 *
	 * @param array $defaults Default settings.
	 * @return array
	 */
	public function customize_comment_form_defaults( array $defaults ): array {
		if ( is_admin() || ! Shrikant_Article_Engagement_Renderer::is_enabled_for_post() ) {
			return $defaults;
		}

		$heading             = Shrikant_Article_Engagement_Settings::get( 'comment_heading', __( 'Comments', 'shrikant-article-engagement' ) );
		$comment_placeholder = Shrikant_Article_Engagement_Settings::get( 'comment_placeholder', __( 'Write your comment...', 'shrikant-article-engagement' ) );

		$defaults['title_reply']          = esc_html( $heading );
		/* translators: %s: Author name being replied to */
		$defaults['title_reply_to']       = esc_html__( 'Leave a Reply to %s', 'shrikant-article-engagement' );
		$defaults['label_submit']         = esc_html__( 'Submit Comment', 'shrikant-article-engagement' );
		$defaults['class_submit']         = 'submit shrikant-ae-button shrikant-ae-button--primary';
		$defaults['submit_field']         = '<p class="form-submit shrikant-ae-submit-group">%1$s %2$s</p>';
		$defaults['comment_field']        = sprintf(
			'<p class="comment-form-comment shrikant-ae-form-group">
				<label for="comment" class="shrikant-ae-label">%s <span class="required" aria-hidden="true">*</span></label>
				<textarea id="comment" name="comment" cols="45" rows="5" maxlength="2000" placeholder="%s" required="required" aria-required="true" class="shrikant-ae-textarea"></textarea>
			</p>',
			esc_html__( 'Your Comment', 'shrikant-article-engagement' ),
			esc_attr( $comment_placeholder )
		);

		$error_notice = '';
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! empty( $_GET['sae_comment_err'] ) ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$err_msg      = sanitize_text_field( wp_unslash( $_GET['sae_comment_err'] ) );
			$error_notice = sprintf(
				'<div class="shrikant-ae-alert shrikant-ae-alert--error" role="alert">
					<span class="shrikant-ae-alert-icon" aria-hidden="true">⚠️</span>
					<span>%s</span>
				</div>',
				esc_html( $err_msg )
			);
		}

		$email_mode = Shrikant_Article_Engagement_Settings::get( 'email_requirement', 'optional' );
		$existing_notes = '';
		if ( 'optional' === $email_mode || 'disabled' === $email_mode ) {
			$existing_notes = sprintf(
				'<p class="comment-notes shrikant-ae-notes">%s</p>',
				esc_html__( 'Your email address will not be published.', 'shrikant-article-engagement' )
			);
		}

		$defaults['comment_notes_before'] = $error_notice . $existing_notes;

		return $defaults;
	}

	/**
	 * Render security honeypot and timestamp hidden fields into comment form.
	 */
	public function render_security_fields(): void {
		if ( ! Shrikant_Article_Engagement_Renderer::is_enabled_for_post() ) {
			return;
		}

		$nonce_field  = wp_nonce_field( Shrikant_Article_Engagement_Security::NONCE_ACTION, Shrikant_Article_Engagement_Security::NONCE_NAME, false, false );
		$ts_token     = Shrikant_Article_Engagement_Security::generate_timestamp_token();
		
		echo $nonce_field; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		// display:none, not an off-screen position: browsers' autofill fills off-screen
		// fields (and then real visitors are flagged as spam), but not unrendered ones.
		echo '<div style="display: none !important;" aria-hidden="true">';
		echo '<input type="text" name="shrikant_ae_hp" tabindex="-1" value="" autocomplete="off" />';
		echo sprintf( '<input type="hidden" name="shrikant_ae_ts" value="%s" />', esc_attr( $ts_token ) );
		echo '</div>';
	}

	/**
	 * Preprocess and validate comment submission on server side.
	 *
	 * @param array $commentdata Comment payload.
	 * @return array|WP_Error
	 */
	public function preprocess_comment_submission( array $commentdata ): array|WP_Error {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$post_id = $commentdata['comment_post_ID'] ?? ( isset( $_POST['comment_post_ID'] ) ? (int) wp_unslash( $_POST['comment_post_ID'] ) : 0 );
		if ( ! Shrikant_Article_Engagement_Renderer::is_enabled_for_post( (int) $post_id ) ) {
			return $commentdata;
		}

		// Only run for frontend non-pingback/trackback comments
		if ( 'pingback' === $commentdata['comment_type'] || 'trackback' === $commentdata['comment_type'] ) {
			return $commentdata;
		}

		// Moderators are trusted, and the comment boxes in wp-admin do not carry this
		// plugin's honeypot and timestamp fields, so the checks below would always fail.
		if ( is_user_logged_in() && current_user_can( 'moderate_comments' ) ) {
			return $commentdata;
		}

		// 1. Check guest comment permissions
		if ( ! is_user_logged_in() && ! Shrikant_Article_Engagement_Settings::get( 'allow_guest_comments', true ) ) {
			wp_die( esc_html__( 'Guest comments are currently disabled.', 'shrikant-article-engagement' ), esc_html__( 'Comment Error', 'shrikant-article-engagement' ), array( 'response' => 403, 'back_link' => true ) );
		}

		// 2. Security checks (Honeypot, Timestamp)
		if ( Shrikant_Article_Engagement_Settings::get( 'honeypot_enabled', true ) ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Missing
			$hp_value = isset( $_POST['shrikant_ae_hp'] ) ? sanitize_text_field( wp_unslash( $_POST['shrikant_ae_hp'] ) ) : '';
			if ( ! Shrikant_Article_Engagement_Security::verify_honeypot( $hp_value ) ) {
				wp_die( esc_html__( 'Spam detected. Your comment could not be submitted.', 'shrikant-article-engagement' ), esc_html__( 'Spam Filter', 'shrikant-article-engagement' ), array( 'response' => 400, 'back_link' => true ) );
			}
		}

		if ( Shrikant_Article_Engagement_Settings::get( 'submission_time_protection', true ) ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Missing
			$ts_token = isset( $_POST['shrikant_ae_ts'] ) ? sanitize_text_field( wp_unslash( $_POST['shrikant_ae_ts'] ) ) : '';
			$min_time = (int) Shrikant_Article_Engagement_Settings::get( 'min_submission_time', 2 );
			if ( ! Shrikant_Article_Engagement_Security::verify_timestamp_token( $ts_token, $min_time ) ) {
				wp_die( esc_html__( 'You submitted the form too fast. Please take a moment and try again.', 'shrikant-article-engagement' ), esc_html__( 'Security Check', 'shrikant-article-engagement' ), array( 'response' => 400, 'back_link' => true ) );
			}
		}

		// 3. Rate limiting check
		if ( Shrikant_Article_Engagement_Settings::get( 'rate_limiting_enabled', true ) ) {
			$max_count = (int) Shrikant_Article_Engagement_Settings::get( 'rate_limit_count', 10 );
			$win_time  = (int) Shrikant_Article_Engagement_Settings::get( 'rate_limit_time', 1 );

			if ( ! Shrikant_Article_Engagement_Rate_Limiter::check_rate_limit( 'comment', $max_count, $win_time ) ) {
				wp_die( esc_html__( 'Please wait before submitting another comment.', 'shrikant-article-engagement' ), esc_html__( 'Comment Rate Limit', 'shrikant-article-engagement' ), array( 'response' => 429, 'back_link' => true ) );
			}
		}

		// 4. Validate Guest fields if not logged in
		if ( ! is_user_logged_in() ) {
			// Name validation
			$name_val = Shrikant_Article_Engagement_Validation::validate_name( $commentdata['comment_author'] ?? '' );
			if ( is_wp_error( $name_val ) ) {
				$this->handle_validation_error( $name_val->get_error_message(), (int) $post_id );
			}
			$commentdata['comment_author'] = $name_val;

			// Email validation
			$email_mode = Shrikant_Article_Engagement_Settings::get( 'email_requirement', 'optional' );
			$email_val  = Shrikant_Article_Engagement_Validation::validate_email( $commentdata['comment_author_email'] ?? '', $email_mode );
			if ( is_wp_error( $email_val ) ) {
				$this->handle_validation_error( $email_val->get_error_message(), (int) $post_id );
			}
			$commentdata['comment_author_email'] = $email_val;
		}

		// 5. Validate Comment body text
		$comment_val = Shrikant_Article_Engagement_Validation::validate_comment( $commentdata['comment_content'] ?? '', 2, 2000 );
		if ( is_wp_error( $comment_val ) ) {
			$this->handle_validation_error( $comment_val->get_error_message(), (int) $post_id );
		}
		$commentdata['comment_content'] = $comment_val;

		// Record action for rate limiting
		if ( Shrikant_Article_Engagement_Settings::get( 'rate_limiting_enabled', true ) ) {
			$win_time = (int) Shrikant_Article_Engagement_Settings::get( 'rate_limit_time', 1 );
			Shrikant_Article_Engagement_Rate_Limiter::record_action( 'comment', $win_time );
		}

		return $commentdata;
	}

	/**
	 * Redirect back to article comment form with error parameter instead of wp_die.
	 *
	 * @param string $message Error message.
	 * @param int    $post_id Post ID.
	 * @return void
	 */
	private function handle_validation_error( string $message, int $post_id ): void {
		$referer = wp_get_referer();
		if ( ! $referer ) {
			$referer = get_permalink( $post_id );
		}
		if ( ! $referer ) {
			wp_die( esc_html( $message ), esc_html__( 'Comment Error', 'shrikant-article-engagement' ), array( 'response' => 400, 'back_link' => true ) );
		}
		$target = add_query_arg( 'sae_comment_err', rawurlencode( $message ), $referer );
		if ( ! str_contains( $target, '#respond' ) && ! str_contains( $target, '#comments' ) ) {
			$target .= '#respond';
		}
		wp_safe_redirect( $target );
		exit;
	}
}
