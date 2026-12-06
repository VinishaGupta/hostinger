<?php

header('Content-Type: application/json; charset=utf-8');

session_start();
require_once __DIR__ . '/active-session.php';

$request = json_decode(file_get_contents('php://input'), true);
$loginInstanceId = trim((string)($request['loginInstanceId'] ?? ''));
$sessionLoginInstanceId = (string)($_SESSION['healthHubLoginInstanceId'] ?? '');

if ($loginInstanceId === '' || !hash_equals($sessionLoginInstanceId, $loginInstanceId)) {
    http_response_code(409);
    echo json_encode([
        'success' => false,
        'message' => 'This login belongs to another page.'
    ]);
    exit;
}

$user = $_SESSION['healthHubApprovedUser'] ?? null;

if (is_array($user) && !empty($user['username'])) {
    try {
        releaseActiveSession((string)$user['username'], session_id(), $loginInstanceId);
    } catch (RuntimeException $exception) {
        // Continue clearing the browser session even if the registry is unavailable.
    }
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

echo json_encode(['success' => true]);