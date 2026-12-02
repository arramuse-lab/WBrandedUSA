=== WBrandedUSA ===
Contributors: arramuselab
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ultra-fast luxury fashion lookbook & WooCommerce classic WordPress theme with Liquid Glass & Studio Lookbook presets, interactive product showcase, and 100% WordPress.org compliance.

== Description ==

WBrandedUSA is a clean, high-performance classic WordPress and WooCommerce theme crafted for curated New York authentic fashion boutiques, ready-stock & pre-order storefronts, and editorial fashion publishing.

= Key Features =

* **Interactive Full-Bleed Fashion Lookbook Hero:** Inspired by modern studio lookbooks, featuring smooth crossfading studio showcase plates, masked editorial title & price transitions, a clickable right-side product thumbnail rail, pagination dashes, swipe/drag/keyboard navigation, pause/play control, and a floating bottom Quick Order / Quick View pill.
* **4 One-Click Visual Presets (Appearance -> WBrandedUSA Settings):**
  * **Liquid Glass (Default):** Luminous frosted-glass surfaces (`backdrop-filter`), soft champagne & pearl radial ambient lighting, specular borders, and customizable glass opacity, blur, and corner radius.
  * **Studio Lookbook:** Crisp cool-slate studio canvas (`#DEE4E8`), hairline top navigation, architectural square CTA, and clean solid white floating quick bar.
  * **Editorial Flat Box:** Sharp `0px` corners, crisp hairline grids, and gallery-white minimalism.
  * **Midnight Gold Glass:** Deep obsidian glass (`#090A0D`) paired with warm champagne-gold (`#C9B38C`) accents matching the WBrandedUSA crest.
* **Real-Time Surface & Layout Controls:** Borderless vs. With Border mode, Right / Left / No Sidebar layout toggle, corner radius (`0-24px`), glass opacity (`5-100%`), backdrop blur (`0-32px`), ambient radial glow toggle, and 7 WCAG AA color pickers.
* **Built-In Brand Showcase & WooCommerce Ready:** Works out of the box with curated showcase pieces (with size selector XS-XL and direct WhatsApp concierge inquiry) and automatically supports WooCommerce shop, catalog, product, cart, and checkout templates.
* **Customizable About Us Footer:** Left footer column dedicated to About Us with bundled WBrandedUSA crest badge, New York USA provenance, Readystock & PO ETA details, Threads profile link, WhatsApp concierge contact, and Jakarta, ID location — all customizable in Appearance -> WBrandedUSA Settings.
* **Core Web Vitals & WCAG AA Accessibility:** `0.000 CLS` explicit image dimensions & aspect-ratio reservations, local self-hosted WOFF2 fonts (`Inter` + `Archivo`), priority LCP `<link rel="preload">`, zero front-end jQuery, skip-to-content link, `:focus-within` depth-3 dropdowns, and mobile keyboard focus trapping.
* **Strict WordPress.org Separation:** 100% presentational theme with zero plugin-territory lock-in. Pair seamlessly with the optional standalone **WBrandedUSA Companion** plugin or any major WordPress SEO plugin (Yoast SEO, Rank Math, All in One SEO, SEOPress, The SEO Framework).

== Installation ==

1. In your WordPress Dashboard, navigate to **Appearance -> Themes -> Add New -> Upload Theme**.
2. Upload `wbrandedusa.zip` and click **Install Now**, then **Activate**.
3. Go to **Appearance -> WBrandedUSA Settings** to choose your preset (`Liquid Glass`, `Studio Lookbook`, `Editorial Flat Box`, or `Midnight Gold Glass`), customize glass opacity/blur/colors, edit showcase items, and update the About Us footer details.
4. Optional: Assign navigation menus under **Appearance -> Menus** (`Primary Navigation`, `Social Links Menu`, and `Footer Menu`), upload a custom logo under **Appearance -> Customize -> Site Identity**, and install WooCommerce for full e-commerce checkout.

== Frequently Asked Questions ==

= How do I switch between Liquid Glass and Studio Lookbook styles? =

Open **Appearance -> WBrandedUSA Settings** and click any of the four preset tiles (`Liquid Glass`, `Studio Lookbook`, `Editorial Flat Box`, or `Midnight Gold Glass`), then save your changes. Every CSS custom property updates instantaneously.

= Does WBrandedUSA load any external fonts or third-party scripts? =

No. Both `Inter` (variable WOFF2) and `Archivo` (display WOFF2) and all inline SVG icons are bundled directly inside the theme. Zero external requests are made to Google Fonts or third-party CDNs.

= Does WBrandedUSA work with WooCommerce and major SEO plugins? =

