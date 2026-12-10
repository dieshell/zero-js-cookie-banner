<?php
declare(strict_types=1);

const ZJ_CONSENT_COOKIE = 'zj_cookie_consent';
const ZJ_CONSENT_TTL    = 15552000; // 180 days

function zj_get_consent(): ?string
{
    $value = $_COOKIE[ZJ_CONSENT_COOKIE] ?? null;
    if ($value === 'all' || $value === 'essential') {
        return $value;
    }
    return null;
}

function zj_is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
}

function zj_sanitize_redirect(string $target): string
{
    $target = trim($target);
    if ($target === '' || $target[0] !== '/' || str_starts_with($target, '//')) {
        return '/';
    }
    return str_replace(["\r", "\n"], '', $target);
}

function zj_handle_consent_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        return;
    }

    $action = $_POST['zj_consent_action'] ?? null;
    if (!in_array($action, ['all', 'essential', 'reset'], true)) {
        return;
    }

    $secure   = zj_is_https();
    $redirect = zj_sanitize_redirect((string) ($_POST['zj_redirect'] ?? ($_SERVER['REQUEST_URI'] ?? '/')));

    if ($action === 'reset') {
        setcookie(ZJ_CONSENT_COOKIE, '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE[ZJ_CONSENT_COOKIE]);
    } else {
        setcookie(ZJ_CONSENT_COOKIE, $action, [
            'expires'  => time() + ZJ_CONSENT_TTL,
            'path'     => '/',
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $_COOKIE[ZJ_CONSENT_COOKIE] = $action;
    }

    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Location: ' . $redirect, true, 303);
    exit;
}
