# WBrandedUSA — Liquid Glass & Studio Lookbook WordPress Theme

![WBrandedUSA Liquid Glass Lookbook Hero](assets/images/readme-liquid-glass.png)

**WBrandedUSA** is an ultra-fast, 100% WordPress.org Theme Directory-compliant classic WordPress & WooCommerce storefront theme crafted for curated New York authentic luxury fashion boutiques (**Established in New York, USA since 2024 · Readystock & PO eta 3–4 Weeks · Jakarta, ID**).

Inspired by high-fashion studio lookbooks and elevated with luminous **Liquid Glass** surfaces, WBrandedUSA ships with **4 one-click visual presets** (`Liquid Glass`, `Studio Lookbook`, `Editorial Flat Box`, and `Midnight Gold Glass`), an interactive full-bleed showcase hero stage, floating product quick-bar, Collections & Product Details modals with WhatsApp concierge integration, and a customizable **About Us** footer column.

**[Explore the Interactive Live Preview →](https://arramuse-lab.github.io/WBrandedUSA/)**

---

## WordPress.org Quality & Compliance Audit

| Verification Gate | Result |
| --- | --- |
| Official `WordPress/theme-check` | **8,546 tests passed — `0` REQUIRED, `0` WARNING, `0` RECOMMENDED** |
| Static Compliance Audit (`audit_theme.sh`) | **`0` errors, `0` warnings** |
| `WP_DEBUG` & `WP_DEBUG_LOG` Runtime | **Clean across Home, Single, Page, Archive, Search, 404, WP Admin & `/llms.txt`** |
| Template Markup Discipline | **`0` `wp-block-*` template wrapper classes** (100% semantic `wbu-*` HTML5) |
| Core Web Vitals Architecture | **`0.000 CLS`** explicit image geometry, self-hosted SIL OFL 1.1 WOFF2 fonts, priority LCP preload, zero front-end jQuery |
| Accessibility | **WCAG AA contrast**, skip link, `:focus-within` depth-3 dropdowns, mobile nav & modal focus traps, `Escape` focus restore |
| Theme vs. Plugin Separation | **100% presentational theme** (`main`) + optional standalone **WBrandedUSA Companion** plugin (`companion-plugin`) |

---

## 4 One-Click Visual Presets (`Appearance → WBrandedUSA Settings`)

Switch instantaneously between **Liquid Glass** (default), **Studio Lookbook**, **Editorial Flat Box**, and **Midnight Gold Glass**, or fine-tune glass opacity (`5–100%`), backdrop blur (`0–32px`), corner radius (`0–24px`), Non-Border mode, ambient radial lighting, sidebar placement (`Right` / `Left` / `None`), and 7 WCAG AA color pickers.

### Studio Lookbook Preset
![WBrandedUSA Studio Lookbook Preset](assets/images/readme-studio-lookbook.png)

### Midnight Gold Glass Preset
![WBrandedUSA Midnight Gold Glass Preset](assets/images/readme-midnight-glass.png)

### WordPress Dashboard Settings
![WBrandedUSA WordPress Dashboard Settings](assets/images/readme-dashboard.png)

### Full Showcase Grid & Left-Column About Us Footer
![WBrandedUSA Showcase Grid and About Us Footer](assets/images/readme-collections-footer.png)

---

## Key Features

- **Interactive Full-Bleed Lookbook Hero:** Smooth crossfade across alpha-matted studio plates, masked editorial title & price transitions, clickable right-side thumbnail rail, pagination dashes, swipe/drag/keyboard navigation, pause/play control, and floating bottom Quick Bar.
- **Liquid Glass & Multi-Preset CSS Token Engine:** Translucent frosted-glass panels (`backdrop-filter: blur() saturate(160%)`), specular inner bevel highlights, and smooth radial ambient lighting with zero grid lines.
- **Customizable Left-Column `About Us` Footer:** Ships pre-configured with the bundled **WBrandedUSA Authentic** emblem and brand bio:
  - *Established in New York, USA 🇺🇸 since 2024*
  - *Readystock & PO eta 3-4 Weeks*
  - *By : [@windawinston](https://www.threads.com/@windawinston)*
  - *WA 081298599997 📍 Jakarta, ID*
- **WooCommerce Ready + Built-In Concierge Bag:** Includes `woocommerce.php` and full WooCommerce gallery/cart support out of the box; when WooCommerce is inactive, seamlessly provides a local browser showcase bag with pre-filled WhatsApp concierge checkout.
- **Optional Companion Plugin (`companion-plugin` branch):** Standalone theme-agnostic plugin (`wbrandedusa-companion`) providing Technical SEO, connected Schema.org `@graph` JSON-LD, WooCommerce `MerchantReturnPolicy`, dynamic `/llms.txt`, 5-plugin Auto-Yield (Yoast, Rank Math, AIOSEO, SEOPress, The SEO Framework), and opt-in head/CSS trimming.

---

## Direct Downloads & Installation

| Package | Version | Branch / Download |
| --- | --- | --- |
| **WBrandedUSA Theme (`wbrandedusa.zip`)** | `1.0.0` | [`downloads/wbrandedusa.zip`](https://github.com/arramuse-lab/WBrandedUSA/raw/downloads/wbrandedusa.zip) |
| **WBrandedUSA Companion Plugin (`wbrandedusa-companion.zip`)** | `1.0.0` | [`downloads/wbrandedusa-companion.zip`](https://github.com/arramuse-lab/WBrandedUSA/raw/downloads/wbrandedusa-companion.zip) |
| **SHA-256 Checksums** | `1.0.0` | [`downloads/SHA256SUMS.txt`](https://github.com/arramuse-lab/WBrandedUSA/raw/downloads/SHA256SUMS.txt) |

### Quick Install
1. Download [`wbrandedusa.zip`](https://github.com/arramuse-lab/WBrandedUSA/raw/downloads/wbrandedusa.zip).
2. In WordPress Admin, go to **Appearance → Themes → Add New → Upload Theme**, upload `wbrandedusa.zip`, and click **Activate**.
3. Configure presets, showcase pieces, and footer details under **Appearance → WBrandedUSA Settings**.
4. *(Optional)* Upload [`wbrandedusa-companion.zip`](https://github.com/arramuse-lab/WBrandedUSA/raw/downloads/wbrandedusa-companion.zip) under **Plugins → Add New → Upload Plugin** for Technical SEO, Schema.org `@graph`, and `/llms.txt`.

---

## Repository Branches

- `main` — Pure WordPress.org-compliant WBrandedUSA classic WordPress theme.
- `companion-plugin` — Standalone theme-agnostic `wbrandedusa-companion` Technical SEO & `/llms.txt` plugin.
- `gh-pages` — Interactive live browser preview with real-time Liquid Glass & preset customizer.
- `downloads` — Clean verified release ZIPs and `SHA256SUMS.txt`.

## License

WBrandedUSA is licensed under the **GNU General Public License v2 or later** ([LICENSE](LICENSE)). Bundled fonts (`Inter` and `Archivo`) are licensed under the **SIL Open Font License 1.1**.
