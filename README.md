# Zero-JS Cookie Banner (PHP + HTML + CSS)

A server-side cookie consent banner with **0 KB of JavaScript**, built for strict `Content-Security-Policy` headers (no `unsafe-inline` or `unsafe-eval`), privacy compliance, and keyboard accessibility.

## Features

- **Zero JavaScript:** Handled via native `<form method="post">` submissions and HTTP `303 See Other` redirects (Post/Redirect/Get pattern).
- **Hardened cookie attributes:** Sets `HttpOnly`, `Secure` (over HTTPS), `SameSite=Lax`, and validates values against an explicit allowlist (`all` | `essential`).
- **CSP-friendly:** No inline `<script>` tags, no inline `style=""` attributes, and no third-party network requests.
- **Easy preference changes:** Includes a reset/settings form control so users can revoke or update consent at any time.

## Structure

- `src/php/consent-handler.php` — Handles POST actions and manages the consent cookie
- `src/php/banner.php` — Renders the banner and consent reset form
- `src/css/cookie-banner.css` — Scoped, accessible styles
- `examples/minimal-php/index.php` — Working standalone PHP example

## Quick Start

1. Load `consent-handler.php` before sending output and call `zj_handle_consent_post()`:

    require_once __DIR__ . '/src/php/consent-handler.php';
    zj_handle_consent_post();
    require_once __DIR__ . '/src/php/banner.php';

2. Include `cookie-banner.css` in `<head>` and call `zj_render_cookie_banner('/cookie-policy')` before `</body>`.
3. Gate optional features on the server using `zj_get_consent() === 'all'`.

## License

MIT
