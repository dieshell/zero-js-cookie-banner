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
    <title>Demo — Zero-JS Cookie Banner</title>
    <link rel="stylesheet" href="../../src/css/cookie-banner.css">
</head>
<body>
    <main>
        <h1>Zero-JS Cookie Banner</h1>
        <p>Current consent state: <strong><?= htmlspecialchars($consent ?? 'unset', ENT_QUOTES, 'UTF-8') ?></strong></p>
        <?php if ($consent !== null): ?>
            <?php zj_render_reset_button(); ?>
        <?php endif; ?>
    </main>

    <?php zj_render_cookie_banner('/cookie-policy'); ?>
</body>
</html>
