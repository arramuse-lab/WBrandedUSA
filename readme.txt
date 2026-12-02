=== WBrandedUSA Companion ===
Contributors: arramuselab
Tags: seo, schema, json-ld, llms-txt, woocommerce
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Standalone Technical SEO, connected Schema.org @graph JSON-LD, WooCommerce MerchantReturnPolicy, dynamic /llms.txt, and opt-in trimming plugin for WBrandedUSA.

== Description ==

WBrandedUSA Companion isolates plugin-territory Technical SEO, Schema.org `@graph` JSON-LD, dynamic `/llms.txt`, WooCommerce `MerchantReturnPolicy` enrichment, and opt-in head/block CSS trimming away from the WBrandedUSA theme so your site remains 100% WordPress.org compliant and portable.

* **5-Plugin Auto-Yield:** Automatically detects Yoast SEO, Rank Math SEO, All in One SEO (AIOSEO), SEOPress, and The SEO Framework and yields all meta tags, canonicals, `wp_robots`, Open Graph, Twitter Cards, Schema.org JSON-LD, and WooCommerce return policy hooks cleanly.
* **Technical SEO:** Clean word-boundary meta descriptions, non-singular canonicals, `wp_robots` (`noindex, follow` on search & 404), Open Graph, and Twitter Cards.
* **Connected Schema.org @graph JSON-LD:** Single linked graph (`Organization`, `WebSite`, `SearchAction`, `ImageObject`, `BreadcrumbList`, `WebPage`/`CollectionPage`/`SearchResultsPage`/`ProfilePage`, `BlogPosting` with `articleSection`/`keywords`, `Person`).
* **WooCommerce MerchantReturnPolicy:** Configurable return country, policy category, return window, return method, and return fees hooked on both `woocommerce_structured_data_product_offer` and `woocommerce_structured_data_product`.
* **Dynamic /llms.txt Endpoint:** Serves a clean Markdown index for AI crawlers and yields automatically if a physical `llms.txt` file exists on disk.
* **Opt-In Performance Trimming:** Optional removal of legacy emoji/discovery hooks and non-singular core block CSS.

== Installation ==

1. Upload `wbrandedusa-companion.zip` under **Plugins -> Add New -> Upload Plugin**.
2. Activate the plugin and configure options under **Settings -> WBrandedUSA Companion**.

== Changelog ==

= 1.0.1 =
* Added connected `BreadcrumbList` node, `BlogPosting` `articleSection`/`keywords`, and author archive `Person` entity to the Schema.org `@graph` JSON-LD payload.
* Added `woocommerce_structured_data_product` hook alongside `woocommerce_structured_data_product_offer` plus full Return Policy Category, Method, and Fees dropdowns in Settings -> WBrandedUSA Companion.

= 1.0.0 =
* Initial release with 5-plugin Auto-Yield, Schema.org @graph JSON-LD, WooCommerce MerchantReturnPolicy, dynamic /llms.txt, and opt-in performance controls.
