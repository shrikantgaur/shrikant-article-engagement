/**
 * Public JavaScript for Shrikant Article Engagement
 * Pure Vanilla JS
 */

document.addEventListener('DOMContentLoaded', function () {
	'use strict';

	var config = window.ShrikantArticleEngagementData || {};

	// ==========================================================================
	// 1. Scroll to Comments (Bulletproof Block Theme & Sticky Header Safe)
	// ==========================================================================

	function scrollToComments(e) {
		var href = this.getAttribute('href') || '';
		var targetId = href.indexOf('#') !== -1 ? href.substring(href.indexOf('#') + 1) : '';

		var targetEl = (targetId ? document.getElementById(targetId) : null) || 
					   document.getElementById('comments') || 
					   document.getElementById('respond') || 
					   document.querySelector('.wp-block-comments') ||
					   document.querySelector('.comments-area') || 
					   document.querySelector('.comment-respond') ||
					   document.getElementById('commentform');

		if (targetEl) {
			e.preventDefault();

			// Calculate offset including WP Admin Bar & sticky margins
			var adminBar = document.getElementById('wpadminbar');
			var offset = (adminBar ? adminBar.offsetHeight : 0) + 20;

			var elementPosition = targetEl.getBoundingClientRect().top + window.pageYOffset;
			var offsetPosition = Math.max(0, elementPosition - offset);

			var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

			window.scrollTo({
				top: offsetPosition,
				behavior: prefersReducedMotion ? 'auto' : 'smooth'
			});

			// Focus input safely after smooth scroll without breaking scroll trajectory
			var firstInput = targetEl.querySelector('textarea, input:not([type="hidden"])');
			if (firstInput) {
				setTimeout(function () {
					try {
						firstInput.focus({ preventScroll: true });
					} catch (err) {
						firstInput.focus();
					}
				}, prefersReducedMotion ? 50 : 600);
			}
		}
	}

	// Event Delegation for Comment Buttons
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.shrikant-ae-btn--comment, .shrikant-ae-floating-btn, .shrikant-ae-sticky-btn.shrikant-ae-btn--comment');
		if (btn) {
			scrollToComments.call(btn, e);
		}
	});

	// ==========================================================================
	// 2. Like / Unlike AJAX Handling
	// ==========================================================================

	function handleLikeToggle(e) {
		e.preventDefault();
		var btn = this;

		if (btn.classList.contains('is-busy')) {
			return;
		}

		var postId = btn.getAttribute('data-post-id') || config.post_id;
		if (!postId || !config.ajax_url) {
			return;
		}

		btn.classList.add('is-busy');

		var formData = new FormData();
		formData.append('action', 'shrikant_ae_toggle_like');
		formData.append('nonce', config.nonce);
		formData.append('post_id', postId);

		fetch(config.ajax_url, {
			method: 'POST',
			body: formData,
			credentials: 'same-origin'
		})
		.then(function (response) {
			return response.json();
		})
		.then(function (res) {
			btn.classList.remove('is-busy');

			if (res.success && res.data) {
				var allLikeBtns = document.querySelectorAll('.shrikant-ae-btn--like[data-post-id="' + postId + '"]');
				allLikeBtns.forEach(function (lBtn) {
					var countEl = lBtn.querySelector('.shrikant-ae-like-count, .shrikant-ae-sticky-count');
					var textEl = lBtn.querySelector('.shrikant-ae-like-text');

					if (res.data.liked) {
						lBtn.classList.add('is-liked');
						lBtn.setAttribute('aria-pressed', 'true');
						lBtn.setAttribute('aria-label', config.liked_aria || 'Unlike this article');
						if (textEl) { textEl.textContent = config.liked_text || 'Liked'; }
					} else {
						lBtn.classList.remove('is-liked');
						lBtn.setAttribute('aria-pressed', 'false');
						lBtn.setAttribute('aria-label', config.like_aria || 'Like this article');
						if (textEl) { textEl.textContent = config.like_text || 'Like'; }
					}

					if (countEl) {
						countEl.textContent = res.data.count_formatted;
					}
				});
			} else {
				alert(res.data && res.data.message ? res.data.message : (config.error_msg || 'Unable to update like.'));
			}
		})
		.catch(function () {
			btn.classList.remove('is-busy');
			alert(config.error_msg || 'Unable to update like.');
		});
	}

	var likeBtns = document.querySelectorAll('.shrikant-ae-btn--like');
	likeBtns.forEach(function (btn) {
		btn.addEventListener('click', handleLikeToggle);
	});

	// ==========================================================================
	// 3. Share Action & Modal Dialog
	// ==========================================================================

	// Helper to get clean share URL without hash fragments (#comment-12, #respond)
	function getCleanShareUrl(customUrl) {
		var rawUrl = customUrl || config.canonical_url || (window.location.origin + window.location.pathname);
		if (rawUrl && rawUrl.indexOf('#') !== -1) {
			rawUrl = rawUrl.substring(0, rawUrl.indexOf('#'));
		}
		return rawUrl;
	}

	function handleShareClick(e) {
		e.preventDefault();
		var btn = this;
		var postId = btn.getAttribute('data-post-id') || config.post_id;
		var shareUrl = getCleanShareUrl(btn.getAttribute('data-share-url'));
		var shareTitle = btn.getAttribute('data-share-title') || document.title;

		// Check Web Share API
		if (config.use_native_share && navigator.share) {
			navigator.share({
				title: shareTitle,
				url: shareUrl
			}).catch(function (err) {
				if (err.name !== 'AbortError') {
					openShareModal(postId);
				}
			});
			return;
		}

		openShareModal(postId);
	}

	function openShareModal(postId) {
		var modal = document.getElementById('shrikant-ae-share-modal-' + postId) || document.querySelector('.shrikant-ae-share-modal');
		if (!modal) {
			return;
		}

		modal.removeAttribute('hidden');
		document.body.style.overflow = 'hidden';

		var closeBtn = modal.querySelector('.shrikant-ae-share-modal-close');
		if (closeBtn) {
			closeBtn.focus();
		}

		// Escape key handler
		function onKeyDown(e) {
			if (e.key === 'Escape' || e.keyCode === 27) {
				closeShareModal(modal, onKeyDown);
			}
		}
		document.addEventListener('keydown', onKeyDown);

		// Backdrop click handler
		var backdrop = modal.querySelector('.shrikant-ae-share-modal-backdrop');
		if (backdrop) {
			backdrop.onclick = function () {
				closeShareModal(modal, onKeyDown);
			};
		}

		if (closeBtn) {
			closeBtn.onclick = function () {
				closeShareModal(modal, onKeyDown);
			};
		}
	}

	function closeShareModal(modal, keyListener) {
		if (!modal) return;
		modal.setAttribute('hidden', 'true');
		document.body.style.overflow = '';
		if (keyListener) {
			document.removeEventListener('keydown', keyListener);
		}
	}

	var shareBtns = document.querySelectorAll('.shrikant-ae-btn--share');
	shareBtns.forEach(function (btn) {
		btn.addEventListener('click', handleShareClick);
	});

	// ==========================================================================
	// 4. Copy Link Action
	// ==========================================================================

	function handleCopyLink(e) {
		e.preventDefault();
		var link = this;
		var modal = link.closest('.shrikant-ae-share-modal');
		var shareUrl = getCleanShareUrl();

		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(shareUrl).then(function () {
				showToast(modal, config.copied_msg || 'Link copied!');
			}).catch(function () {
				fallbackCopyText(shareUrl, modal);
			});
		} else {
			fallbackCopyText(shareUrl, modal);
		}
	}

	function fallbackCopyText(text, modal) {
		var input = document.createElement('input');
		input.value = text;
		document.body.appendChild(input);
		input.select();
		try {
			document.execCommand('copy');
			showToast(modal, config.copied_msg || 'Link copied!');
		} catch (err) {
			alert('Please copy this link: ' + text);
		}
		document.body.removeChild(input);
	}

	function showToast(modal, message) {
		if (!modal) return;
		var toast = modal.querySelector('.shrikant-ae-share-toast');
		if (toast) {
			toast.textContent = message;
			toast.classList.add('is-visible');
			setTimeout(function () {
				toast.classList.remove('is-visible');
			}, 2500);
		}
	}

	var copyLinks = document.querySelectorAll('.shrikant-ae-share-link--copy_link');
	copyLinks.forEach(function (link) {
		link.addEventListener('click', handleCopyLink);
	});
});
