# Windows Report WordPress Theme (`kdencetheme`)

A WordPress theme recreation of the Windows Report homepage, built with **Bootstrap 5.3.3** from [twbs/bootstrap](https://github.com/twbs/bootstrap).

## Features

- **Header**: hamburger offcanvas menu (Bootstrap Offcanvas), custom Windows Report wordmark, search collapse panel, and dark-mode toggle.
- **Hero grid**: 16:9 lead feature story with category badge, bold headline and date, plus a sidebar with a "Subscribe on YouTube" button, YouTube retired badge and four related article links; spaced below the header over a soft mint/lavender gradient.
- **Subscribe & Google News bar**: newsletter form (configurable provider URL or built-in AJAX endpoint), privacy consent checkbox, and Google News follow buttons.
- **"Latest Tutorials" feed**: responsive three-column Bootstrap card grid with 16:9 thumbnails, 2-line bold titles, dates, and AJAX "Load more" pagination.
- **Footer**: brand column with social links, four link columns backed by WordPress nav menus (with sensible defaults), and copyright bar.
- **Single post layout**: 1024px content width with a full-width category/headline/byline header, then a two-column Bootstrap row with the featured image + article body on the left and a sidebar on the right containing a search box, "LATEST NEWS" with Google News favorite button, and a widgetizable advertisement (default Opera promo, toggleable in the Customizer). An 8-card, 4-column borderless "Discover more" grid appears after the comments section.
- **WordPress ready**: custom logo, customizer options, featured images (`kdence-hero`, `kdence-hero-side`, `kdence-card`, `kdence-tutorial`), single/post/archive/search/404 templates, Translation-ready, and a one-click demo content importer.
- **Bootstrap Icons**: every UI icon (menu, search, dark mode, envelope, Google, social, chevrons) uses the Bootstrap Icons webfont (`bi bi-*`) from [icons.getbootstrap.com](https://icons.getbootstrap.com/icons/fonts/), bundled in `assets/vendor/bootstrap-icons/`.
- **Zero external runtime dependencies**: Bootstrap CSS/JS, Bootstrap Icons, and Inter webfonts are bundled locally in `assets/`.

## Installation

1. Upload `kdencetheme.zip` via **Appearance → Themes → Add New → Upload Theme**, or copy this folder into `wp-content/themes/kdencetheme/`.
2. Activate **Windows Report** in WordPress.
3. *(Optional)* Go to **Appearance → Demo Content → Import Demo Content** to create the 13 sample articles with their featured images, so a fresh site matches the reference screenshot exactly. Without importing, the homepage renders the bundled demo layout until you publish your first post.
4. Customize via **Appearance → Customize → Windows Report Options** (newsletter URL, Google News URL, footer text, social links, initial article count) and assign menus under **Appearance → Menus**.

## Bootstrap integration

Bootstrap 5.3.3 dist files are vendored in `assets/vendor/bootstrap/`:

- `bootstrap.min.css` — loaded as the `bootstrap` stylesheet dependency of `assets/css/theme.css`.
- `bootstrap.bundle.min.js` — loaded in the footer (provides Offcanvas, Collapse, etc.).
- `../bootstrap-icons/bootstrap-icons.min.css` + `fonts/` — Bootstrap Icons 1.13.2 webfont, enqueued as `bootstrap-icons`.

The theme uses Bootstrap's grid (`container`, `row`, `col-sm-6`, `offcanvas`, `collapse`, `list-unstyled`) and custom CSS in `assets/css/theme.css` for pixel-level fidelity to the Windows Report design. To update Bootstrap, replace the two dist files and update `KDENCE_BOOTSTRAP_VERSION` in `functions.php`.

## Static preview

Open `preview/index.html` (or serve the repository root with `python3 -m http.server`) to view a static HTML preview of the homepage that mirrors `front-page.php` and uses the bundled demo images.

## License

Theme code: GPL-2.0-or-later. Bootstrap: MIT (see `assets/vendor/bootstrap/LICENSE`). Inter font: SIL Open Font License.
