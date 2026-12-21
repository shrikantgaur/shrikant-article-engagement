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
	// 2. Likes and "was this helpful?" votes (1.1: REST, works behind page caches)
	// ==========================================================================
	// The page can be served from a cache for everyone, so it is rendered neutral and
	// this fills in the counts and the visitor's own vote after load. The visitor is
	// an anonymous random id kept in this browser (localStorage, with a cookie copy).

	var VID_KEY = 'shrikant_ae_vid';

	function readCookie(name) {
		var m = document.cookie.match('(?:^|; )' + name + '=([^;]*)');
		return m ? decodeURIComponent(m[1]) : '';
	}

	function voterId() {
		var id = '';
		try { id = localStorage.getItem(VID_KEY) || ''; } catch (e) {}
		if (!/^[a-f0-9-]{16,64}$/.test(id)) { id = readCookie(VID_KEY); }
		if (!/^[a-f0-9-]{16,64}$/.test(id)) {
			var bytes = new Uint8Array(16);
			(window.crypto || window.msCrypto).getRandomValues(bytes);
			id = Array.prototype.map.call(bytes, function (b) { return ('0' + b.toString(16)).slice(-2); }).join('');
		}
		try { localStorage.setItem(VID_KEY, id); } catch (e) {}
		document.cookie = VID_KEY + '=' + id + '; path=/; max-age=' + (2 * 365 * 24 * 3600) + '; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
		return id;
	}

	function api(path, opts) {
		opts = opts || {};
		opts.headers = Object.assign({ 'X-SAE-Voter': voterId() }, opts.headers || {});
		opts.credentials = 'omit';
		return fetch(config.rest_url.replace(/\/$/, '') + path, opts).then(function (r) {
			return r.json().then(function (j) { if (!r.ok) { throw j; } return j; });
		});
	}

	function say(postId, text) {
		var bar = document.getElementById('shrikant-ae-bar-' + postId);
		var el = bar && bar.querySelector('.shrikant-ae-status');
		if (!el) { return; }
		el.textContent = '';
		setTimeout(function () { el.textContent = text; }, 30);
	}

	function paint(state) {
		var id = state.post_id;
		document.querySelectorAll('.shrikant-ae-btn--like[data-post-id="' + id + '"]').forEach(function (b) {
			var on = state.my === 1;
			b.classList.toggle('is-liked', on);
			b.setAttribute('aria-pressed', on ? 'true' : 'false');
			var label = on ? (config.liked_text || 'Liked') : (config.like_text || 'Like');
			if (config.vote_style !== 'helpful') {
				var t = b.querySelector('.shrikant-ae-like-text');
				if (t) { t.textContent = label; }
			}
			var c = b.querySelector('.shrikant-ae-like-count, .shrikant-ae-sticky-count');
			if (c) { c.textContent = state.up_label; c.hidden = !state.show_count; }
			// The sticky button shows only an icon and a number: its name must include
			// that number (WCAG 2.5.3). The main button is named by its visible text.
			if (b.classList.contains('shrikant-ae-sticky-btn')) {
				b.setAttribute('aria-label', label + (state.show_count ? ' ' + state.up_label : ''));
			}
		});
		document.querySelectorAll('.shrikant-ae-btn--down[data-post-id="' + id + '"]').forEach(function (b) {
			var on = state.my === -1;
			b.classList.toggle('is-down', on);
			b.setAttribute('aria-pressed', on ? 'true' : 'false');
		});
	}

	function vote(postId, value, extra) {
		var body = Object.assign({ post_id: +postId, vote: value }, extra || {});
		return api('/vote', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) })
			.then(function (state) { paint(state); return state; });
	}

	function currentVote(postId) {
		var b = document.querySelector('.shrikant-ae-btn--like[data-post-id="' + postId + '"]');
		var d = document.querySelector('.shrikant-ae-btn--down[data-post-id="' + postId + '"]');
		return b && b.classList.contains('is-liked') ? 1 : (d && d.classList.contains('is-down') ? -1 : 0);
	}

	function busy(btn, on) { btn.classList.toggle('is-busy', on); btn.disabled = on; }

	function onLike(e) {
		e.preventDefault();
		var btn = this, postId = btn.getAttribute('data-post-id') || config.post_id;
		if (!postId || !config.rest_url || btn.classList.contains('is-busy')) { return; }
		var before = currentVote(postId), next = before === 1 ? 0 : 1;
		hideWhy(postId);
		busy(btn, true);
		vote(postId, next).then(function () {
			busy(btn, false);
			say(postId, next === 1 ? (config.thanks_text || 'Thanks!') : (config.removed_text || 'Your vote was removed.'));
		}).catch(function (err) {
			busy(btn, false);
			say(postId, (err && err.message) || config.error_msg || 'Unable to update. Please try again.');
		});
	}

	function hideWhy(postId) {
		var f = document.getElementById('shrikant-ae-why-' + postId);
		if (f) { f.hidden = true; }
		document.querySelectorAll('.shrikant-ae-btn--down[data-post-id="' + postId + '"]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
	}

	function onDown(e) {
		e.preventDefault();
		var btn = this, postId = btn.getAttribute('data-post-id') || config.post_id;
		if (!postId || btn.classList.contains('is-busy')) { return; }
		if (currentVote(postId) === -1) {
			busy(btn, true);
			vote(postId, 0).then(function () { busy(btn, false); hideWhy(postId); say(postId, config.removed_text || 'Your vote was removed.'); })
				.catch(function (err) { busy(btn, false); say(postId, (err && err.message) || config.error_msg); });
			return;
		}
		busy(btn, true);
		vote(postId, -1).then(function () {
			busy(btn, false);
			var f = document.getElementById('shrikant-ae-why-' + postId);
			if (f) {
				f.hidden = false;
				btn.setAttribute('aria-expanded', 'true');
				var first = f.querySelector('input, textarea');
				if (first) { first.focus(); }
			} else {
				say(postId, config.thanks_text || 'Thanks!');
			}
		}).catch(function (err) { busy(btn, false); say(postId, (err && err.message) || config.error_msg); });
	}

	function onWhy(e) {
		e.preventDefault();
		var f = this, postId = f.getAttribute('data-post-id');
		var r = f.querySelector('input[name="reason"]:checked');
		var send = f.querySelector('.shrikant-ae-why-send');
		busy(send, true);
		vote(postId, -1, { reason: r ? r.value : '', note: (f.querySelector('textarea') || {}).value || '' }).then(function () {
			busy(send, false);
			hideWhy(postId);
			say(postId, config.sent_text || 'Sent — thank you!');
		}).catch(function (err) { busy(send, false); say(postId, (err && err.message) || config.error_msg); });
	}

	document.querySelectorAll('.shrikant-ae-btn--like').forEach(function (b) { b.addEventListener('click', onLike); });
	document.querySelectorAll('.shrikant-ae-btn--down').forEach(function (b) { b.addEventListener('click', onDown); });
	document.querySelectorAll('.shrikant-ae-why').forEach(function (f) { f.addEventListener('submit', onWhy); });

	// Fill in counts and this visitor's vote.
	var ids = [];
	document.querySelectorAll('.shrikant-ae-btn--like[data-post-id]').forEach(function (b) {
		var id = b.getAttribute('data-post-id');
		if (ids.indexOf(id) === -1) { ids.push(id); }
	});
	if (ids.length && config.rest_url) {
		api('/state?ids=' + ids.join(',')).then(function (j) { (j.posts || []).forEach(paint); }).catch(function () {});
	}

	// Comment form: the timestamp token in the page is as old as the page, which can
	// be older than the token's 24 hours when a full-page cache serves it. Fetch a
	// fresh one when the visitor first starts on the form; keep the old one on failure.
	document.querySelectorAll('input[name="shrikant_ae_ts"]').forEach(function (input) {
		var form = input.form;
		if (!form || !config.rest_url) { return; }
		var refresh = function () {
			form.removeEventListener('focusin', refresh);
			fetch(config.rest_url.replace(/\/$/, '') + '/form-token', { credentials: 'omit', cache: 'no-store' })
				.then(function (r) { return r.ok ? r.json() : null; })
				.then(function (j) { if (j && j.token) { input.value = j.token; } })
				.catch(function () {});
		};
		form.addEventListener('focusin', refresh);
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
