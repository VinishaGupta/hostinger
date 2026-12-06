<?php

header('Content-Type: application/json; charset=utf-8');

session_start();
require_once __DIR__ . '/active-session.php';

$user = $_SESSION['healthHubApprovedUser'] ?? null;
$loginInstanceId = (string)($_SESSION['healthHubLoginInstanceId'] ?? '');
$requestedLoginInstanceId = trim((string)($_SERVER['HTTP_X_LOGIN_INSTANCE_ID'] ?? ''));

if (!is_array($user) || $loginInstanceId === '' || $requestedLoginInstanceId === ''
    || !hash_equals($loginInstanceId, $requestedLoginInstanceId)
    || !hasActiveSession(
    (string)($user['username'] ?? ''),
    session_id(),
    $loginInstanceId
)) {
    $_SESSION = [];
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'No logged-in user found.'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'email' => (string)($user['personal_email'] ?? ''),
    'password' => (string)($user['password'] ?? ''),
    'user' => $user
]);
