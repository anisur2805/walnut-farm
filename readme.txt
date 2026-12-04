=== Walnut Farm ===
Contributors: anisur2805
Theme URI: https://github.com/anisur2805/walnut-farm
Author: Anisur Rahman
Author URI: http://portfolio.clandevs.com
Tags: blog, one-column, two-columns, custom-colors, custom-logo, editor-style, featured-images, footer-widgets, full-width-template, rtl-language-support, threaded-comments, translation-ready, e-commerce
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A warm, editorial theme for Walnut Hollow Farm — an editable hero slideshow, events, news and interior pages with banners and section sidebars.

== Description ==

Walnut Farm is a classic PHP WordPress theme built for a working family farm. It pairs a warm, earthy design system with a small, thoughtful content model so a site owner can keep everything up to date without touching code.

Highlights:

* Full-width hero slideshow, editable by the site owner.
* A dedicated **Events** post type with dates, times, location and admission.
* A two-column homepage pairing the latest news with upcoming events.
* Interior pages with a per-page banner image, breadcrumbs and an automatic section sidebar (children / sibling pages).
* Hard-coded primary navigation (Home, About Us, Events, News, Location, Year Pass).
* Tasteful GSAP scroll animations and a subtle Three.js "peace band".
* WooCommerce integration for a digital "Farm Year Pass".

== Installation ==

1. In your WordPress admin, go to *Appearance → Themes → Add New → Upload Theme* and upload the theme ZIP, or copy the `walnut-farm` folder into `wp-content/themes/`.
2. Activate the theme.
3. Install and activate the recommended plugins:
   * **Secure Custom Fields** (SCF) — powers the editable homepage slideshow, page banners and event details.
   * **WooCommerce** — only needed for the Farm Year Pass.
4. Go to the **Farm Settings** menu to add homepage slides and your contact details.
5. Optional: set *Settings → Reading → Your homepage displays* to a static page, and a posts page for the News section.

== Features ==

* **Homepage hero slideshow** — image, eyebrow, headline, smaller text and a link to any page, news post or event (SCF repeater).
* **Events** — custom post type with an `event_type` taxonomy; single event pages show date, time, location and admission.
* **News** — standard posts with featured images, reading time and related-posts sidebar.
* **Page banners** — a unique uploaded image per page (falls back to the featured image, then a shared default).
* **Section sidebar** — automatically lists the children / sibling pages of the current section.
* **Navigation** — hard-coded in the theme (not a WP menu) as requested.
* **Motion** — GSAP + ScrollTrigger animations, plus a restrained Three.js scene on the homepage (respecting `prefers-reduced-motion`).
* **Farm Year Pass** — a $99 digital product with a sandbox card gateway, guest checkout, automatic account creation and an on-site pass view.

== File Structure ==

* `inc/post-types.php` — the Events post type and `event_type` taxonomy.
* `inc/scf-fields.php` — SCF field groups and the "Farm Settings" options page.
* `inc/template-tags.php` — navigation, breadcrumbs, banners, event helpers.
* `inc/enqueue.php` — styles, scripts and the self-hosted vendor libraries.
* `inc/roles.php` — the events-only "Event Manager" role.
* `inc/woocommerce.php` — the sandbox payment gateway and the Year Pass.
* `template-parts/` — hero slider, latest posts, upcoming events, banner, sidebar.
* `assets/vendor/` — GSAP, ScrollTrigger and Three.js (self-hosted).
* `assets/images/` — default farm imagery used for banners and fallbacks.

== Credits ==

* Photography — [Unsplash](https://unsplash.com) (free to use under the Unsplash License).
* [GSAP](https://gsap.com) and ScrollTrigger — © GreenSock. Bundled for animation.
* [Three.js](https://threejs.org) — MIT License. Bundled for the homepage scene.
* [Fraunces](https://fonts.google.com/specimen/Fraunces) and [Inter](https://fonts.google.com/specimen/Inter) — Google Fonts, SIL Open Font License.
* Dashicons — GPL, bundled with WordPress.

== Changelog ==

= 1.0.0 =
* Initial release. Homepage hero slideshow, Events post type, News, interior page banners with breadcrumbs, section sidebars, GSAP motion, Three.js scene, and the WooCommerce Farm Year Pass.
