# FixGeekGuide WordPress Theme (`kdencetheme`)

A fast, responsive WordPress tech news and tutorial theme for **FixGeekGuide.com**, built with **Bootstrap 5.3.3** from [twbs/bootstrap](https://github.com/twbs/bootstrap) and a shared design system defined in `theme.json` and `assets/css/theme.css`.

## Features

- **Branding from Site Identity**: site title, custom logo, site icon, and tagline drive the header, footer, mobile menu, browser title, social-sharing meta, and follow modules. No old-brand hard-coding.
- **Palette with clear roles**: `#00A1F1` accents/icons, `#0078B8` accessible blue buttons and links, `#7CBB00` success, `#FFBB00` highlights (dark text), `#F65314` warnings, plus `#17212B` ink, `#62717F` muted text, `#F5F8FB` surfaces, and `#E2E8EF` borders.
- **Header**: desktop primary navigation plus a Bootstrap Offcanvas menu for secondary links, accessible search collapse panel, and a working dark-mode toggle.
- **Hero grid**: predictable 16:9 lead story with a readable dark gradient overlay, blue YouTube subscribe button, and four compact related stories; the hero posts are excluded from the Latest grid to avoid duplicates in the first view.
- **Subscribe & Google News**: primary email subscribe form with privacy consent and a secondary Google News follow link.
- **"Latest Tutorials" feed**: responsive 3 / 2 / 1-column Bootstrap card grid with 16:9 `object-fit: cover` thumbnails, consistent spacing, AJAX "Load more" with an `aria-live` status region, and a `<noscript>` pagination fallback.
- **Single-post reading layout**: breadcrumbs, category/title, author + verified badge + reading time + publish date + share controls, featured image with caption, automatic table of contents, 17px/1.75 body typography with callouts/code/table styles, a 300px secondary sidebar (search, "LATEST NEWS", labeled ad), author box, "Keep up with [Site Name]" follow box, comments, and an 8-card "Discover more" grid.
- **Accessibility & performance**: skip link, visible `:focus-visible` styles, 44px minimum icon controls, `prefers-reduced-motion` support, explicit image dimensions/aspect ratios, `fetchpriority="high"` on the hero image, and lazy-loaded below-fold images.
- **WordPress ready**: `theme.json` global styles, custom logo, customizer options, widgetized single sidebar, `kdence-hero` / `kdence-tutorial` / `kdence-discover` image sizes, translation-ready, and a one-click demo content importer.
- **Bootstrap Icons**: every UI icon uses the Bootstrap Icons webfont (`bi bi-*`) from [icons.getbootstrap.com](https://icons.getbootstrap.com/icons/fonts/), bundled in `assets/vendor/bootstrap-icons/`.
- **Zero external runtime dependencies**: Bootstrap CSS/JS, Bootstrap Icons, and Inter webfonts are bundled locally in `assets/`.

## Installation

1. Upload `kdencetheme.zip` via **Appearance → Themes → Add New → Upload Theme**, or copy this folder into `wp-content/themes/kdencetheme/`.
2. Activate **FixGeekGuide** in WordPress.
3. Set your site name, tagline, logo, and site icon under **Appearance → Customize → Site Identity**.
4. *(Optional)* Go to **Appearance → Demo Content → Import Demo Content** to seed sample articles and featured images.
5. Customize URLs and article settings under **Appearance → Customize → FixGeekGuide Options** and **Single Post Byline**, and assign menus under **Appearance → Menus**.

## Bootstrap integration

Bootstrap 5.3.3 dist files are vendored in `assets/vendor/bootstrap/`:

- `bootstrap.min.css` — loaded as the `bootstrap` stylesheet dependency of `assets/css/theme.css`.
- `bootstrap.bundle.min.js` — loaded in the footer (provides Offcanvas, Collapse, etc.).
- `../bootstrap-icons/bootstrap-icons.min.css` + `fonts/` — Bootstrap Icons 1.13.2 webfont, enqueued as `bootstrap-icons`.

Shared design tokens live in `theme.json` and `:root` of `assets/css/theme.css`; to update Bootstrap, replace the dist files and update `KDENCE_BOOTSTRAP_VERSION` in `functions.php`.

## Static preview

Open `preview/index.html` (or serve the repository root with `python3 -m http.server`) for a static HTML preview of the homepage.

## License

Theme code: GPL-2.0-or-later. Bootstrap: MIT (see `assets/vendor/bootstrap/LICENSE`). Inter font: SIL Open Font License.
