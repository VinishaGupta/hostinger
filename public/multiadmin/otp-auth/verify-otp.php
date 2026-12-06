<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    multiadmin_json(405, ['status' => false, 'message' => 'Invalid request method.']);
}

$otp = trim((string)($_POST['otp'] ?? ''));
if (!preg_match('/^\d{6}$/', $otp)) {
    multiadmin_json(400, ['status' => false, 'message' => 'Enter the six-digit OTP.']);
}

$hash = (string)($_SESSION['ma_otp_hash'] ?? '');
$created = (int)($_SESSION['ma_otp_created'] ?? 0);
$attempts = (int)($_SESSION['ma_otp_attempts'] ?? 0);

if ($hash === '' || $created <= 0 || (time() - $created) > MULTIADMIN_OTP_TTL) {
    unset($_SESSION['ma_otp_hash'], $_SESSION['ma_otp_created'], $_SESSION['ma_otp_attempts'], $_SESSION['ma_otp_pending']);
    multiadmin_json(400, ['status' => false, 'message' => 'OTP expired or not found. Please request a new OTP.']);
}

if ($attempts >= MULTIADMIN_OTP_MAX_ATTEMPTS) {
    unset($_SESSION['ma_otp_hash'], $_SESSION['ma_otp_created'], $_SESSION['ma_otp_attempts'], $_SESSION['ma_otp_pending']);
    multiadmin_json(429, ['status' => false, 'message' => 'Too many incorrect attempts. Request a new OTP.']);
}

if (!password_verify($otp, $hash)) {
    $_SESSION['ma_otp_attempts'] = $attempts + 1;
    $remaining = MULTIADMIN_OTP_MAX_ATTEMPTS - ($attempts + 1);
    multiadmin_json(400, ['status' => false, 'message' => "Incorrect OTP. "]);
    // {$remaining} attempt(s) remaining.
}

session_regenerate_id(true);
unset($_SESSION['ma_otp_hash'], $_SESSION['ma_otp_created'], $_SESSION['ma_otp_attempts'], $_SESSION['ma_otp_pending']);
$_SESSION['ma_authenticated'] = true;
$_SESSION['ma_admin_email'] = MULTIADMIN_OTP_EMAIL;
$_SESSION['ma_last_activity'] = time();

multiadmin_json(200, [
    'status' => true,
    'message' => 'OTP verified successfully.',
    'redirect' => 'dashboard.php'
]);
