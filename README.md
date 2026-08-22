# Enligne 237

A custom, inquiry-first WordPress and WooCommerce storefront for durable electronics and imported goods in Cameroon. The site uses a classic PHP theme shell plus React-powered Gutenberg components, so the homepage is visually editable in the normal page editor while products, stock and reviews remain native WooCommerce data.

## 1. What ships

- `enligne237` theme: templates, header/footer, design tokens, global CSS and image assets.
- `enligne237-components` plugin: React editor components, dynamic PHP rendering, WooCommerce/store logic, SEO and catalogue mode.
- WooCommerce: products, categories, stock, SKUs, reviews and the future checkout/payment layer.
- Configuration123: business identity and explicitly selected public owner/contact fields.

Both the theme and component plugin are required. WordPress content and settings live in the database and are not included in a Git pull.

## Brand assets

The code-owned Enligne237 identity lives in `assets/images/brand/`. The header uses the black/brown wordmark, the footer uses the white-on-black version, and `enligne237-icon-512.png` supplies the browser/site icon. `enligne237-social-card.png` is the 1200 × 630 default share image; products, articles and pages with featured images automatically use their own image instead.

Do not upload another logo just to make a deployment work: the shared Site Title blocks are rendered as the bundled wordmark by `functions.php`, so Git carries the same identity to local and live sites.

## 2. Local setup

Requirements: WordPress 6.6+, PHP 8.1+, Node.js 20+ for development, WooCommerce and Configuration123.

```bash
cd wp-content/plugins/enligne237-components
npm install
npm run build
```

Activate WooCommerce, Configuration123, Enligne237 Components and the Enligne 237 theme. Use **Settings → Permalinks → Post name**. On a new site, seed the starter pages, articles and products:

```bash
wp eval-file wp-content/themes/enligne237/tools/seed-site.php
```

If an existing static homepage is empty, create its editable component structure with:

```bash
wp eval-file wp-content/plugins/enligne237-components/tools/migrate-homepage.php
```

The migration preserves non-empty pages unless `force` is passed. Back up the database before forcing it.

## 3. Everyday editing

- **Pages → Accueil** edits the complete homepage composition. Select a component to change its text, imagery and controls in the right sidebar.
- **Products** manages real inventory, images, prices, stock, categories, quality evidence, warranties and reviews.
- **Products → Categories** manages the destinations used by the marketplace category rail. Its curated labels, order and fallback imagery live in `enligne237-components/src/category-showcase/render.php`.
- **Posts** manages buying advice shown by the Article Grid component.
- **Configuration123** manages the business name and public contact/location fields used by the site.
- **Appearance → Store settings** manages catalogue mode and the optional GA4 ID.

Header and footer content are shared globally. Their markup currently lives in `legacy-block-theme/parts/header.html` and `legacy-block-theme/parts/footer.html`; the classic `header.php` and `footer.php` render those files.

## 4. React component development

React source lives in `wp-content/plugins/enligne237-components/src/<block-name>/`. A normal component contains:

- `block.json` — name, attributes, editor/frontend assets and optional PHP renderer.
- `index.js` — registers the block and imports both SCSS files.
- `edit.jsx` — React UI shown in Gutenberg.
- `style.scss` — frontend and editor styles.
- `editor.scss` — editor-only adjustments.
- `render.php` — optional server renderer for products, posts or settings-driven output.

Run the watcher while coding and make a production build before committing:

```bash
cd wp-content/plugins/enligne237-components
npm run start
# In a second terminal when finished:
npm run lint:js
npm run lint:css
npm run build
```

Commit `src/`, `build/`, `package.json` and `package-lock.json`. Never commit `node_modules/`. The server does not need Node when the compiled `build/` directory is deployed. The full component checklist is in [docs/DEVELOPER-GUIDE.md](docs/DEVELOPER-GUIDE.md).

Button roles are centralized in `assets/css/site.css`: `--enligne-action-primary` is yellow, `--enligne-action-secondary` is black and `--enligne-action-tertiary` is white. White tertiary buttons reverse to black with yellow text and border on hover. New call-to-action components should reuse these variables instead of introducing another button color.

## 5. Deployment

Deploy the theme and component plugin as two code units. If each has its own GitHub repository, pull both on IONOS:

```bash
cd ~/clickandbuilds/YourSite/wp-content/themes/enligne237
git pull --ff-only
cd ../../plugins/enligne237-components
git pull --ff-only
```

Then confirm that both are active, clear any host/cache plugin cache, visit **Settings → Permalinks** and click **Save Changes**, and test `/`, `/boutique/` and one `/product/.../` URL. Do not run `npm install` on shared hosting; build locally and push the compiled files.

A Git pull does not move pages, products, media, users, Configuration123 values or WordPress options. Configure those on production or migrate the database/uploads separately. Never publish `wp-config.php`, database exports, `.env` files, logs, Local runtime files or production secrets.

## 6. Release checklist

```bash
cd wp-content/plugins/enligne237-components
npm ci
npm run lint:js
npm run lint:css
npm run build
```

Also lint PHP, confirm every custom block is registered, and visually test approximately 390px mobile, 768px tablet and 1280px desktop. Verify the homepage, catalogue, product reviews, contact actions, search and 404 page. Replace demonstration product data with exact inventory information before public advertising.

Licensed under GPL-2.0-or-later. WordPress and WooCommerce retain their respective licences and trademarks.
