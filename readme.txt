=== Shrikant Article Engagement – Likes, Guest Comments & Social Sharing ===
Contributors: shrikantgaur
Tags: article engagement, likes, guest comments, social share, mobile sticky
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 1.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight 1-click likes, email-optional guest comments, and social sharing bar for WordPress articles.

== Description ==

Shrikant Article Engagement is a lightweight WordPress plugin designed to improve reader engagement on news, magazine, blog, and content websites.

* **Live Demo (Browser)**: [Try on WordPress Playground](https://playground.wordpress.net/?plugin=shrikant-article-engagement) (Auto-installs & runs instantly in your browser)
* **Live Demo (Sandbox)**: [Test Drive on TasteWP](https://tastewp.com/new?pre_install_plugin=shrikant-article-engagement) (1-click auto-installs on a free sandbox admin site)

The plugin improves the native WordPress content experience by providing:

* Highly visible article engagement controls (Like, Comment, Share)
* Native WordPress comments integration with guest commenting support
* Flexible email requirements for guest comments (Required, Optional, or Disabled)
* Article Like button with instant counter updates
* Lightweight sharing via WhatsApp, Facebook, X (Twitter), Telegram, Copy Link, and Web Share API
* Scroll-to-comments action with reduced-motion support
* Optional floating comment button and mobile sticky engagement bar
* Built-in lightweight anti-spam protection (Honeypot, Submission Time Protection, Rate Limiting, Duplicate Protection)
* Full compatibility with native WordPress comment moderation

== Installation ==

1. Upload the `shrikant-article-engagement` directory to `/wp-content/plugins/`.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Configure settings under 'Article Engagement' in the WordPress admin dashboard.

== Frequently Asked Questions ==

= Does it work with page caching (LiteSpeed, WP Rocket, Cloudflare)? =

Yes. Since 1.1 the page is rendered the same for everyone and the browser fills in the like count and the visitor's own vote after load, through the REST API. There is no nonce in the page, so nothing expires while the page sits in a cache.

= What is "Was this helpful?" mode? =

Under Article Engagement → Likes & Sharing, set Vote Style to "Was this helpful? (Yes / No)". Readers who pick No can choose a reason (you set the list) and leave a short note. Article Engagement → Insights shows which articles readers find helpful, which they do not, and why.

= Can an app use it? =

Yes. `GET /wp-json/shrikant-ae/v1/state?ids=12,34` returns counts and the caller's vote; `POST /wp-json/shrikant-ae/v1/vote` with `{"post_id":12,"vote":1}` (1, -1 or 0 to remove) records one. Send an anonymous id of 16–64 hex characters in the `X-SAE-Voter` header, and `X-SAE-Client: app` to have the vote counted as coming from an app.

= What does it store about visitors? =

A random id kept in the visitor's browser (local storage and a `shrikant_ae_vid` cookie), stored only in hashed form, plus the vote and any reason or note they choose to give. No name, email or IP address.

= Does this replace native WordPress comments? =
No. The plugin extends native WordPress comments without modifying database tables or replacing theme architecture.

= Does this load external tracking scripts or social SDKs? =
No. All sharing links are clean, privacy-friendly direct URLs. No third-party tracking scripts are loaded.

== External Services ==

This plugin provides optional social sharing buttons that allow visitors to share the current article URL and title to third-party social platforms upon user click. No automated background connections or external tracking scripts are loaded.

The following third-party web services are used when a visitor clicks to share an article:

* **WhatsApp Web / App (`https://api.whatsapp.com/send`)**: Used to share the article title and URL to WhatsApp when the user clicks the WhatsApp share button.
  * Terms of Service: https://www.whatsapp.com/legal/terms-of-service
  * Privacy Policy: https://www.whatsapp.com/legal/privacy-policy

* **Facebook Sharer (`https://www.facebook.com/sharer/sharer.php`)**: Used to open the Facebook share dialog with the article URL when the user clicks the Facebook share button.
  * Terms of Service: https://www.facebook.com/legal/terms
  * Privacy Policy: https://www.facebook.com/privacy/policy

* **X / Twitter Share Intent (`https://x.com/intent/tweet`)**: Used to compose a tweet with the article title and URL when the user clicks the X share button.
  * Terms of Service: https://x.com/en/tos
  * Privacy Policy: https://x.com/en/privacy

* **Telegram Share (`https://t.me/share/url`)**: Used to share the article URL and title to Telegram when the user clicks the Telegram share button.
  * Terms of Service: https://telegram.org/tos
  * Privacy Policy: https://telegram.org/privacy

== Screenshots ==

1. Admin Settings Dashboard
2. Article Comments Settings
3. Article Engagement Settings
4. Appearance Settings & Consolidated Spam Protection
5. Interactive: Live Preview Modal
6. Frontend Article Engagement Bar
7. Frontend Article Engagement Comments section

== Changelog ==

= 1.1.1 =
* Fix: real visitors were flagged as spam when the browser's autofill filled the hidden honeypot field.
* Fix: admins and editors could not add or reply to comments from wp-admin ("You submitted the form too fast").
* Fix: comment forms on pages served from a full-page cache for more than 24 hours failed the timing check; the form now fetches a fresh token (new `shrikant-ae/v1/form-token` endpoint).

= 1.1.0 =
* New: works behind full-page caches — counts and the visitor's own vote load after the page, so a liked article stays liked on the next visit.
* New: "Was this helpful?" mode with Yes / No, reasons you choose, and an optional note.
* New: Insights screen — helpful and not-helpful counts per article, % helpful, likes per 100 views (with a views plugin), and the latest feedback.
* New: REST API for apps (`shrikant-ae/v1/state`, `shrikant-ae/v1/vote`).
* New: hide the like count until it reaches a number you set.
* New: Like and Liked button texts can be edited (they were reset on every save in 1.0).
* Improved: votes have their own table and counts are recounted after every vote, so simultaneous votes are never lost. Existing 1.0 counts are kept.
* Improved: messages appear on the page for screen readers instead of browser alerts.
* Improved: buttons keep their colour in themes that colour every link in a post.

= 1.0.0 =
* Initial public release on WordPress.org.

== Upgrade Notice ==

= 1.1.1 =
Fixes comments wrongly rejected as spam or "too fast" for visitors and admins. Recommended for every site.
