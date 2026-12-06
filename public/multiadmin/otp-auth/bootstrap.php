<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    ini_set('session.cookie_secure', $isHttps ? '1' : '0');
    session_start();
}

function multiadmin_json(int $statusCode, array $payload): never {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

function multiadmin_clear_auth(): void {
    foreach ([
        'ma_otp_hash', 'ma_otp_created', 'ma_otp_attempts', 'ma_otp_sent',
        'ma_otp_pending', 'ma_authenticated', 'ma_admin_email', 'ma_last_activity',
        'ma_csrf'
    ] as $key) {
        unset($_SESSION[$key]);
    }
}

function multiadmin_is_authenticated(bool $touch = true): bool {
    if (empty($_SESSION['ma_authenticated'])) {
        return false;
    }
    $last = (int)($_SESSION['ma_last_activity'] ?? 0);
    if ($last <= 0 || (time() - $last) >= MULTIADMIN_IDLE_TIMEOUT) {
        multiadmin_clear_auth();
        return false;
    }
    if ($touch) {
        $_SESSION['ma_last_activity'] = time();
    }
    return true;
}

function multiadmin_require_auth(): void {
    if (!multiadmin_is_authenticated()) {
        header('Location: /multiadmin/otp-auth/login.php');
        exit;
    }
}