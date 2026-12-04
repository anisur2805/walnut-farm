# Walnut Farm

A classic PHP WordPress theme for **Walnut Hollow Farm** — a warm, editorial design with an editable hero slideshow, an Events post type, news, and interior pages with banners and section sidebars.

![Walnut Farm theme screenshot](screenshot.png)

- **Theme URI:** https://github.com/anisur2805/walnut-farm
- **Author:** Anisur Rahman
- **Version:** 1.0.0
- **License:** GPL-2.0-or-later

## Features

- **Hero slideshow** — a full-width, editable slideshow on the homepage (image, eyebrow, headline, supporting text, and a link to any page, news post or event).
- **Events** — a dedicated `event` post type with an `event_type` taxonomy; single pages surface date, time, location and admission.
- **News** — standard posts with featured images, reading time and a related-posts sidebar.
- **Interior pages** — a unique banner image per page (with featured-image and shared fallbacks), breadcrumbs, and an automatic sidebar that lists the current section's child/sibling pages.
- **Hard-coded navigation** — Home · About Us · Events · News · Location · Year Pass (deliberately not a WP menu).
- **Motion** — GSAP + ScrollTrigger reveals and a restrained Three.js "peace band" on the homepage (both honour `prefers-reduced-motion`).
- **WooCommerce Farm Year Pass** — a $99 digital product with a sandbox card gateway, guest checkout, automatic account creation and an on-site pass view.

## Requirements

- WordPress 6.5+
- PHP 7.4+
- [Secure Custom Fields](https://wordpress.org/plugins/secure-custom-fields/) — for the editable slideshow, page banners and event details
- [WooCommerce](https://wordpress.org/plugins/woocommerce/) — only needed for the Farm Year Pass
- [Members](https://wordpress.org/plugins/members/) — optional; used to manage the "Event Manager" role

## Installation

1. Copy the `walnut-farm` folder into `wp-content/themes/`, or upload the theme ZIP via **Appearance → Themes → Add New**.
2. Activate the theme.
3. Install and activate Secure Custom Fields (and WooCommerce if you want the Year Pass).
4. Open the **Farm Settings** menu to add homepage slides and contact details.

## Content model

The theme registers its own content types and fields in code so the setup is reproducible:

| What | Where it's defined | Editable in |
| --- | --- | --- |
| Homepage slideshow (repeater) | `inc/scf-fields.php` | **Farm Settings** |
| Page banner (image + optional heading/subheading) | `inc/scf-fields.php` | Page editor → *Page banner* box |
| Event details (date, time, location, cost, CTA) | `inc/scf-fields.php` | Event editor → *Event details* box |
| `event` post type + `event_type` taxonomy | `inc/post-types.php` | **Events** menu |
| "Event Manager" role (events only) | `inc/roles.php` | **Users → Roles** (Members) |
| Farm Year Pass product + sandbox gateway | `inc/woocommerce.php` | **Products** / **WooCommerce → Settings → Payments** |

## Project structure

```
walnut-farm/
├── functions.php              # theme setup + includes
├── header.php / footer.php    # hard-coded nav, header, footer
├── front-page.php             # hero slideshow + news/events + Three.js band
├── page.php / single.php / single-event.php
├── archive.php / archive-event.php / index.php
├── woocommerce.php / sidebar.php
├── inc/
│   ├── post-types.php         # event CPT + taxonomy
│   ├── scf-fields.php         # SCF field groups + options page
│   ├── template-tags.php      # nav, breadcrumbs, banners, event helpers
│   ├── enqueue.php            # styles, scripts, vendor libs
│   ├── roles.php              # Event Manager role
│   └── woocommerce.php        # sandbox gateway + Year Pass
├── template-parts/            # hero-slider, latest-posts, upcoming-events, page-banner, page-sidebar, breadcrumbs
├── assets/
│   ├── css via style.css      # full design system
│   ├── js/                    # main.js, three-scene.js
│   ├── vendor/                # gsap, ScrollTrigger, three (self-hosted)
│   └── images/                # default farm imagery
├── readme.txt                 # WordPress theme readme
└── screenshot.png             # 1200×900 theme screenshot
```

## Development notes

- Assets are self-hosted (`assets/vendor/`) so the site works offline; GSAP/ScrollTrigger and Three.js are loaded only where needed (Three.js on the homepage).
- Container widths, colours and type are driven by CSS custom properties in `style.css` (`:root`).
- The sandbox payment gateway only approves the test cards `4242 4242 4242 4242` (success) and `4000 0000 0000 0002` (decline); no real money moves.

## Credits

- Photography: [Unsplash](https://unsplash.com) (Unsplash License)
- [GSAP](https://gsap.com) + ScrollTrigger — © GreenSock
- [Three.js](https://threejs.org) — MIT
- Fonts: [Fraunces](https://fonts.google.com/specimen/Fraunces) and [Inter](https://fonts.google.com/specimen/Inter) — SIL OFL

## License

Released under the [GNU General Public License v2.0 or later](https://www.gnu.org/licenses/gpl-2.0.html).
