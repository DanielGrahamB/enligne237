# Enligne 237

**A custom, inquiry-first WordPress storefront for quality electronics and imported goods in Cameroon.**

Enligne 237 presents carefully selected products whose durability and practical value matter more than simply offering the lowest price. The current release is a polished catalogue: customers can browse products, compare useful details, read reviews and contact the business before purchasing. WooCommerce remains the commerce foundation so checkout and Cameroon mobile-money payments can be introduced later without rebuilding the catalogue.

## 1. Project highlights

- Fully custom WordPress block theme—no purchased theme or page builder.
- WooCommerce products, categories, stock, SKUs, reviews and future order support.
- Catalogue mode with product-aware WhatsApp, telephone or Contact-page enquiries.
- Responsive, low-bandwidth design using local/system fonts and optimized images.
- Search metadata, local-business structured data and optional Google Analytics 4.
- Reusable client and designer identity management through Configuration123.

## 2. Architecture

| Area | Responsibility |
|---|---|
| `wp-content/themes/enligne237/theme.json` | Design tokens, typography, spacing and global block styles |
| `wp-content/themes/enligne237/templates/` | Full Site Editing page and WooCommerce layouts |
| `wp-content/themes/enligne237/parts/` | Shared header and footer |
| `wp-content/themes/enligne237/blocks/` | Server-rendered product, review and Configuration123 blocks |
| `wp-content/themes/enligne237/inc/` | Theme setup, settings, SEO, reviews and WooCommerce hooks |
| `wp-content/plugins/configuration123/` | Site identity, public-field permissions, shortcodes and structured data |

The theme owns presentation and customer experience. WooCommerce owns commerce data. Configuration123 supplies reusable site, owner and designer information while ensuring that only explicitly selected public fields can render on the frontend.

## 3. Local installation

Requirements: WordPress 6.6+, PHP 8.1+ and WooCommerce. Local by WP Engine is the development environment used for this project, but any standard WordPress installation will work.

1. Place the `enligne237` theme in `wp-content/themes/` and Configuration123 in `wp-content/plugins/`.
2. Activate WooCommerce, Configuration123 and the Enligne 237 theme.
3. Set WordPress permalinks to **Post name**.
4. On a new development installation, optionally create the demonstration pages, articles and products:

   ```bash
   wp eval-file wp-content/themes/enligne237/tools/seed-site.php
   ```

The seed utility is intended for a fresh local installation. Review its sample content before using it on an existing site.

## 4. Managing the storefront

- Use **Products** for names, photographs, prices, stock, categories, quality evidence and warranties.
- Use **Posts** for practical buying advice and search-focused content.
- Use **Configuration123** for the business name, owner, public contact details, location and designer attribution.
- Use **Appearance → Store settings** for catalogue mode and the optional GA4 measurement ID.
- Use **Appearance → Editor** to modify global styles, navigation, templates and reusable patterns.

Public Configuration123 selections automatically feed the announcement bar, Contact page, footer and product enquiry actions. Empty or private fields produce no frontend output.

## 5. Development and deployment

Theme and plugin files can be deployed through Git. WordPress pages, products, Configuration123 values and most settings live in the database and therefore require a database migration, export/import or separate production configuration.

Before deploying, validate PHP, JavaScript, Gutenberg blocks and responsive layouts. Current responsive targets are approximately 390px mobile, 768px tablet and 1280px desktop. Keep production media in WordPress uploads and replace demonstration product imagery with photographs of the actual inventory.

Additional implementation notes are available in [`wp-content/themes/enligne237/docs/DEVELOPER-GUIDE.md`](wp-content/themes/enligne237/docs/DEVELOPER-GUIDE.md).

## 6. Public repository safety and licence

Do **not** publish `wp-config.php`, database exports, `.env` files, Local diagnostic files, cache directories or production uploads. Commit the custom theme and plugin source—or configure a strict root `.gitignore` before publishing this complete WordPress directory.

The custom theme and Configuration123 plugin are licensed under the GNU General Public License v2 or later. WordPress and WooCommerce retain their respective licences and trademarks.
