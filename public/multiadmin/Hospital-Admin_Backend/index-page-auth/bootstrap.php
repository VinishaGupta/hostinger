<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_secure', (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? '1' : '0');
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

function index_auth_json(int $code, array $data): never {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function index_auth_clear(): void {
    unset(
        $_SESSION['hospital_index_authenticated'],
        $_SESSION['hospital_index_last_activity'],
        $_SESSION['hospital_index_email'],
        $_SESSION['hospital_index_otp_hash'],
        $_SESSION['hospital_index_otp_time'],
        $_SESSION['hospital_index_otp_attempts'],
        $_SESSION['hospital_index_otp_sent_at'],
        $_SESSION['hospital_index_pending']
    );
}

function index_auth_valid(): bool {
    if (empty($_SESSION['hospital_index_authenticated'])) return false;
    $last = (int)($_SESSION['hospital_index_last_activity'] ?? 0);
    if ($last <= 0 || time() - $last >= INDEX_AUTH_IDLE_TIMEOUT) {
        index_auth_clear();
        return false;
    }
    $_SESSION['hospital_index_last_activity'] = time();
    return true;
}
