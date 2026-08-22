# Enligne 237 developer guide

## Architecture: where a change belongs

This is a hybrid WordPress build. PHP owns the page shell and reliable server rendering; React owns the Gutenberg editing experience. It is not a standalone React SPA and it does not require a Node server in production.

| You want to change | Edit here |
|---|---|
| Colors, font sizes, spacing tokens | `wp-content/themes/enligne237/theme.json` |
| Shared header or navigation | `wp-content/themes/enligne237/legacy-block-theme/parts/header.html` |
| Shared footer | `wp-content/themes/enligne237/legacy-block-theme/parts/footer.html` |
| Global/page/template styling | `wp-content/themes/enligne237/assets/css/site.css` |
| Homepage component editor | `wp-content/plugins/enligne237-components/src/<component>/edit.jsx` |
| Component frontend styling | `wp-content/plugins/enligne237-components/src/<component>/style.scss` |
| Dynamic component HTML/data | `wp-content/plugins/enligne237-components/src/<component>/render.php` |
| Homepage default composition | `wp-content/plugins/enligne237-components/patterns/homepage.php` and `src/page-canvas/edit.jsx` |
| Category rail labels, links and images | `wp-content/plugins/enligne237-components/src/category-showcase/render.php` |
| Page/product/archive layout | `wp-content/themes/enligne237/*.php` and `legacy-block-theme/templates/*.html` |
| Product quality fields | `wp-content/plugins/enligne237-components/includes/products.php` |
| Catalogue/contact behavior | `includes/catalog-mode.php`, `includes/helpers.php`, `includes/settings.php` |

The `legacy-block-theme` name means “preserved block markup”, not unused code. Classic PHP templates deliberately render these template and template-part files.

## How React becomes a WordPress block

1. `block.json` declares the component and its saved attributes.
2. `index.js` registers it with `registerBlockType()` and imports `style.scss` plus `editor.scss`.
3. `edit.jsx` is compiled into the React UI loaded by Gutenberg.
4. A static block saves markup from `save.jsx`; a simple dynamic block uses `save: () => null` and renders with `render.php`. A dynamic container such as Page Canvas must still save `<InnerBlocks.Content />` so its nested blocks remain in the page content.
5. `npm run build` compiles source into `build/<block-name>/` and updates `build/blocks-manifest.php`.
6. WordPress registers compiled metadata from `build/`; production never reads JSX directly.

Edit `src/`, not `build/`. Always rebuild after source changes. Commit the rebuilt output because IONOS shared hosting should only run PHP, not the Node development toolchain.

## Add a new component manually

Create `wp-content/plugins/enligne237-components/src/promo-banner/` with these files:

```text
promo-banner/
├── block.json
├── edit.jsx
├── editor.scss
├── index.js
├── style.scss
└── render.php       # only when server data or PHP output is needed
```

Use the closest existing component as a small reference. Give the block a unique name such as `enligne237/promo-banner`, category `enligne237`, API version 3 and text domain `enligne237-components`. In `index.js`, import both styles:

```js
import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit';
import './style.scss';
import './editor.scss';

registerBlockType(metadata.name, {
    ...metadata,
    edit: Edit,
    save: () => null,
});
```

If it is dynamic, add `"render": "file:./render.php"` to `block.json`. Use `get_block_wrapper_attributes()` in the renderer, sanitize attributes before use and escape output for its HTML context.

Run `npm run start`, refresh Gutenberg and insert the block. Page Canvas now permits core and third-party blocks, so a new component does not require an allow-list edit. To include it only on newly generated homepages, add it to `enligne237_get_homepage_content()` and the Page Canvas `template`. Existing pages are database content and will not change automatically; insert the block manually or run a deliberate migration.

## Modify an existing component

1. Locate its folder under `src/`.
2. Add or change attributes in `block.json` with safe defaults.
3. Update `edit.jsx` so Gutenberg can edit those attributes.
4. Update `render.php` (dynamic) or `save.jsx` (static) so the frontend matches.
5. Update SCSS and test keyboard focus plus mobile/tablet behavior.
6. Run both linters and a production build.

Do not rename a published block or remove saved attributes without a Gutenberg deprecation/migration. WordPress stores block names and attributes inside page content.

## Content, source code and deployment

Git moves code only:

- theme/plugin PHP, JSX, CSS, JSON and compiled assets move with Git;
- pages, products, post content, block attributes, settings and users remain in MySQL;
- media normally remains in `wp-content/uploads/`.

For an empty deployed homepage, run:

```bash
wp eval-file wp-content/plugins/enligne237-components/tools/migrate-homepage.php
```

For a fresh installation, the theme seeder creates pages, sample articles, products and the editable homepage:

```bash
wp eval-file wp-content/themes/enligne237/tools/seed-site.php
```

The seeder is idempotent but it updates its starter records. Review it before using it on a site containing real content. Take a database backup before forcing any migration.

## Release and troubleshooting

Run locally:

```bash
cd wp-content/plugins/enligne237-components
npm ci
npm run lint:js
npm run lint:css
npm run build
```

Then verify PHP syntax and test all important routes. If Gutenberg says a block is unavailable, confirm Enligne237 Components is active and that `build/<block>/block.json`, `index.js`, `index.asset.php`, CSS and any `render.php` were committed. If the frontend changed but Gutenberg did not, hard-refresh the editor after rebuilding. If Git updated code but content is unchanged, remember that content is in the database.

Catalogue mode intentionally disables checkout and redirects cart/account flows. When a payment gateway is ready, configure it in WooCommerce first, then disable catalogue mode under **Appearance → Store settings**.