Yes. WBrandedUSA declares full `woocommerce` theme support and includes a dedicated `woocommerce.php` template. Because the theme keeps SEO strictly out of theme territory, it works cleanly alongside Yoast SEO, Rank Math, All in One SEO, SEOPress, The SEO Framework, or the optional **WBrandedUSA Companion** plugin.

= How do I customize the About Us footer section? =

Go to **Appearance -> WBrandedUSA Settings** and scroll to the **About Us Footer** section to edit the heading, description lines, Threads handle/URL, WhatsApp number, and location text.

== Privacy ==

WBrandedUSA does not collect, store, track, or transmit any personal user data, analytics, or telemetry. All fonts (`Inter` and `Archivo`) and inline SVG icons are self-hosted inside the theme directory, so visitors' browsers make zero external requests to Google Fonts or third-party CDNs. Optional local demo bag items on the non-WooCommerce showcase use browser `localStorage` only and never transmit data to any server.

== Changelog ==

= 1.0.3 =
* Added customizable Footer Credit (`Developed by Komara`) linking to GitHub (`https://github.com/arramuse-lab`) in the footer bar and Appearance -> WBrandedUSA Settings.
* Added fourth custom `register_block_style()` (`core/image` -> Liquid Glass Studio Frame) mirrored in both front-end and editor stylesheets (0 REQUIRED, 0 WARNING, 0 RECOMMENDED in official `WordPress/theme-check`).
* Paired with WBrandedUSA Companion `1.0.1` featuring complete Technical SEO, Schema.org `@graph` with `BreadcrumbList`, `wp_robots`, Open Graph/Twitter Cards, WooCommerce `MerchantReturnPolicy`, and 5-plugin Auto-Yield.

= 1.0.2 =
* Fixed iOS Safari mobile Quick View modal layout (switched scrolling modal body from CSS Grid to flex column with explicit image container geometry so product photo and details never overlap).
* Fixed modal close (`×`) SVG icon dimensions (`18x18`) so the close button renders crisply on iOS WebKit and all mobile browsers.

= 1.0.1 =
* Added customizable Footer Copyright setting under Appearance -> WBrandedUSA Settings with default `Copyright @ Komara 2026`.

= 1.0.0 =
* Initial release of WBrandedUSA classic WordPress & WooCommerce theme.
* Interactive full-bleed studio lookbook hero with crossfade transitions, right-hand thumbnail rail, pagination dashes, swipe/keyboard controls, Collections modal, Product Details modal, and floating Quick Bar.
* Four 1-click presets under Appearance -> WBrandedUSA Settings: Liquid Glass (default), Studio Lookbook, Editorial Flat Box, and Midnight Gold Glass.
* Customizable left-column About Us footer with WBrandedUSA emblem, New York provenance, Readystock & PO ETA 3-4 Weeks, Threads link, WhatsApp contact, and Jakarta, ID location.
* Full WordPress.org Theme Check compliance (0 REQUIRED, 0 WARNING, 0 RECOMMENDED), custom block styles and patterns, WooCommerce template, WCAG AA keyboard accessibility, and `.pot` translation template.

== Copyright ==

WBrandedUSA WordPress Theme, Copyright 2026 Arramuse Lab.
WBrandedUSA is distributed under the terms of the GNU General Public License v2 or later (https://www.gnu.org/licenses/gpl-2.0.html).

== Resources ==

* **Inter Variable Font (`assets/fonts/inter-variable-latin.woff2`):** Copyright 2020 The Inter Project Authors (Rasmus Andersson). Licensed under the SIL Open Font License, Version 1.1 (https://scripts.sil.org/OFL). Source: https://github.com/rsms/inter
* **Archivo Display Font (`assets/fonts/archivo-display-latin.woff2`):** Copyright 2017 The Archivo Project Authors (Omnibus-Type). Licensed under the SIL Open Font License, Version 1.1 (https://scripts.sil.org/OFL). Source: https://github.com/Omnibus-Type/Archivo
* **Default Avatar SVG (`assets/images/default-avatar.svg`):** Original artwork created by Arramuse Lab, Copyright 2026 Arramuse Lab. Licensed under GNU GPLv2 or later.
* **WBrandedUSA Brand Logo & Product Showcase Images (`assets/images/wbrandedusa-logo.jpg`, `assets/images/wbrandedusa-logo.webp`, `assets/images/showcase-*.webp`):** Brand logo and showcase lookbook photography provided by WBrandedUSA / Arramuse Lab for use in the WBrandedUSA storefront theme, Copyright 2026 WBrandedUSA / Arramuse Lab. Licensed under GNU GPLv2 or later for distribution with this theme.
* **Theme Screenshot (`screenshot.png`):** Original `1200 x 900` px live UI render of the WBrandedUSA theme captured by Arramuse Lab, Copyright 2026 Arramuse Lab. Licensed under GNU GPLv2 or later.
