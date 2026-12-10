# Zero-JS Cookie Banner

A server-side cookie consent banner with **0 KB of JavaScript**, built for strict `Content-Security-Policy` headers (no `unsafe-inline` or `unsafe-eval`), privacy compliance, and keyboard accessibility.

## How It Works

1. **Native POST + PRG Flow:** Handles consent submissions via `<form method="post">` and HTTP `303 See Other` redirects without client-side JavaScript.
2. **Hardened Cookie Attributes:** Sets `HttpOnly`, `Secure` (over HTTPS), `SameSite=Lax`, and validates values against an explicit allowlist (`all` | `essential`).
3. **Strict CSP Compatibility:** Avoids inline `<script>` tags, inline `style=""` attributes, and third-party network calls.
4. **Preference Reset:** Includes a reset/settings control so visitors can revoke or change consent anytime.

## Quick Start

1. Load `consent-handler.php` before sending output and call `zj_handle_consent_post()`:

```php
require_once __DIR__ . "/src/php/consent-handler.php";
zj_handle_consent_post();
require_once __DIR__ . "/src/php/banner.php";
```

2. Include `src/css/cookie-banner.css` in `<head>` and call `zj_render_cookie_banner("/cookie-policy")` before `</body>`.
3. Gate optional features on the server using `zj_get_consent() === "all"`.

## License

MIT License. See [LICENSE](LICENSE).

## Author

Created by [Edilson Galeano](https://dieshell.co)
