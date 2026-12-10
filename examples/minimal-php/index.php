<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/php/consent-handler.php';
zj_handle_consent_post();
require_once __DIR__ . '/../../src/php/banner.php';

$consent = zj_get_consent();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zero-JS Cookie Banner — 2027 Demo</title>
    <link rel="stylesheet" href="../../src/css/cookie-banner.css">
    <style>
        @layer demo-page {
            *, *::before, *::after {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-block-size: 100dvh;
                padding: clamp(1.25rem, 4vw, 3rem) 1rem 8rem;
                background: #0e1013;
                color: #e6eaee;
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                line-height: 1.6;
            }

            .demo-shell {
                inline-size: min(820px, 100%);
                margin-inline: auto;
                padding: clamp(1.25rem, 3vw, 2rem);
                background: #15191d;
                border: 1px solid #262c33;
                border-radius: 12px;
            }

            h1 {
                margin: 0 0 0.75rem;
                font-size: clamp(1.5rem, 3vw, 2.1rem);
                line-height: 1.2;
                text-wrap: balance;
            }

            .demo-status {
                margin: 1rem 0;
                padding: 0.875rem 1rem;
                border-radius: 8px;
                background: #1c2127;
                border: 1px solid #2c343d;
            }

            .demo-note {
                color: #aeb8c2;
                font-size: 0.925rem;
                text-wrap: pretty;
            }
        }
    </style>
</head>
<body>
    <main class="demo-shell">
        <h1>Zero-JS Cookie Banner</h1>
        <p class="demo-note">
            No JavaScript is loaded or executed. Submitting either button sends a native HTTP <code>POST</code>
            request, sets a hardened cookie on the server, and responds with a <code>303 See Other</code>
            redirect back to this page.
        </p>

        <div class="demo-status">
            Current consent state: <strong><?= htmlspecialchars($consent ?? 'unset', ENT_QUOTES, 'UTF-8') ?></strong>
        </div>

        <?php if ($consent === 'all'): ?>
            <p class="demo-note">Optional analytics/features unlocked server-side because consent is <code>all</code>.</p>
        <?php elseif ($consent === 'essential'): ?>
            <p class="demo-note">Only essential cookies are active; optional features remain disabled.</p>
        <?php endif; ?>

        <?php if ($consent !== null): ?>
            <p>
                <?php zj_render_reset_button('Change / reset cookie consent'); ?>
            </p>
        <?php endif; ?>
    </main>

    <?php zj_render_cookie_banner('/cookie-policy'); ?>
</body>
</html>
