# CLAUDE.md — Avonix Studio WordPress theme

Guidance for Claude Code (and any contributor) working in this repository.

## What this is

A custom **classic** WordPress theme for **Avonix Studio**, a Shopify design and
development studio run by Krishna Aggarwal (Delhi, India). It is a single-page premium
marketing site, ported from a Figma Make build (React + Tailwind v4 + framer-motion) into
hand-written PHP/CSS/JS with **no build step**. The repo root is the theme directory, so it
can be installed by uploading a zip or by connecting the repo to WordPress (e.g. WP Pusher
or a host git sync).

The original Figma export lives one level up at `../Avonix Studio Site/` and the full brand
brief is at `../Avonix Studio Site/src/imports/pasted_text/avonix-studio-brief.md`. Treat
that brief as the source of truth for copy and visual direction.

## The one rule

The work is the hero, not the chrome. Keep Avonix's own visual system quiet, confident, and
gallery grade so the client storefronts carry the color and energy. Roughly 70% neutrals,
25% ink contrast bands, 5% indigo. Do not let any new element compete with the indigo accent
or the client work.

## Architecture / file map

```
style.css                WP theme header only (real styles in assets/css/theme.css)
functions.php            Setup, asset enqueue, nav menu, requires the inc/ files
front-page.php           The one-page site (assembles template parts)
index.php                Fallback, renders the same layout
header.php / footer.php  Fixed nav + mobile menu / footer
inc/
  data.php               All site copy/data as functions returning arrays (edit here)
  helpers.php            avonix_browser_frame(), avonix_store_mock(), avonix_brand_url()
  contact-form.php       avonix_lead CPT + admin-post handler (wp_mail), avonix_contact_email()
template-parts/          One file per section (hero, logo-wall, shelf, services, process,
                         about, testimonials, cta-band)
assets/css/theme.css     Design tokens + base + every section's CSS
assets/js/main.js        Nav state, reveal IntersectionObserver, stat counters, mobile menu, form UX
```

## Conventions

- **No build step.** Plain CSS and vanilla JS only. Do not introduce npm, Tailwind, Sass, or
  a bundler. Anything committed must run as-is in WordPress.
- **CSS:** all styles live in `assets/css/theme.css`. Classes are prefixed `.avx-`,
  BEM-ish (`.avx-block__element--modifier`). Brand values come from the CSS custom properties
  in `:root` (`--gallery`, `--ink`, `--graphite`, `--indigo`, `--hairline`, plus the three
  font stacks). Never hardcode a hex that has a token.
- **Content:** all copy/data lives in `inc/data.php`. Templates only render; they do not
  contain hardcoded marketing copy beyond labels. Edit content there.
- **PHP:** escape all output (`esc_html`, `esc_attr`, `esc_url`). The only intentionally
  unescaped echoes are the internally-generated frame/mock markup from `inc/helpers.php`
  (flagged with phpcs ignore comments). Wrap user-facing strings in `__()`/`esc_html_e()`
  with the `avonix-studio` text domain.
- **Motion:** restrained and deliberate. Respect `prefers-reduced-motion` — every animation
  must have a reduced-motion off-switch (see the bottom of `theme.css` and the `reduceMotion`
  guard in `main.js`).
- **Accessibility:** visible indigo focus on every interactive element, real labels (visually
  hidden where the design shows placeholders only), keyboard-operable mobile menu.

## Voice (for any copy you write)

Short, confident, direct. Sentence case headlines. **No em dashes and no double hyphens
anywhere.** Banned phrases: elevate your brand, we are passionate about, turn ideas into
reality, take your business to the next level, your one stop shop. Buttons say exactly what
happens (Start a project, Send). Be specific over clever.

## Palette and type (tokens)

- Gallery white `#F4F5F7` (section backgrounds), Ink `#131418` (hero/CTA/footer bands),
  Graphite `#5B5E66` (secondary text), Electric Indigo `#4338FF` (single accent),
  Hairline `#E3E5EA` (dividers/borders), White `#FFFFFF` (cards/frames).
- Display: Clash Display (fallback Bricolage Grotesque). Body: Hanken Grotesk. Mono: Geist
  Mono (eyebrows, labels, metrics, tech tags). Fonts load from Fontshare + Google Fonts via
  `wp_enqueue_style` in `functions.php`.

## Contact form

The "Start a project" form posts to `admin-post.php` (`action=avonix_contact`). The handler
in `inc/contact-form.php` verifies a nonce, checks a honeypot, sanitizes, stores the lead as
a private `avonix_lead` post (visible under Leads in wp-admin), emails it via `wp_mail()`,
then redirects back to `#start` with a status flag. Recipient defaults to the site admin
email; override by defining `AVONIX_CONTACT_EMAIL` in `wp-config.php`. For reliable delivery
on production, pair with an SMTP plugin.

## Local preview (no WordPress install needed)

From the theme directory:

```
npx -y @wp-now/wp-now@latest start
```

This boots WordPress with this theme active. Then in wp-admin set Settings → Reading →
"Your homepage displays → A static page" (any page) so `front-page.php` is used, or just view
the site root (index.php renders the same layout).

To compare against the original design, run the Figma build:
`cd "../Avonix Studio Site" && npm i && npm run dev`.

## Deploy

Repo root is the theme. Install by uploading a zip of this folder under
Appearance → Themes → Add New → Upload, or connect this GitHub repo to WordPress with a
GitHub-to-WordPress tool (e.g. WP Pusher) so pushes deploy automatically.

## Agentic workflow notes

When extending this theme, the relevant Claude Code skills are `frontend-design` (keep it
gallery-grade, avoid generic AI aesthetics), `web-design-guidelines` (accessibility/UX
review), and `web-performance-optimization` (font loading, no render-blocking, light first
paint). Run a `php -l` lint on every changed PHP file before committing.
