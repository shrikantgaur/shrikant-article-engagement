<?php
/**
 * Admin Screen Management for Shrikant Article Engagement.
 * Clean, User-Friendly, Native WordPress UI with Full-Width Live Preview.
 *
 * @package Shrikant_Article_Engagement
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shrikant_Article_Engagement_Admin {

	public const PAGE_SLUG = 'shrikant-article-engagement';

	/**
	 * Register hooks.
	 */
	public function register_hooks(): void {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_filter( 'plugin_action_links_' . SHRIKANT_ARTICLE_ENGAGEMENT_BASENAME, array( $this, 'add_settings_link' ) );
	}

	/**
	 * Add plugin action link to Settings.
	 *
	 * @param array $links Action links.
	 * @return array
	 */
	public function add_settings_link( array $links ): array {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'admin.php?page=' . self::PAGE_SLUG ) ),
			esc_html__( 'Settings', 'shrikant-article-engagement' )
		);
		array_unshift( $links, $settings_link );
		return $links;
	}

	/**
	 * Add admin menu item.
	 */
	public function add_admin_menu(): void {
		add_menu_page(
			__( 'Shrikant Article Engagement – Likes, Guest Comments & Social Sharing', 'shrikant-article-engagement' ),
			__( 'Article Engagement', 'shrikant-article-engagement' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render_settings_page' ),
			'dashicons-thumbs-up',
			26
		);
	}

	/**
	 * Register settings option.
	 */
	public function register_settings(): void {
		register_setting(
			'shrikant_article_engagement_options_group',
			Shrikant_Article_Engagement_Settings::OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'Shrikant_Article_Engagement_Settings', 'sanitize' ),
			)
		);
	}

	/**
	 * Enqueue admin scripts & styles on plugin settings page only.
	 *
	 * @param string $hook_suffix Page hook.
	 */
	public function enqueue_admin_assets( string $hook_suffix ): void {
		if ( 'toplevel_page_' . self::PAGE_SLUG !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'dashicons' );

		wp_enqueue_style(
			'shrikant-ae-public-preview-css',
			SHRIKANT_ARTICLE_ENGAGEMENT_URL . 'public/css/article-engagement.css',
			array(),
			SHRIKANT_ARTICLE_ENGAGEMENT_VERSION
		);

		wp_enqueue_style(
			'shrikant-ae-admin-css',
			SHRIKANT_ARTICLE_ENGAGEMENT_URL . 'admin/css/admin.css',
			array( 'dashicons', 'shrikant-ae-public-preview-css' ),
			SHRIKANT_ARTICLE_ENGAGEMENT_VERSION
		);

		wp_enqueue_script(
			'shrikant-ae-admin-js',
			SHRIKANT_ARTICLE_ENGAGEMENT_URL . 'admin/js/admin.js',
			array( 'jquery', 'wp-color-picker' ),
			SHRIKANT_ARTICLE_ENGAGEMENT_VERSION,
			true
		);
	}

	/**
	 * Render settings page view.
	 */
	/**
	 * Render settings page view.
	 */
	/**
	 * Render settings page view.
	 */
	/**
	 * Render settings page view.
	 */
	/**
	 * Render settings page view.
	 */
	/**
	 * Render settings page view.
	 */
	/**
	 * Render settings page view.
	 */
	public function render_settings_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'shrikant-article-engagement' ) );
		}

		$options     = Shrikant_Article_Engagement_Settings::get_all();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$saved       = isset( $_GET['settings-updated'] ) && 'true' === $_GET['settings-updated'];
		$option_name = Shrikant_Article_Engagement_Settings::OPTION_KEY;
		?>
		<div class="wrap shrikant-ae-admin-wrap">

			<!-- Title Banner Header Card -->
			<div class="shrikant-ae-header-card">
				<div class="shrikant-ae-header-title-group">
					<div class="shrikant-ae-brand-badge">
						<span class="dashicons dashicons-thumbs-up"></span>
					</div>
					<div class="shrikant-ae-title-meta">
						<h1 class="shrikant-ae-plugin-title"><?php esc_html_e( 'Shrikant Article Engagement', 'shrikant-article-engagement' ); ?></h1>
						<p class="shrikant-ae-plugin-subtitle"><?php esc_html_e( 'Interactive Likes, Commenting & Social Sharing for WordPress Articles', 'shrikant-article-engagement' ); ?></p>
					</div>
				</div>
				<button type="button" class="shrikant-ae-preview-modal-trigger" id="sae_open_preview_modal">
					<span class="dashicons dashicons-visibility"></span>
					<span><?php esc_html_e( 'Live Preview', 'shrikant-article-engagement' ); ?></span>
				</button>
			</div>

			<?php if ( $saved ) : ?>
				<div class="shrikant-ae-toast-banner" id="sae_toast_notice">
					<div class="shrikant-ae-toast-content">
						<span class="dashicons dashicons-yes-alt"></span>
						<span><?php esc_html_e( 'Settings saved successfully.', 'shrikant-article-engagement' ); ?></span>
					</div>
					<button type="button" class="shrikant-ae-toast-close" id="sae_toast_close" title="Close">&times;</button>
				</div>
			<?php endif; ?>

			<!-- Pill Tabs Navigation Bar -->
			<div class="shrikant-ae-tab-bar" role="tablist">
				<a href="#tab-general" class="shrikant-ae-tab-pill active" data-tab="general">
					<span class="dashicons dashicons-admin-generic"></span>
					<span><?php esc_html_e( 'General', 'shrikant-article-engagement' ); ?></span>
				</a>
				<a href="#tab-comments" class="shrikant-ae-tab-pill" data-tab="comments">
					<span class="dashicons dashicons-admin-comments"></span>
					<span><?php esc_html_e( 'Comments', 'shrikant-article-engagement' ); ?></span>
				</a>
				<a href="#tab-engagement" class="shrikant-ae-tab-pill" data-tab="engagement">
					<span class="dashicons dashicons-heart"></span>
					<span><?php esc_html_e( 'Engagement & Mobile', 'shrikant-article-engagement' ); ?></span>
				</a>
				<a href="#tab-appearance" class="shrikant-ae-tab-pill" data-tab="appearance">
					<span class="dashicons dashicons-art"></span>
					<span><?php esc_html_e( 'Appearance & Spam', 'shrikant-article-engagement' ); ?></span>
				</a>
			</div>

			<form method="post" action="options.php" id="shrikant-ae-admin-form">
				<?php settings_fields( 'shrikant_article_engagement_options_group' ); ?>
				<input type="hidden" name="sae_active_tab" id="sae_active_tab" value="general" />

				<div class="shrikant-ae-tab-contents">

					<!-- ================================================
					     TAB 1: GENERAL
					     ================================================ -->
					<div class="shrikant-ae-tab-pane active" id="tab-general">
						<div class="shrikant-ae-card">
							<div class="shrikant-ae-card-header">
								<h2><?php esc_html_e( 'General Settings', 'shrikant-article-engagement' ); ?></h2>
								<p class="shrikant-ae-card-desc"><?php esc_html_e( 'Control where and how the engagement bar appears on your site.', 'shrikant-article-engagement' ); ?></p>
							</div>
							<div class="shrikant-ae-card-body">

								<div class="shrikant-ae-field-row">
									<div class="shrikant-ae-field-info">
										<label class="shrikant-ae-field-title"><?php esc_html_e( 'Show Engagement Section', 'shrikant-article-engagement' ); ?></label>
										<p class="shrikant-ae-field-desc"><?php esc_html_e( 'Display the engagement bar (likes, comments, share) on article pages.', 'shrikant-article-engagement' ); ?></p>
									</div>
									<div class="shrikant-ae-field-control">
										<label class="shrikant-ae-switch">
											<input type="checkbox" name="<?php echo esc_attr( $option_name ); ?>[show_engagement_section]" id="sae_opt_show_section" value="1" <?php checked( $options['show_engagement_section'] ); ?> />
											<span class="shrikant-ae-slider"></span>
										</label>
									</div>
								</div>

								<div class="shrikant-ae-divider"></div>

								<!-- Target Post Types as Modern Custom Dropdown -->
								<div class="shrikant-ae-field-row">
									<div class="shrikant-ae-field-info">
										<label class="shrikant-ae-field-title"><?php esc_html_e( 'Target Post Types', 'shrikant-article-engagement' ); ?></label>
										<p class="shrikant-ae-field-desc"><?php esc_html_e( 'Select which post types will display the engagement bar.', 'shrikant-article-engagement' ); ?></p>
									</div>
									<div class="shrikant-ae-field-control">
										<div class="shrikant-ae-custom-dropdown" id="sae_post_types_dropdown">
											<button type="button" class="shrikant-ae-dropdown-toggle" id="sae_post_types_toggle">
												<span class="shrikant-ae-dropdown-selected-text" id="sae_post_types_summary">
													<?php esc_html_e( 'Select Target Post Types', 'shrikant-article-engagement' ); ?>
												</span>
												<span class="dashicons dashicons-arrow-down-alt2"></span>
											</button>

											<div class="shrikant-ae-dropdown-menu" id="sae_post_types_menu">
												<?php
												$public_post_types = get_post_types( array( 'public' => true ), 'objects' );
												foreach ( $public_post_types as $pt ) :
													if ( 'attachment' === $pt->name ) continue;
													$checked = in_array( $pt->name, (array) $options['post_types'], true );
													?>
													<label class="shrikant-ae-dropdown-item <?php echo $checked ? 'is-selected' : ''; ?>">
														<input type="checkbox" name="<?php echo esc_attr( $option_name ); ?>[post_types][]" value="<?php echo esc_attr( $pt->name ); ?>" <?php checked( $checked ); ?> class="sae-pt-checkbox" />
														<span class="dashicons dashicons-admin-post"></span>
														<span class="shrikant-ae-pt-name"><?php echo esc_html( $pt->label ); ?></span>
														<span class="shrikant-ae-pt-slug">(<?php echo esc_html( $pt->name ); ?>)</span>
													</label>
												<?php endforeach; ?>
											</div>
										</div>
									</div>
								</div>

								<div class="shrikant-ae-divider"></div>

								<div class="shrikant-ae-field-row">
									<div class="shrikant-ae-field-info">
										<label class="shrikant-ae-field-title" for="sae_position"><?php esc_html_e( 'Position', 'shrikant-article-engagement' ); ?></label>
										<p class="shrikant-ae-field-desc"><?php esc_html_e( 'Where to display the engagement bar relative to article content.', 'shrikant-article-engagement' ); ?></p>
									</div>
									<div class="shrikant-ae-field-control">
										<select id="sae_position" name="<?php echo esc_attr( $option_name ); ?>[position]" class="shrikant-ae-select">
											<option value="after_content" <?php selected( $options['position'], 'after_content' ); ?>><?php esc_html_e( 'After Content (Recommended)', 'shrikant-article-engagement' ); ?></option>
											<option value="before_content" <?php selected( $options['position'], 'before_content' ); ?>><?php esc_html_e( 'Before Content', 'shrikant-article-engagement' ); ?></option>
										</select>
									</div>
								</div>

								<div class="shrikant-ae-divider"></div>

								<div class="shrikant-ae-field-row">
									<div class="shrikant-ae-field-info">
										<label class="shrikant-ae-field-title" for="sae_opt_scroll_comments"><?php esc_html_e( 'Scroll to Comments on Click', 'shrikant-article-engagement' ); ?></label>
										<p class="shrikant-ae-field-desc"><?php esc_html_e( 'Smooth-scroll to the comment section when the comment button is clicked.', 'shrikant-article-engagement' ); ?></p>
									</div>
									<div class="shrikant-ae-field-control">
										<label class="shrikant-ae-switch">
											<input type="checkbox" name="<?php echo esc_attr( $option_name ); ?>[scroll_to_comments]" id="sae_opt_scroll_comments" value="1" <?php checked( $options['scroll_to_comments'] ); ?> />
											<span class="shrikant-ae-slider"></span>
										</label>
									</div>
								</div>

							</div>
						</div>
					</div><!-- /tab-general -->

					<!-- ================================================
					     TAB 2: COMMENTS
					     ================================================ -->
					<div class="shrikant-ae-tab-pane" id="tab-comments">
						<div class="shrikant-ae-card">
							<div class="shrikant-ae-card-header">
								<h2><?php esc_html_e( 'Comment Settings', 'shrikant-article-engagement' ); ?></h2>
								<p class="shrikant-ae-card-desc"><?php esc_html_e( 'Configure guest commenting, moderation, email rules and section titles.', 'shrikant-article-engagement' ); ?></p>
							</div>
							<div class="shrikant-ae-card-body">

								<div class="shrikant-ae-field-row">
									<div class="shrikant-ae-field-info">
										<label class="shrikant-ae-field-title" for="sae_opt_guest_comments"><?php esc_html_e( 'Allow Guest Comments', 'shrikant-article-engagement' ); ?></label>
										<p class="shrikant-ae-field-desc"><?php esc_html_e( 'Let visitors comment without being logged in.', 'shrikant-article-engagement' ); ?></p>
									</div>
									<div class="shrikant-ae-field-control">
										<label class="shrikant-ae-switch">
											<input type="checkbox" name="<?php echo esc_attr( $option_name ); ?>[allow_guest_comments]" id="sae_opt_guest_comments" value="1" <?php checked( $options['allow_guest_comments'] ); ?> />
											<span class="shrikant-ae-slider"></span>
										</label>
									</div>
								</div>

								<div class="shrikant-ae-divider"></div>

								<div class="shrikant-ae-field-row">
									<div class="shrikant-ae-field-info">
										<label class="shrikant-ae-field-title" for="sae_opt_auto_approve"><?php esc_html_e( 'Auto Approve Comments', 'shrikant-article-engagement' ); ?></label>
										<p class="shrikant-ae-field-desc"><?php esc_html_e( 'Approve comments instantly without admin review.', 'shrikant-article-engagement' ); ?></p>
									</div>
									<div class="shrikant-ae-field-control">
										<label class="shrikant-ae-switch">
											<input type="checkbox" name="<?php echo esc_attr( $option_name ); ?>[auto_approve_comments]" id="sae_opt_auto_approve" value="1" <?php checked( $options['auto_approve_comments'] ); ?> />
											<span class="shrikant-ae-slider"></span>
										</label>
									</div>
								</div>

								<div class="shrikant-ae-divider"></div>

								<div class="shrikant-ae-field-row">
									<div class="shrikant-ae-field-info">
										<label class="shrikant-ae-field-title" for="sae_opt_show_comment_count"><?php esc_html_e( 'Show Comment Count', 'shrikant-article-engagement' ); ?></label>
										<p class="shrikant-ae-field-desc"><?php esc_html_e( 'Display total comment count badge on the engagement bar.', 'shrikant-article-engagement' ); ?></p>
									</div>
									<div class="shrikant-ae-field-control">
										<label class="shrikant-ae-switch">
											<input type="checkbox" name="<?php echo esc_attr( $option_name ); ?>[show_comment_count]" id="sae_opt_show_comment_count" value="1" <?php checked( $options['show_comment_count'] ); ?> />
											<span class="shrikant-ae-slider"></span>
										</label>
									</div>
								</div>

								<div class="shrikant-ae-divider"></div>

								<div class="shrikant-ae-field-row">
									<div class="shrikant-ae-field-info">
										<label class="shrikant-ae-field-title"><?php esc_html_e( 'Email Requirement', 'shrikant-article-engagement' ); ?></label>
										<p class="shrikant-ae-field-desc"><?php esc_html_e( 'Set the email field rule for the comment form.', 'shrikant-article-engagement' ); ?></p>
									</div>
									<div class="shrikant-ae-field-control">
										<div class="shrikant-ae-radio-cards">
											<label class="shrikant-ae-radio-card <?php echo 'required' === $options['email_requirement'] ? 'is-selected' : ''; ?>">
												<input type="radio" name="<?php echo esc_attr( $option_name ); ?>[email_requirement]" value="required" <?php checked( $options['email_requirement'], 'required' ); ?> />
												<div class="shrikant-ae-radio-card-content">
													<strong><?php esc_html_e( 'Required', 'shrikant-article-engagement' ); ?></strong>
													<span><?php esc_html_e( 'Valid email mandatory', 'shrikant-article-engagement' ); ?></span>
												</div>
											</label>
											<label class="shrikant-ae-radio-card <?php echo 'optional' === $options['email_requirement'] ? 'is-selected' : ''; ?>">
												<input type="radio" name="<?php echo esc_attr( $option_name ); ?>[email_requirement]" value="optional" <?php checked( $options['email_requirement'], 'optional' ); ?> />
												<div class="shrikant-ae-radio-card-content">
													<strong><?php esc_html_e( 'Optional', 'shrikant-article-engagement' ); ?></strong>
													<span><?php esc_html_e( 'Email shown, not required', 'shrikant-article-engagement' ); ?></span>
												</div>
											</label>
											<label class="shrikant-ae-radio-card <?php echo 'disabled' === $options['email_requirement'] ? 'is-selected' : ''; ?>">
												<input type="radio" name="<?php echo esc_attr( $option_name ); ?>[email_requirement]" value="disabled" <?php checked( $options['email_requirement'], 'disabled' ); ?> />
												<div class="shrikant-ae-radio-card-content">
													<strong><?php esc_html_e( 'Disabled', 'shrikant-article-engagement' ); ?></strong>
													<span><?php esc_html_e( 'Email field hidden', 'shrikant-article-engagement' ); ?></span>
												</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div><!-- /tab-comments -->

					<!-- ================================================
					     TAB 3: ENGAGEMENT & MOBILE (Side-by-side 2-column cards)
					     ================================================ -->
					<div class="shrikant-ae-tab-pane" id="tab-engagement">
						<div class="shrikant-ae-cards-grid">

							<!-- Likes & Sharing Card -->
							<div class="shrikant-ae-card">
								<div class="shrikant-ae-card-header">
									<h2><?php esc_html_e( 'Likes & Sharing', 'shrikant-article-engagement' ); ?></h2>
									<p class="shrikant-ae-card-desc"><?php esc_html_e( 'Configure 1-click likes and social platform share options.', 'shrikant-article-engagement' ); ?></p>
								</div>
								<div class="shrikant-ae-card-body">

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title" for="sae_opt_enable_likes"><?php esc_html_e( 'Enable Article Likes', 'shrikant-article-engagement' ); ?></label>
										</div>
										<div class="shrikant-ae-field-control">
											<label class="shrikant-ae-switch">
												<input type="checkbox" name="<?php echo esc_attr( $option_name ); ?>[enable_likes]" id="sae_opt_enable_likes" value="1" <?php checked( $options['enable_likes'] ); ?> />
												<span class="shrikant-ae-slider"></span>
											</label>
										</div>
									</div>

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title" for="sae_opt_show_like_count"><?php esc_html_e( 'Show Like Count', 'shrikant-article-engagement' ); ?></label>
										</div>
										<div class="shrikant-ae-field-control">
											<label class="shrikant-ae-switch">
												<input type="checkbox" name="<?php echo esc_attr( $option_name ); ?>[show_like_count]" id="sae_opt_show_like_count" value="1" <?php checked( $options['show_like_count'] ); ?> />
												<span class="shrikant-ae-slider"></span>
											</label>
										</div>
									</div>

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title" for="sae_opt_like_text"><?php esc_html_e( 'Like Button Text', 'shrikant-article-engagement' ); ?></label>
											<p class="shrikant-ae-field-desc"><?php esc_html_e( 'In “Was this helpful?” mode this is the Yes button.', 'shrikant-article-engagement' ); ?></p>
										</div>
										<div class="shrikant-ae-field-control">
											<input type="text" class="regular-text" name="<?php echo esc_attr( $option_name ); ?>[like_text]" id="sae_opt_like_text" value="<?php echo esc_attr( $options['like_text'] ?? '' ); ?>" />
										</div>
									</div>

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title" for="sae_opt_liked_text"><?php esc_html_e( 'Text After Liking', 'shrikant-article-engagement' ); ?></label>
										</div>
										<div class="shrikant-ae-field-control">
											<input type="text" class="regular-text" name="<?php echo esc_attr( $option_name ); ?>[liked_text]" id="sae_opt_liked_text" value="<?php echo esc_attr( $options['liked_text'] ?? '' ); ?>" />
										</div>
									</div>

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title" for="sae_opt_count_min"><?php esc_html_e( 'Show the Count From', 'shrikant-article-engagement' ); ?></label>
											<p class="shrikant-ae-field-desc"><?php esc_html_e( 'Hide the like count until an article has this many likes. 0 = always show.', 'shrikant-article-engagement' ); ?></p>
										</div>
										<div class="shrikant-ae-field-control">
											<input type="number" min="0" max="1000" class="small-text" name="<?php echo esc_attr( $option_name ); ?>[count_min]" id="sae_opt_count_min" value="<?php echo esc_attr( (string) ( $options['count_min'] ?? 0 ) ); ?>" />
										</div>
									</div>

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title" for="sae_opt_vote_style"><?php esc_html_e( 'Vote Style', 'shrikant-article-engagement' ); ?></label>
											<p class="shrikant-ae-field-desc"><?php esc_html_e( '“Was this helpful?” adds a No button and asks readers what was missing — see the answers under Insights.', 'shrikant-article-engagement' ); ?></p>
										</div>
										<div class="shrikant-ae-field-control">
											<select name="<?php echo esc_attr( $option_name ); ?>[vote_style]" id="sae_opt_vote_style">
												<option value="like" <?php selected( $options['vote_style'] ?? 'like', 'like' ); ?>><?php esc_html_e( 'Like button', 'shrikant-article-engagement' ); ?></option>
												<option value="helpful" <?php selected( $options['vote_style'] ?? 'like', 'helpful' ); ?>><?php esc_html_e( 'Was this helpful? (Yes / No)', 'shrikant-article-engagement' ); ?></option>
											</select>
										</div>
									</div>

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title" for="sae_opt_helpful_question"><?php esc_html_e( 'Question', 'shrikant-article-engagement' ); ?></label>
										</div>
										<div class="shrikant-ae-field-control">
											<input type="text" class="regular-text" name="<?php echo esc_attr( $option_name ); ?>[helpful_question]" id="sae_opt_helpful_question" value="<?php echo esc_attr( $options['helpful_question'] ?? '' ); ?>" />
										</div>
									</div>

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title" for="sae_opt_down_text"><?php esc_html_e( '“No” Button Text', 'shrikant-article-engagement' ); ?></label>
											<p class="shrikant-ae-field-desc"><?php esc_html_e( 'The Yes button uses the Like text above.', 'shrikant-article-engagement' ); ?></p>
										</div>
										<div class="shrikant-ae-field-control">
											<input type="text" class="regular-text" name="<?php echo esc_attr( $option_name ); ?>[down_text]" id="sae_opt_down_text" value="<?php echo esc_attr( $options['down_text'] ?? '' ); ?>" />
										</div>
									</div>

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title" for="sae_opt_down_reasons"><?php esc_html_e( 'Reasons to Offer', 'shrikant-article-engagement' ); ?></label>
											<p class="shrikant-ae-field-desc"><?php esc_html_e( 'One per line, up to 8. Shown after “No”.', 'shrikant-article-engagement' ); ?></p>
										</div>
										<div class="shrikant-ae-field-control">
											<textarea rows="4" class="large-text" name="<?php echo esc_attr( $option_name ); ?>[down_reasons]" id="sae_opt_down_reasons"><?php echo esc_textarea( $options['down_reasons'] ?? '' ); ?></textarea>
										</div>
									</div>

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title" for="sae_opt_thanks_text"><?php esc_html_e( 'Thank-you Message', 'shrikant-article-engagement' ); ?></label>
										</div>
										<div class="shrikant-ae-field-control">
											<input type="text" class="regular-text" name="<?php echo esc_attr( $option_name ); ?>[thanks_text]" id="sae_opt_thanks_text" value="<?php echo esc_attr( $options['thanks_text'] ?? '' ); ?>" />
										</div>
									</div>

									<div class="shrikant-ae-divider"></div>

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title" for="sae_opt_enable_sharing"><?php esc_html_e( 'Enable Article Sharing', 'shrikant-article-engagement' ); ?></label>
										</div>
										<div class="shrikant-ae-field-control">
											<label class="shrikant-ae-switch">
												<input type="checkbox" name="<?php echo esc_attr( $option_name ); ?>[enable_sharing]" id="sae_opt_enable_sharing" value="1" <?php checked( $options['enable_sharing'] ); ?> />
												<span class="shrikant-ae-slider"></span>
											</label>
										</div>
									</div>

									<div class="shrikant-ae-divider"></div>

									<div class="shrikant-ae-field-info" style="margin-bottom:10px;">
										<label class="shrikant-ae-field-title"><?php esc_html_e( 'Share Platforms', 'shrikant-article-engagement' ); ?></label>
									</div>
									<div class="shrikant-ae-checkbox-grid">
										<?php
										$all_services = array(
											'whatsapp'  => __( 'WhatsApp', 'shrikant-article-engagement' ),
											'facebook'  => __( 'Facebook', 'shrikant-article-engagement' ),
											'x'         => __( 'X (Twitter)', 'shrikant-article-engagement' ),
											'telegram'  => __( 'Telegram', 'shrikant-article-engagement' ),
											'copy_link' => __( 'Copy Link', 'shrikant-article-engagement' ),
										);
										foreach ( $all_services as $s_key => $s_label ) :
											$checked = in_array( $s_key, (array) $options['share_services'], true );
											?>
											<label class="shrikant-ae-checkbox-chip <?php echo $checked ? 'is-selected' : ''; ?>">
												<input type="checkbox" name="<?php echo esc_attr( $option_name ); ?>[share_services][]" value="<?php echo esc_attr( $s_key ); ?>" <?php checked( $checked ); ?> />
												<span><?php echo esc_html( $s_label ); ?></span>
											</label>
										<?php endforeach; ?>
									</div>

								</div>
							</div>

							<!-- Mobile Controls Card -->
							<div class="shrikant-ae-card">
								<div class="shrikant-ae-card-header">
									<h2><?php esc_html_e( 'Mobile Controls', 'shrikant-article-engagement' ); ?></h2>
									<p class="shrikant-ae-card-desc"><?php esc_html_e( 'Sticky bar and floating button controls for mobile screens.', 'shrikant-article-engagement' ); ?></p>
								</div>
								<div class="shrikant-ae-card-body">

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title" for="sae_opt_floating"><?php esc_html_e( 'Floating Comment Button', 'shrikant-article-engagement' ); ?></label>
											<p class="shrikant-ae-field-desc"><?php esc_html_e( 'Fixed badge at bottom-right corner.', 'shrikant-article-engagement' ); ?></p>
										</div>
										<div class="shrikant-ae-field-control">
											<label class="shrikant-ae-switch">
												<input type="checkbox" name="<?php echo esc_attr( $option_name ); ?>[floating_comment_button]" id="sae_opt_floating" value="1" <?php checked( $options['floating_comment_button'] ); ?> />
												<span class="shrikant-ae-slider"></span>
											</label>
										</div>
									</div>

									<div class="shrikant-ae-divider"></div>

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title" for="sae_opt_sticky"><?php esc_html_e( 'Mobile Sticky Bar', 'shrikant-article-engagement' ); ?></label>
											<p class="shrikant-ae-field-desc"><?php esc_html_e( 'Persistent action bar pinned to bottom.', 'shrikant-article-engagement' ); ?></p>
										</div>
										<div class="shrikant-ae-field-control">
											<label class="shrikant-ae-switch">
												<input type="checkbox" name="<?php echo esc_attr( $option_name ); ?>[mobile_sticky_bar]" id="sae_opt_sticky" value="1" <?php checked( $options['mobile_sticky_bar'] ); ?> />
												<span class="shrikant-ae-slider"></span>
											</label>
										</div>
									</div>

									<div class="shrikant-ae-divider"></div>

									<div class="shrikant-ae-field-info" style="margin-bottom:12px;">
										<label class="shrikant-ae-field-title"><?php esc_html_e( 'Sticky Bar Style', 'shrikant-article-engagement' ); ?></label>
									</div>
									<div class="shrikant-ae-radio-cards">
										<label class="shrikant-ae-radio-card <?php echo 'floating_pill' === ( $options['mobile_sticky_style'] ?? 'floating_pill' ) ? 'is-selected' : ''; ?>">
											<input type="radio" name="<?php echo esc_attr( $option_name ); ?>[mobile_sticky_style]" value="floating_pill" <?php checked( $options['mobile_sticky_style'] ?? 'floating_pill', 'floating_pill' ); ?> />
											<div class="shrikant-ae-radio-card-content">
												<strong><?php esc_html_e( 'Floating Pill', 'shrikant-article-engagement' ); ?></strong>
												<span><?php esc_html_e( 'Glassmorphic floating bar', 'shrikant-article-engagement' ); ?></span>
											</div>
										</label>
										<label class="shrikant-ae-radio-card <?php echo 'full_width' === ( $options['mobile_sticky_style'] ?? 'floating_pill' ) ? 'is-selected' : ''; ?>">
											<input type="radio" name="<?php echo esc_attr( $option_name ); ?>[mobile_sticky_style]" value="full_width" <?php checked( $options['mobile_sticky_style'] ?? 'floating_pill', 'full_width' ); ?> />
											<div class="shrikant-ae-radio-card-content">
												<strong><?php esc_html_e( 'Full Width', 'shrikant-article-engagement' ); ?></strong>
												<span><?php esc_html_e( 'Edge-to-edge sticky bar', 'shrikant-article-engagement' ); ?></span>
											</div>
										</label>
										<label class="shrikant-ae-radio-card <?php echo 'minimal_icons' === ( $options['mobile_sticky_style'] ?? 'floating_pill' ) ? 'is-selected' : ''; ?>">
											<input type="radio" name="<?php echo esc_attr( $option_name ); ?>[mobile_sticky_style]" value="minimal_icons" <?php checked( $options['mobile_sticky_style'] ?? 'floating_pill', 'minimal_icons' ); ?> />
											<div class="shrikant-ae-radio-card-content">
												<strong><?php esc_html_e( 'Minimal Icons', 'shrikant-article-engagement' ); ?></strong>
												<span><?php esc_html_e( 'Compact icon bar', 'shrikant-article-engagement' ); ?></span>
											</div>
										</label>
									</div>

								</div>
							</div>

						</div>
					</div><!-- /tab-engagement -->

					<!-- ================================================
					     TAB 4: APPEARANCE & SPAM (Side-by-side 2-column cards)
					     ================================================ -->
					<div class="shrikant-ae-tab-pane" id="tab-appearance">
						<div class="shrikant-ae-cards-grid">

							<!-- Style & Colors Card -->
							<div class="shrikant-ae-card">
								<div class="shrikant-ae-card-header">
									<h2><?php esc_html_e( 'Appearance & Style', 'shrikant-article-engagement' ); ?></h2>
									<p class="shrikant-ae-card-desc"><?php esc_html_e( 'Customize engagement bar colors and design style.', 'shrikant-article-engagement' ); ?></p>
								</div>
								<div class="shrikant-ae-card-body">

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title"><?php esc_html_e( '1-Click Presets', 'shrikant-article-engagement' ); ?></label>
										</div>
										<div class="shrikant-ae-field-control">
											<div class="shrikant-ae-preset-grid">
												<button type="button" class="shrikant-ae-preset-chip" data-color="#5850ec" style="background:#5850ec;" title="Indigo Pro"></button>
												<button type="button" class="shrikant-ae-preset-chip" data-color="#2563eb" style="background:#2563eb;" title="Royal Blue"></button>
												<button type="button" class="shrikant-ae-preset-chip" data-color="#10b981" style="background:#10b981;" title="Emerald Green"></button>
												<button type="button" class="shrikant-ae-preset-chip" data-color="#e11d48" style="background:#e11d48;" title="Rose Crimson"></button>
												<button type="button" class="shrikant-ae-preset-chip" data-color="#0f172a" style="background:#0f172a;" title="Slate Dark"></button>
												<button type="button" class="shrikant-ae-preset-chip" data-color="#d97706" style="background:#d97706;" title="Amber Gold"></button>
											</div>
										</div>
									</div>

									<div class="shrikant-ae-divider"></div>

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title"><?php esc_html_e( 'Primary Color', 'shrikant-article-engagement' ); ?></label>
										</div>
										<div class="shrikant-ae-field-control">
											<input type="text" id="sae_primary_color" name="<?php echo esc_attr( $option_name ); ?>[primary_color]" value="<?php echo esc_attr( $options['primary_color'] ); ?>" class="shrikant-ae-color-picker" data-default-color="#5850ec" />
										</div>
									</div>

									<div class="shrikant-ae-divider"></div>

									<div class="shrikant-ae-field-info" style="margin-bottom:12px;">
										<label class="shrikant-ae-field-title"><?php esc_html_e( 'Bar Container Style', 'shrikant-article-engagement' ); ?></label>
									</div>
									<div class="shrikant-ae-radio-cards">
										<label class="shrikant-ae-radio-card <?php echo 'outlined' === $options['engagement_style'] ? 'is-selected' : ''; ?>">
											<input type="radio" name="<?php echo esc_attr( $option_name ); ?>[engagement_style]" value="outlined" <?php checked( $options['engagement_style'], 'outlined' ); ?> />
											<div class="shrikant-ae-radio-card-content">
												<strong><?php esc_html_e( 'Outlined', 'shrikant-article-engagement' ); ?></strong>
												<span><?php esc_html_e( 'Subtle border container', 'shrikant-article-engagement' ); ?></span>
											</div>
										</label>
										<label class="shrikant-ae-radio-card <?php echo 'rounded' === $options['engagement_style'] ? 'is-selected' : ''; ?>">
											<input type="radio" name="<?php echo esc_attr( $option_name ); ?>[engagement_style]" value="rounded" <?php checked( $options['engagement_style'], 'rounded' ); ?> />
											<div class="shrikant-ae-radio-card-content">
												<strong><?php esc_html_e( 'Rounded', 'shrikant-article-engagement' ); ?></strong>
												<span><?php esc_html_e( 'Modern pill shape', 'shrikant-article-engagement' ); ?></span>
											</div>
										</label>
										<label class="shrikant-ae-radio-card <?php echo 'minimal' === $options['engagement_style'] ? 'is-selected' : ''; ?>">
											<input type="radio" name="<?php echo esc_attr( $option_name ); ?>[engagement_style]" value="minimal" <?php checked( $options['engagement_style'], 'minimal' ); ?> />
											<div class="shrikant-ae-radio-card-content">
												<strong><?php esc_html_e( 'Minimal', 'shrikant-article-engagement' ); ?></strong>
												<span><?php esc_html_e( 'No border, clean layout', 'shrikant-article-engagement' ); ?></span>
											</div>
										</label>
									</div>

								</div>
							</div>

							<!-- Spam Protection Card -->
							<div class="shrikant-ae-card">
								<div class="shrikant-ae-card-header">
									<h2><?php esc_html_e( 'Spam Protection', 'shrikant-article-engagement' ); ?></h2>
									<p class="shrikant-ae-card-desc"><?php esc_html_e( 'Lightweight tools to block spam comments automatically.', 'shrikant-article-engagement' ); ?></p>
								</div>
								<div class="shrikant-ae-card-body">

									<div class="shrikant-ae-field-row">
										<div class="shrikant-ae-field-info">
											<label class="shrikant-ae-field-title"><?php esc_html_e( 'Enable Spam Protection', 'shrikant-article-engagement' ); ?></label>
											<p class="shrikant-ae-field-desc"><?php esc_html_e( 'Multi-layered protection (honeypot, fast-bot detection, IP rate limiting) to keep comments 100% spam-free.', 'shrikant-article-engagement' ); ?></p>
										</div>
										<div class="shrikant-ae-field-control">
											<label class="shrikant-ae-switch">
												<input type="checkbox" name="<?php echo esc_attr( $option_name ); ?>[honeypot_enabled]" value="1" <?php checked( $options['honeypot_enabled'] ); ?> />
												<span class="shrikant-ae-slider"></span>
											</label>
										</div>
									</div>

								</div>
							</div>

						</div>
					</div><!-- /tab-appearance -->

				</div><!-- /shrikant-ae-tab-contents -->

				<!-- Sticky Footer Save Bar (Respects WP Admin Left Sidebar Menu Width) -->
				<div class="shrikant-ae-sticky-footer">
					<div class="shrikant-ae-sticky-footer-inner">
						<span class="shrikant-ae-save-hint"><?php esc_html_e( 'Changes apply to all articles automatically.', 'shrikant-article-engagement' ); ?></span>
						<button type="submit" name="submit" id="submit" class="button button-primary button-large shrikant-ae-save-btn <?php echo $saved ? 'just-saved' : ''; ?>">
							<span class="dashicons dashicons-saved" style="margin-top:3px;"></span>
							<span class="sae-btn-text"><?php echo $saved ? esc_html__( 'Settings Saved!', 'shrikant-article-engagement' ) : esc_html__( 'Save Settings', 'shrikant-article-engagement' ); ?></span>
						</button>
					</div>
				</div>

			</form>

			<!-- ============================================================
			     RESPONSIVE LIVE PREVIEW MODAL (Hidden by default)
			     ============================================================ -->
			<div class="shrikant-ae-preview-modal" id="sae_preview_modal_overlay" style="display:none;">
				<div class="shrikant-ae-modal-backdrop" id="sae_preview_modal_backdrop"></div>
				<div class="shrikant-ae-modal-container">
					<div class="shrikant-ae-modal-header">
						<div class="shrikant-ae-modal-title">
							<span class="dashicons dashicons-visibility"></span>
							<strong><?php esc_html_e( 'Article Engagement — Live Simulation', 'shrikant-article-engagement' ); ?></strong>
						</div>
						<div class="shrikant-ae-modal-device-switcher">
							<button type="button" class="shrikant-ae-device-btn active" data-device="desktop" title="Desktop Browser View">
								<span class="dashicons dashicons-desktop"></span> <span>Desktop</span>
							</button>
							<button type="button" class="shrikant-ae-device-btn" data-device="tablet" title="iPad / Tablet View">
								<span class="dashicons dashicons-tablet"></span> <span>iPad</span>
							</button>
							<button type="button" class="shrikant-ae-device-btn" data-device="mobile" title="iPhone Mobile View">
								<span class="dashicons dashicons-smartphone"></span> <span>Mobile</span>
							</button>
						</div>
						<button type="button" class="shrikant-ae-modal-close" id="sae_close_preview_modal" aria-label="Close Preview">&times;</button>
					</div>
					<div class="shrikant-ae-modal-body" id="sae_modal_device_body">
						<div class="shrikant-ae-device-wrapper device-desktop" id="sae_modal_device_frame">

							<!-- Browser Topbar for Desktop View -->
							<div class="shrikant-ae-browser-topbar">
								<div class="shrikant-ae-browser-dots">
									<span></span><span></span><span></span>
								</div>
								<div class="shrikant-ae-browser-address">https://yourwebsite.com/article-engagement-demo</div>
							</div>

							<!-- Phone Notch for Mobile View -->
							<div class="shrikant-ae-phone-notch"></div>

							<!-- Screen Scroll Area -->
							<div class="shrikant-ae-phone-screen">
								<div class="shrikant-ae-simulated-article">
									<div class="shrikant-ae-sim-meta">
										<span class="shrikant-ae-sim-category"><?php esc_html_e( 'DEMO NEWS / TECHNOLOGY', 'shrikant-article-engagement' ); ?></span>
										<h2 class="shrikant-ae-sim-title"><?php esc_html_e( 'How Modern Engagement Controls Boost Reader Interaction on Digital Articles', 'shrikant-article-engagement' ); ?></h2>
										<div class="shrikant-ae-sim-author-bar">
											<div class="shrikant-ae-sim-avatar">DP</div>
											<div class="shrikant-ae-sim-author-info">
												<strong><?php esc_html_e( 'Demo Publisher', 'shrikant-article-engagement' ); ?></strong>
												<span>11 Aug 2026 &bull; 3 min read</span>
											</div>
										</div>
									</div>

									<div id="shrikant-ae-slot-before-content" class="shrikant-ae-slot"></div>

									<div class="shrikant-ae-sim-body">
										<p><?php esc_html_e( 'Discover how modern engagement controls, email-optional guest commenting, article likes, and 1-click sharing transform reader interaction on digital publications.', 'shrikant-article-engagement' ); ?></p>
										<p><?php esc_html_e( 'Lightweight and performant controls ensure readers stay engaged without slowing down page load speeds.', 'shrikant-article-engagement' ); ?></p>
									</div>

									<div id="shrikant-ae-slot-after-content" class="shrikant-ae-slot">
										<div class="shrikant-article-engagement shrikant-ae-style-<?php echo esc_attr( $options['engagement_style'] ); ?>" id="shrikant-ae-live-preview">
											<div class="shrikant-ae-bar-inner">
												<button type="button" class="shrikant-ae-btn shrikant-ae-btn--like" id="shrikant-ae-preview-like-btn" style="<?php echo ! $options['enable_likes'] ? 'display:none;' : ''; ?>">
													<span class="shrikant-ae-icon">👍</span>
													<span class="shrikant-ae-btn-label">
														<span class="shrikant-ae-like-text" id="shrikant-ae-preview-like-text"><?php echo esc_html( $options['like_text'] ); ?></span>
														<span class="shrikant-ae-count shrikant-ae-like-count" id="shrikant-ae-preview-like-count" style="<?php echo ! $options['show_like_count'] ? 'display:none;' : ''; ?>">126</span>
													</span>
												</button>

												<a href="#sim-comments" class="shrikant-ae-btn shrikant-ae-btn--comment" id="shrikant-ae-preview-comment-btn">
													<span class="shrikant-ae-icon">💬</span>
													<span class="shrikant-ae-btn-label">
														<span class="shrikant-ae-count shrikant-ae-comment-count" id="shrikant-ae-preview-comment-count" style="<?php echo ! $options['show_comment_count'] ? 'display:none;' : ''; ?>">18</span>
														<span id="shrikant-ae-preview-comment-label"><?php esc_html_e( 'Comments', 'shrikant-article-engagement' ); ?></span>
													</span>
												</a>

												<button type="button" class="shrikant-ae-btn shrikant-ae-btn--share" id="shrikant-ae-preview-share-btn" style="<?php echo ! $options['enable_sharing'] ? 'display:none;' : ''; ?>">
													<span class="shrikant-ae-icon">↗</span>
													<span class="shrikant-ae-btn-label">
														<span class="shrikant-ae-share-label"><?php esc_html_e( 'Share', 'shrikant-article-engagement' ); ?></span>
													</span>
												</button>
											</div>
										</div>
									</div>

									<div id="shrikant-ae-disabled-overlay" style="<?php echo ! $options['show_engagement_section'] ? 'display:flex;' : 'display:none;'; ?>" class="shrikant-ae-overlay-msg">
										<span><?php esc_html_e( 'Engagement Section Disabled', 'shrikant-article-engagement' ); ?></span>
									</div>

									<div class="shrikant-ae-sim-comments-area" id="sim-comments">
										<h3 class="shrikant-ae-sim-comments-heading" id="shrikant-ae-preview-heading-text"><?php echo esc_html( $options['comment_heading'] ); ?></h3>
										<div class="shrikant-ae-sim-form">
											<p class="shrikant-ae-sim-cta"><?php echo esc_html( $options['comment_cta'] ); ?></p>
											<div class="shrikant-ae-sim-fields">
												<div class="shrikant-ae-sim-field-group">
													<label><?php esc_html_e( 'Your Name', 'shrikant-article-engagement' ); ?> *</label>
													<input type="text" class="shrikant-ae-input" disabled value="Guest Reader" />
												</div>
												<div class="shrikant-ae-sim-field-group" id="shrikant-ae-preview-email-group" style="<?php echo 'disabled' === $options['email_requirement'] ? 'display:none;' : ''; ?>">
													<label id="shrikant-ae-preview-email-label">
														<?php echo 'required' === $options['email_requirement'] ? esc_html__( 'Email *', 'shrikant-article-engagement' ) : esc_html__( 'Email (optional)', 'shrikant-article-engagement' ); ?>
													</label>
													<input type="email" class="shrikant-ae-input" disabled value="reader@example.com" />
												</div>
												<div class="shrikant-ae-sim-field-group">
													<label><?php esc_html_e( 'Your Comment', 'shrikant-article-engagement' ); ?> *</label>
													<textarea class="shrikant-ae-textarea" rows="3" disabled>Great article! Really enjoyed the clear insights.</textarea>
												</div>
												<button type="button" class="shrikant-ae-button--primary" style="margin-top:8px;" disabled>
													<span><?php esc_html_e( 'Submit Comment', 'shrikant-article-engagement' ); ?></span>
												</button>
											</div>
										</div>
									</div>

									<div class="shrikant-ae-floating-btn" id="shrikant-ae-preview-floating" style="<?php echo ! $options['floating_comment_button'] ? 'display:none;' : ''; ?>">
										<span class="shrikant-ae-floating-icon">💬</span>
										<span class="shrikant-ae-floating-count">18</span>
									</div>

									<div class="shrikant-ae-sticky-bar shrikant-ae-sticky-style-<?php echo esc_attr( $options['mobile_sticky_style'] ?? 'floating_pill' ); ?>" id="shrikant-ae-preview-sticky" style="<?php echo ! $options['mobile_sticky_bar'] ? 'display:none;' : 'display:block;'; ?>">
										<div class="shrikant-ae-sticky-inner">
											<button type="button" class="shrikant-ae-sticky-btn shrikant-ae-btn--like" id="sae_preview_sticky_like" style="<?php echo ! $options['enable_likes'] ? 'display:none;' : ''; ?>">
												<span class="shrikant-ae-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M1 21h4V9H1v12zm22-11c0-1.1-.9-2-2-2h-6.31l.95-4.57.03-.32c0-.41-.17-.79-.44-1.06L14.17 1 7.58 7.59C7.22 7.95 7 8.45 7 9v10c0 1.1.9 2 2 2h9c.83 0 1.54-.5 1.84-1.22l3.02-7.05c.09-.23.14-.47.14-.73v-2z"/></svg></span>
												<span class="shrikant-ae-sticky-count shrikant-ae-like-count">126</span>
											</button>
											<a href="#sim-comments" class="shrikant-ae-sticky-btn shrikant-ae-btn--comment">
												<span class="shrikant-ae-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 9h12v2H6V9zm8 5H6v-2h8v2zm4-6H6V6h12v2z"/></svg></span>
												<span class="shrikant-ae-sticky-count shrikant-ae-comment-count">18</span>
											</a>
											<button type="button" class="shrikant-ae-sticky-btn shrikant-ae-btn--share" id="sae_preview_sticky_share" style="<?php echo ! $options['enable_sharing'] ? 'display:none;' : ''; ?>">
												<span class="shrikant-ae-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92s2.92-1.31 2.92-2.92c0-1.61-1.31-2.92-2.92-2.92z"/></svg></span>
												<span class="shrikant-ae-sticky-label"><?php esc_html_e( 'Share', 'shrikant-article-engagement' ); ?></span>
											</button>
										</div>
									</div>

								</div>
							</div>
						</div>
					</div>
				</div>
			</div><!-- /preview-modal -->

		</div><!-- /wrap -->
		<?php
	}
}
