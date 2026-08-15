# Enligne 237 — developer guide

This project is a native WordPress block theme with WooCommerce as its commerce data layer. The theme owns the design and customer experience; WooCommerce owns products, stock, product categories, reviews, and the future order/payment workflow.

## The React-to-WordPress mental model

| React / Next.js idea | WordPress equivalent in this theme |
|---|---|
| Design tokens | `theme.json` |
| Root layout | `templates/*.html` |
| Shared layout component | `parts/header.html` and `parts/footer.html` |
| Reusable composition | `patterns/*.php` |
| Server component | Dynamic blocks in `blocks/*/render.php` |
| Component editor UI | `assets/js/blocks.js` |
| Server hooks / middleware | Files in `inc/` loaded by `functions.php` |
| CMS collection | WooCommerce products or WordPress posts |

## Important files

- `theme.json` defines colors, typography, spacing, shadows, and content widths. Start here when adapting the theme for another client.
- `assets/css/site.css` contains the visual details and responsive behavior that cannot be expressed cleanly through global styles alone.
- `templates/front-page.html` composes the homepage from patterns and dynamic blocks.
- `templates/single-product.html` is the product-detail route.
- `blocks/product-grid/` queries WooCommerce and renders the reusable product cards.
- `blocks/product-summary/` renders the product gallery, quality proof, price, stock, and contact/purchase action.
- `inc/products.php` connects the theme to WooCommerce and adds the quality, warranty, and proof fields to the product editor.
- `inc/settings.php` creates **Appearance → Store settings** for WhatsApp, phone, location, GA4, and catalog mode.
- `inc/seo.php` adds descriptions, social metadata, local-business schema, and optional GA4 loading.
- `tools/seed-site.php` is an idempotent WP-CLI starter-content utility for a new installation.

## Editing the site without code

1. Use **Products → Add product** for inventory. Add the name, real photos, price, SKU, stock, short description, full description, category, quality level, warranty, and concrete proof of quality.
2. Use **Posts → Add post** for buying guides and search-focused content.
3. Use **Appearance → Editor** to change global styles, templates, header/footer, or insert the bundled Enligne 237 patterns.
4. Use **Appearance → Store settings** to enter the real contact details and GA4 measurement ID.

The six starter products deliberately have no invented prices or technical specifications. Their warm studio images are AI-generated, unbranded catalog mockups stored in `assets/images/products/`; replace them with photographs of the exact stock before public launch.

## Mobile and low-bandwidth decisions

- The font stack starts with Roboto and Noto Sans, then falls back to the device system font. Android phones normally use their installed Roboto, so the site makes no external font request.
- Fluid heading sizes are defined in `theme.json`; the main headline ranges from roughly 35px on a 360px phone to 58px on the current desktop layout.
- Product grids use one column at 560px and below, two columns through tablet widths, and three columns on wider layouts.
- Product sources are WebP, and WordPress generates 300px, 480px, 720px, 768px, 1024px, and 1200px derivatives. Keep the `srcset` and `sizes` attributes intact when editing product markup.
- Backdrop blur is disabled below 782px to reduce rendering work on modest devices.
- Current responsive QA targets are 360px, 768px, 1024px, and desktop. Re-test both the homepage and a product page after changing spacing, navigation, or product-card markup.

## Catalog mode now, checkout later

Catalog mode is enabled by default. It does four things:

1. Makes WooCommerce products non-purchasable.
2. Redirects cart, checkout, and account pages back to the shop.
3. Removes WooCommerce’s automatically injected cart/account icons.
4. Shows a product-aware WhatsApp or contact action instead of “Add to cart.”

When a suitable Cameroon mobile-money gateway is chosen, configure the gateway in WooCommerce and then uncheck **Catalog mode**. The existing product, stock, review, and content data will remain intact.

## Reusing the theme for another client

1. Change the theme metadata in `style.css` and the PHP namespace/text domain if this becomes a separately distributed product.
2. Replace the palette and type system in `theme.json`.
3. Replace the brand SVG artwork in `assets/images/` and the product photography in `assets/images/products/`.
4. Adapt the block patterns and default wording.
5. Run the seed utility on a fresh WordPress installation, then replace all sample content.
6. Run PHP CodeSniffer with the WordPress standard and test desktop/mobile before delivery.

## Content plan for search traffic

Create one genuinely useful page per customer question rather than thin posts for every keyword. Strong starting topics include:

- how to choose a power bank in Cameroon;
- laser vs ink printer for a small business;
- how to identify a durable school bag;
- what computer specifications a student actually needs;
- how to avoid fake-capacity USB drives;
- product maintenance in heat, dust, and unstable power conditions.

Each article should link to the relevant product category, answer the question directly, use original photos when possible, and state real availability in Maroua.
