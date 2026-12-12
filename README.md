# USCS theme (uscs.info)

WordPress theme for USCS Behavioral Health / Union Counseling. Built on the them.es Bootstrap 5 starter.

## Deploying

Upload the contents of this repo to `wp-content/themes/uscs-site/` on the server, replacing the old files. The `.git` folder, `node_modules/` and the build files (`package.json`, `webpack.config.js`, `gulpfile.js`) don't need to go to the server.

## Where things live

| What | File |
|---|---|
| Office addresses, phones, fax, map links | `inc/locations.php` (one place, used by the homepage, page header and footer) |
| Security hardening | `inc/security.php` |
| Main menu markup | `inc/class-uscs-nav-walker.php` |
| Logo + phone bar on interior pages | `template-parts/brand-bar.php` |
| Footer | `footer.php` |
| Original look (colors, type, bands) | `css/site-styles.css` |
| Header, footer, motion, accessibility | `css/enhancements.css` |
| Scroll effects, sticky header, back-to-top | `js/site.js` |

`css/` and `js/` are plain files: edit them and upload, with no build step. Only `assets/main.scss` and `assets/main.js` need `npm install && npm run build`, which regenerates `assets/dist/`.

## Menus

- **Main Navigation Menu**: the green top bar.
- **Footer Menu** (optional): if assigned under Appearance → Menus, it replaces the built-in "Quick Links" list in the footer.

## Comments

Comments and pingbacks are turned off site-wide. To turn them back on, add this to a small plugin or a child theme:

```php
add_filter( 'uscs_site_disable_comments', '__return_false' );
```

## Hardening the theme does

- Hides the WordPress version (meta tag and core asset URLs)
- Disables XML-RPC and removes the pingback header
- Sends `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` and `Permissions-Policy` headers
- Blocks username discovery (`/?author=1`, REST `/wp/v2/users`, user sitemap) for logged-out visitors
- Generic login error messages
- Adds `rel="noopener"` to links in content that open a new tab
- Escapes all theme output

## Recommended outside the theme

These belong in `wp-config.php`, the server or a plugin:

- `define( 'DISALLOW_FILE_EDIT', true );` in `wp-config.php`, to remove the in-dashboard code editor
- Force HTTPS and add an HSTS header at the server or host level
- Login rate limiting / two-factor auth (e.g. Wordfence, Solid Security, or your host's tools)
- Keep WordPress core and plugins on auto-update; delete unused themes (the default Twenty-* themes and Ipsum)
- Self-host the Roboto font if you want to avoid sending visitor IPs to Google Fonts
