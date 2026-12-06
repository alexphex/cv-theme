# CV Theme

Custom WordPress block theme for my personal CV / portfolio site. Built with the Block API: `theme.json`, HTML templates, PHP block patterns and one custom dynamic block.

The design was made in Google Stitch and implemented from its exported code.

## Requirements

- WordPress 6.6+ (`theme.json` version 3)
- PHP 8.1+
- Node.js 20+ (only for building the custom block)
- ImageMagick (`convert`), only for the image script
- Plugin: Contact Form 7

## Structure

```
assets/
  fonts/          self-hosted woff2 (Space Grotesk, Instrument Sans, Space Mono)
  images/         portrait + optimized case images (cases/)
  files/          CV (PDF)
assets-src/       source screenshots, not committed
build/            compiled block, committed (the host has no npm)
parts/            header, footer
patterns/         one pattern per page section
scripts/          image optimization script
src/blocks/       custom block source (case-card)
templates/        front-page.html, index.html
functions.php
style.css         custom styles on top of theme.json
theme.json        colors, typography, spacing, radius
```

## How it works

- Design tokens (palette, font sizes, spacing, radius) live in `theme.json`. `style.css` only covers what `theme.json` can't: layout of sections, navigation tweaks, forms.
- The home page is `templates/front-page.html`. It only includes the section patterns in order, so each section is edited in its own file.
- `case-card` is a dynamic block (`src/blocks/case-card`). It renders in PHP, so markup changes don't invalidate saved content. Fields: platform, site label, title, task, built, URL, image.
- Fonts are self-hosted, no external requests.
- Buttons that link to a PDF get a `download` attribute (filter in `functions.php`).
- The contact section outputs Contact Form 7 through `do_shortcode()` in `patterns/contact.php`.

## Local setup

The site runs in DDEV. The theme is a normal folder in `wp-content/themes/cv-theme`.

```bash
npm install
npm run build        # compile the block to build/
npm run start        # watch mode while developing
```

Optional, for local development only: `wp config set WP_DEVELOPMENT_MODE theme` makes WordPress pick up new pattern and template files without cache issues.

## Case images

Put any screenshot (PNG, JPG or WebP) into `assets-src/cases/` and run:

```bash
npm run images
```

Each file is cropped from the top to 1200×750 (16:10), converted to WebP and saved to `assets/images/cases/<name>.webp`. Then set `"image":"<name>"` on the card in `patterns/work.php`. Without an image the card shows a CSS placeholder.

## Content

Content is edited in the pattern files, not in the Site Editor. Saving a template in the Site Editor creates a copy in the database that overrides the file in the theme.

What is stored in the database and has to be set up on each environment:

- Contact Form 7 form titled **Contact** (form and mail templates)
- Static front page (Settings → Reading)
- Site title, tagline, admin email, permalinks (Post name)
- SMTP plugin and reCAPTCHA keys (production)

## Deployment

The theme is deployed with cPanel Git Version Control.

1. Run `npm run build`
2. Commit, including `build/`, and push to `main`
3. In cPanel: Git Version Control → Manage → Pull or Deploy → Update from Remote

Notes:

- Don't edit theme files on the server, it will conflict with the next pull.
- After the first clone the theme folder needs `chmod 755`, otherwise the web server can't serve its files.
- `.git` must stay non-public (mode 700).

## Known gaps

- Case cards have no links yet (demo projects are not published)
- Contact email is temporary