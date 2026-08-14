/**
 * Admin JavaScript for Shrikant Article Engagement
 * 100% Reactive Sticky Real-Time Live Preview Engine
 */

jQuery(document).ready(function ($) {
	'use strict';

	// ==========================================================================
	// 1. Sidebar Tab Switching Handler
	// ==========================================================================

	$('.shrikant-ae-tab-pill, .shrikant-ae-tab-link').on('click', function (e) {
		e.preventDefault();
		var tabId = $(this).attr('data-tab');

		$('.shrikant-ae-tab-pill, .shrikant-ae-tab-link').removeClass('active').attr('aria-selected', 'false');
		$('.shrikant-ae-tab-pill[data-tab="' + tabId + '"], .shrikant-ae-tab-link[data-tab="' + tabId + '"]').addClass('active').attr('aria-selected', 'true');

		$('.shrikant-ae-tab-pane').removeClass('active');
		$('#tab-' + tabId).addClass('active');

		$('#sae_active_tab').val(tabId);
		try { localStorage.setItem('sae_active_tab', tabId); } catch(err){}

		if (history.replaceState) {
			history.replaceState(null, null, '#tab-' + tabId);
		} else {
			window.location.hash = 'tab-' + tabId;
		}
	});

	// Quick Action / Overview tab navigation buttons
	$(document).on('click', '.shrikant-ae-tab-nav-btn', function (e) {
		e.preventDefault();
		var tabId = $(this).attr('data-tab');
		if (tabId) {
			$('.shrikant-ae-tab-pill[data-tab="' + tabId + '"], .shrikant-ae-tab-link[data-tab="' + tabId + '"]').trigger('click');
		}
	});

	// Restore active tab from hash or localStorage after save
	var savedTab = window.location.hash ? window.location.hash.replace('#tab-', '') : null;
	if (!savedTab) {
		try { savedTab = localStorage.getItem('sae_active_tab'); } catch(err){}
	}

	if (savedTab) {
		var $targetTab = $('.shrikant-ae-tab-pill[data-tab="' + savedTab + '"]');
		if ($targetTab.length) {
			$targetTab.trigger('click');
		} else {
			$('.shrikant-ae-tab-pill[data-tab="general"]').trigger('click');
		}
	} else {
		$('.shrikant-ae-tab-pill[data-tab="general"]').trigger('click');
	}

	// ==========================================================================
	// 2. Modal Live Preview & Device Switcher (Desktop, iPad, Mobile)
	// ==========================================================================

	function saeOpenPreviewModal() {
		updateLivePreview();
		$('#sae_preview_modal_overlay').addClass('is-open').fadeIn(180);
		$('body').css('overflow', 'hidden');
	}

	function saeClosePreviewModal() {
		$('#sae_preview_modal_overlay').fadeOut(150, function () {
			$(this).removeClass('is-open');
		});
		$('body').css('overflow', '');
	}

	$('#sae_open_preview_modal').on('click', saeOpenPreviewModal);
	$('#sae_close_preview_modal, #sae_preview_modal_backdrop').on('click', saeClosePreviewModal);

	$(document).on('keydown', function (e) {
		if (e.key === 'Escape' && !$('#sae_preview_modal_overlay').is('[hidden]')) {
			saeClosePreviewModal();
		}
	});

	$('.shrikant-ae-device-btn').on('click', function () {
		var device = $(this).attr('data-device');
		$('.shrikant-ae-device-btn').removeClass('active');
		$(this).addClass('active');

		var $frame = $('#sae_modal_device_frame');
		$frame.removeClass('device-desktop device-tablet device-mobile');
		$frame.addClass('device-' + device);
	});

	// ==========================================================================
	// 3. Custom Multi-Select Dropdown for Target Post Types
	// ==========================================================================

	function updatePostTypesSummary() {
		var $summary = $('#sae_post_types_summary');
		$summary.empty();

		var count = 0;
		$('#sae_post_types_menu input[type="checkbox"]:checked').each(function () {
			count++;
			var ptName = $(this).closest('.shrikant-ae-dropdown-item').find('.shrikant-ae-pt-name').text().trim();
			var $chip = $('<span class="sae-dropdown-chip"><span class="dashicons dashicons-admin-post"></span>' + ptName + '</span>');
			$summary.append($chip);
		});

		if (count === 0) {
			$summary.html('<span class="sae-dropdown-placeholder">Select target post types...</span>');
		}
	}

	$('#sae_post_types_toggle').on('click', function (e) {
		e.preventDefault();
		e.stopPropagation();
		$('#sae_post_types_dropdown').toggleClass('is-open');
	});

	$(document).on('click', function (e) {
		if (!$(e.target).closest('#sae_post_types_dropdown').length) {
			$('#sae_post_types_dropdown').removeClass('is-open');
		}
	});

	$('#sae_post_types_menu input[type="checkbox"]').on('change', function () {
		$(this).closest('.shrikant-ae-dropdown-item').toggleClass('is-selected', this.checked);
		updatePostTypesSummary();
		updateLivePreview();
	});

	updatePostTypesSummary();

	// ==========================================================================
	// 4. Radio Cards & Checkbox Chips Selection Styling
	// ==========================================================================

	$(document).on('change', '.shrikant-ae-checkbox-chip input', function () {
		$(this).closest('.shrikant-ae-checkbox-chip').toggleClass('is-selected', this.checked);
		updateLivePreview();
	});

	$(document).on('change', '.shrikant-ae-radio-card input', function () {
		var groupName = $(this).attr('name');
		$('input[name="' + groupName + '"]').closest('.shrikant-ae-radio-card').removeClass('is-selected');
		$(this).closest('.shrikant-ae-radio-card').addClass('is-selected');
		updateLivePreview();
	});

	// ==========================================================================
	// 4. Color Picker Synchronization
	// ==========================================================================

	function applyPrimaryColor(color) {
		if (!color) color = '#5850ec';
		document.documentElement.style.setProperty('--shrikant-ae-primary', color);
		var $wrap = $('.shrikant-ae-admin-wrap');
		if ($wrap.length) {
			$wrap.get(0).style.setProperty('--shrikant-ae-primary', color);
		}
	}

	if ($.fn.wpColorPicker) {
		$('.shrikant-ae-color-picker').wpColorPicker({
			change: function (event, ui) {
				var colorVal = ui.color.toString();
				applyPrimaryColor(colorVal);
			},
			clear: function () {
				applyPrimaryColor('#5850ec');
			}
		});
	}

	$('#sae_primary_color').on('input change keyup', function () {
		applyPrimaryColor($(this).val());
	});

	// ==========================================================================
	// 5. Interactive Click Handler inside Live Preview Frame
	// ==========================================================================

	$(document).on('click', '#shrikant-ae-preview-like-btn', function () {
		var $btn = $(this);
		var $count = $('#shrikant-ae-preview-like-count');
		var $text = $('#shrikant-ae-preview-like-text');

		var likeText = $('#sae_like_text').val() || 'Like';
		var likedText = $('#sae_liked_text').val() || 'Liked';

		if ($btn.hasClass('is-liked')) {
			$btn.removeClass('is-liked');
			$text.text(likeText);
			$count.text('126');
		} else {
			$btn.addClass('is-liked');
			$text.text(likedText);
			$count.text('127');
		}
	});

	// ==========================================================================
	// 6. Master Reactive Real-Time Live Preview Engine
	// ==========================================================================

	function updateLivePreview() {
		// 1. Engagement Section Overlay
		var isShowSection = $('#sae_opt_show_section').is(':checked');
		var $overlay = $('#shrikant-ae-disabled-overlay');

		if (!isShowSection) {
			$overlay.css('display', 'flex');
		} else {
			$overlay.css('display', 'none');
		}

		// 2. Position Slot (Before Content vs After Content)
		var position = $('#sae_position').val() || 'after_content';
		var $previewBar = $('#shrikant-ae-live-preview');
		if ('before_content' === position) {
			$('#shrikant-ae-slot-before-content').append($previewBar);
		} else {
			$('#shrikant-ae-slot-after-content').append($previewBar);
		}

		// 3. Likes Settings
		var enableLikes = $('#sae_opt_enable_likes').is(':checked');
		var showLikeCount = $('#sae_opt_show_like_count').is(':checked');
		var likeText = $('#sae_like_text').val() || 'Like';
		var likedText = $('#sae_liked_text').val() || 'Liked';

		if (enableLikes) {
			$('#shrikant-ae-preview-like-btn').show();
			$('#sae_preview_sticky_like').show();
			var isLiked = $('#shrikant-ae-preview-like-btn').hasClass('is-liked');
			$('#shrikant-ae-preview-like-text').text(isLiked ? likedText : likeText);

			if (showLikeCount) {
				$('#shrikant-ae-preview-like-count').show();
			} else {
				$('#shrikant-ae-preview-like-count').hide();
			}
		} else {
			$('#shrikant-ae-preview-like-btn').hide();
			$('#sae_preview_sticky_like').hide();
		}

		// 4. Sharing Settings
		var enableSharing = $('#sae_opt_enable_sharing').is(':checked');
		if (enableSharing) {
			$('#shrikant-ae-preview-share-btn').show();
			$('#sae_preview_sticky_share').show();
		} else {
			$('#shrikant-ae-preview-share-btn').hide();
			$('#sae_preview_sticky_share').hide();
		}

		// 5. Engagement Bar Container Style
		var style = $('input[name*="[engagement_style]"]:checked').val() || 'outlined';
		$previewBar.removeClass('shrikant-ae-style-outlined shrikant-ae-style-rounded shrikant-ae-style-minimal');
		$previewBar.addClass('shrikant-ae-style-' + style);

		// 6. Comment Settings & Auto Approve Badge
		var autoApprove = $('#sae_opt_auto_approve').is(':checked');
		if (autoApprove) {
			$('#shrikant-ae-preview-auto-badge').show();
		} else {
			$('#shrikant-ae-preview-auto-badge').hide();
		}

		var emailMode = $('input[name*="[email_requirement]"]:checked').val() || 'optional';
		var $emailGroup = $('#shrikant-ae-preview-email-group');
		var $emailLabel = $('#shrikant-ae-preview-email-label');

		if ('disabled' === emailMode) {
			$emailGroup.hide();
		} else {
			$emailGroup.show();
			if ('required' === emailMode) {
				$emailLabel.html('Email <span style="color:red;">*</span>');
			} else {
				$emailLabel.text('Email (optional)');
			}
		}

		var commentHeading = $('#sae_comment_heading').val() || 'Comments';
		var namePlaceholder = $('#sae_name_placeholder').val() || 'Your Name';
		var emailPlaceholder = $('#sae_email_placeholder').val() || 'Email (optional)';
		var commentPlaceholder = $('#sae_comment_placeholder').val() || 'Write your comment...';

		$('#shrikant-ae-preview-heading-text').text(commentHeading);
		$('#shrikant-ae-preview-name-input').attr('placeholder', namePlaceholder);
		$('#shrikant-ae-preview-email-input').attr('placeholder', emailPlaceholder);
		$('#shrikant-ae-preview-comment-input').attr('placeholder', commentPlaceholder);

		// 7. Mobile Features
		var showFloating = $('#sae_opt_floating').is(':checked');
		var showSticky = $('#sae_opt_sticky').is(':checked');

		if (showFloating) {
			$('#shrikant-ae-preview-floating').css('display', 'inline-flex');
		} else {
			$('#shrikant-ae-preview-floating').css('display', 'none');
		}

		if (showSticky) {
			var stickyStyle = $('input[name*="[mobile_sticky_style]"]:checked').val() || 'floating_pill';
			var $previewSticky = $('#shrikant-ae-preview-sticky');
			$previewSticky.removeClass('shrikant-ae-sticky-style-floating_pill shrikant-ae-sticky-style-full_width shrikant-ae-sticky-style-minimal_icons');
			$previewSticky.addClass('shrikant-ae-sticky-style-' + stickyStyle);
			$previewSticky.css('display', 'block');
		} else {
			$('#shrikant-ae-preview-sticky').css('display', 'none');
		}

		// Apply Color
		applyPrimaryColor($('#sae_primary_color').val());
	}

	// 7. Bind All Inputs across the form to update live preview instantly
	$(document).on('change input keyup click', '#shrikant-ae-admin-form input, #shrikant-ae-admin-form select', function () {
		updateLivePreview();
	});

	// Initial Sync on load
	updateLivePreview();

	// ==========================================================================
	// 1-Click Color Preset Chips
	// ==========================================================================

	$('.shrikant-ae-preset-chip').on('click', function (e) {
		e.preventDefault();
		var hexColor = $(this).attr('data-color');
		if (hexColor) {
			$('#sae_primary_color').val(hexColor).trigger('change');
			if (typeof $.fn.wpColorPicker !== 'undefined' && $('#sae_primary_color').hasClass('wp-color-picker')) {
				$('#sae_primary_color').wpColorPicker('color', hexColor);
			}
			updateLivePreview();
		}
	});

	// ==========================================================================
	// Copy Shortcode & Code Snippet Buttons
	// ==========================================================================

	$('.shrikant-ae-copy-btn').on('click', function (e) {
		e.preventDefault();
		var textToCopy = $(this).attr('data-copy');
		var $btn = $(this);
		var originalText = $btn.html();

		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(textToCopy).then(function () {
				$btn.html('<span class="dashicons dashicons-yes"></span> Copied!');
				setTimeout(function () {
					$btn.html(originalText);
				}, 2000);
			});
		} else {
			var $tempInput = $('<input>');
			$('body').append($tempInput);
			$tempInput.val(textToCopy).select();
			document.execCommand('copy');
			$tempInput.remove();
			$btn.html('<span class="dashicons dashicons-yes"></span> Copied!');
			setTimeout(function () {
				$btn.html(originalText);
			}, 2000);
		}
	});

	// ==========================================================================
	// Onboarding Setup Banner Dismiss
	// ==========================================================================

	$('#sae_dismiss_guide').on('click', function (e) {
		e.preventDefault();
		$('#shrikant-ae-onboarding').slideUp(250);
	});

	// Auto-dismiss Toast Success Notice
	if ($('#sae_toast_notice').length) {
		var toastTimer = setTimeout(function () {
			$('#sae_toast_notice').fadeOut(400, function () {
				$(this).remove();
			});
		}, 3500);

		$('#sae_toast_close').on('click', function () {
			clearTimeout(toastTimer);
			$('#sae_toast_notice').fadeOut(200, function () {
				$(this).remove();
			});
		});
	}

	// Interactive Form Submit State (Spinning loader & Saving Settings...)
	$('#shrikant-ae-admin-form').on('submit', function () {
		var $btn = $(this).find('.shrikant-ae-save-btn');
		$btn.addClass('is-saving');
		$btn.find('.dashicons').removeClass('dashicons-saved').addClass('dashicons-update sae-spin');
		$btn.find('.sae-btn-text').text('Saving Settings...');
	});

	// Reset "Settings Saved!" button state after 2 seconds
	var $savedBtn = $('.shrikant-ae-save-btn.just-saved');
	if ($savedBtn.length) {
		setTimeout(function () {
			$savedBtn.removeClass('just-saved');
			$savedBtn.find('.sae-btn-text').text('Save Settings');
		}, 2200);
	}
});
