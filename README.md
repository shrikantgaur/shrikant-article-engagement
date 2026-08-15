# Shrikant Article Engagement – Likes, Guest Comments & Social Sharing

[![WordPress Version](https://img.shields.io/badge/WordPress-6.5%2B%20%7C%207.0-blue.svg)](https://wordpress.org)
[![PHP Version](https://img.shields.io/badge/PHP-8.1%2B-777BB4.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-GPLv2%2B-green.svg)](LICENSE)
[![WPCS Compliant](https://img.shields.io/badge/WPCS-100%25%20Passed-brightgreen.svg)](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)

A lightweight, high-performance WordPress plugin designed to boost reader engagement on news, magazine, blog, and content websites with instant 1-click likes, email-optional guest commenting, privacy-friendly social sharing, and a mobile sticky bar.

---

## 🌟 Key Features

* **👍 1-Click Toggle Likes:** Instant AJAX-powered article likes with automatic counter formatting (`126`, `1.2k`, `1.5M`).
* **💬 Email-Optional Guest Comments:** Allows guest readers to leave comments without forcing an email address, dramatically increasing comment velocity.
* **📱 Mobile Sticky Engagement Bar:** Elegant bottom action bar optimized for smartphones with 3 selectable styles (`Floating Pill`, `Full Width`, `Minimal Icons`).
* **💬 Floating Comment Badge:** Quick scroll-to-comments button with live comment count display.
* **🔗 Privacy-Friendly Social Sharing:** Fast, zero-tracking social share links for WhatsApp, Facebook, X (Twitter), Telegram, Copy Link, and Web Share API.
* **🛡️ Built-in Spam Protection:** Integrated Honeypot trap, submission timestamp token check, duplicate comment filter, and rate limiter.
* **👁️ 1:1 Live Preview Modal:** Interactive admin preview modal allowing admins to test all styles across Desktop, iPad, and Mobile views in real time.

---

## 🚀 Try Live Demo

Experience the plugin instantly without setting up a server:

* 🌐 **[WordPress Playground Demo](https://playground.wordpress.net/?plugin=shrikant-article-engagement)** — Instant in-browser WordPress demo with plugin pre-loaded.
* ⚡ **[TasteWP Sandbox Demo](https://tastewp.com/new?pre_install_plugin=shrikant-article-engagement)** — Launch a free 1-click temporary WordPress admin dashboard.

## 🖼️ Screenshots

### 1. Admin Settings Dashboard
![Admin Settings Dashboard](.github/assets/screenshot-1.png)

### 2. Article Comments Settings
![Article Comments Settings](.github/assets/screenshot-2.png)

### 3. Article Engagement Settings
![Article Engagement Settings](.github/assets/screenshot-3.png)

### 4. Appearance Settings & Consolidated Spam Protection
![Appearance Settings & Consolidated Spam Protection](.github/assets/screenshot-4.png)

### 5. Interactive: Live Preview Modal
![Interactive: Live Preview Modal](.github/assets/screenshot-5.png)

### 6. Frontend Article Engagement Bar
![Frontend Article Engagement Bar](.github/assets/screenshot-6.png)

### 7. Frontend Article Engagement Comments section
![Frontend Article Engagement Comments section](.github/assets/screenshot-7.png)

---

## 📦 Installation

1. Upload the `shrikant-article-engagement` folder to your `/wp-content/plugins/` directory.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Configure target post types and styling options under **Article Engagement** in your WordPress admin menu.

---

## 🔒 Security & Privacy

* **Zero External Tracking:** No third-party analytics scripts or external SDKs are loaded.
* **CSRF & Nonce Protection:** All administrative settings and AJAX handlers verify WordPress nonces and user capabilities.
* **Sanitized Outputs:** Fully WPCS compliant with strict `wp_kses` SVG sanitization and input validation.

---

## 📄 License

This project is licensed under the GPLv2 or later License - see the [LICENSE](LICENSE) file for details.
