# Avonix Studio — WordPress theme

A premium, gallery-grade one-page WordPress theme for **Avonix Studio**, a Shopify design and
development studio. Quiet studio chrome, client work carries the color. Built as a custom
**classic** theme with **no build step** — plain PHP, CSS, and vanilla JS that runs as-is on
any WordPress 6.0+ install running PHP 7.4+.

Ported from the studio's Figma Make design. The work is the hero.

## Sections

Sticky frosted nav → hero with trust strip → marquee logo wall → **The Shelf** (the signature
horizontal showroom of client storefronts in browser frames) → services → numbered process →
about → testimonials → ink call-to-action band with a working contact form → footer.

## Install

**Option A — upload a zip**

1. Zip this folder (the folder that contains `style.css`).
2. WordPress admin → Appearance → Themes → Add New → Upload Theme → choose the zip → Activate.

**Option B — connect this GitHub repo (recommended for ongoing updates)**

Use a GitHub-to-WordPress deployment tool such as [WP Pusher](https://wppusher.com/) and point
it at `Avonix-Studio/avonix-studio`. Pushes to the default branch then deploy automatically.

## After activating

1. Settings → Reading → "Your homepage displays" → **A static page** (pick any page). This
   makes WordPress use `front-page.php`. (Viewing the site root works either way.)
2. Optionally create a **Primary** menu (Appearance → Menus) with anchor links `#work`,
   `#services`, `#process`, `#about`. If you skip this, the theme shows those four by default.
3. Set the contact-form recipient (see below).

## Contact form

The "Start a project" form is self-contained — no plugin required. Submissions are:

- emailed via `wp_mail()` to the studio, and
- stored under **Leads** in wp-admin for a record.

Recipient defaults to your WordPress admin email. To send somewhere else, add this to
`wp-config.php`:

```php
define( 'AVONIX_CONTACT_EMAIL', 'hello@avonix.studio' );
```

For reliable delivery on production hosting, install an SMTP plugin (e.g. WP Mail SMTP). The
form includes a honeypot and a nonce for basic spam and CSRF protection.

## Editing content

All copy and data (services, work, testimonials, process, stats, brands) live in
[`inc/data.php`](inc/data.php) as simple PHP arrays. Edit there — no template changes needed.

## Fonts

Clash Display + Hanken Grotesk (Fontshare) and Geist Mono (Google Fonts) load over CDN with
preconnect hints. To self-host, drop the files in `assets/fonts/`, add `@font-face` rules to
`assets/css/theme.css`, and remove the two `wp_enqueue_style` font calls in `functions.php`.

## Local preview

```
npx -y @wp-now/wp-now@latest start
```

Boots WordPress with this theme active so you can preview without a full install.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
