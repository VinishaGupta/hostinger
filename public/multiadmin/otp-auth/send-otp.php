<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    multiadmin_json(405, ['status' => false, 'message' => 'Invalid request method.']);
}

if (
    MULTIADMIN_OTP_EMAIL === 'CHANGE_TO_ADMIN_EMAIL@example.com' ||
    MULTIADMIN_SMTP_USERNAME === 'CHANGE_TO_SENDER_EMAIL@example.com' ||
    MULTIADMIN_SMTP_PASSWORD === 'CHANGE_TO_NEW_SMTP_PASSWORD'
) {
    multiadmin_json(500, ['status' => false, 'message' => 'Complete the email and SMTP settings in otp-auth/config.php.']);
}

$now = time();
$lastSent = (int)($_SESSION['ma_otp_sent'] ?? 0);
if ($lastSent && ($now - $lastSent) < MULTIADMIN_OTP_RESEND_WAIT) {
    $wait = MULTIADMIN_OTP_RESEND_WAIT - ($now - $lastSent);
    multiadmin_json(429, ['status' => false, 'message' => "Please wait {$wait} seconds before requesting another OTP."]);
}

$mailerPath = dirname(__DIR__) . '/PHPMailer/src/';
foreach (['Exception.php', 'PHPMailer.php', 'SMTP.php'] as $file) {
    if (!is_file($mailerPath . $file)) {
        error_log('Multiadmin OTP: PHPMailer missing at ' . $mailerPath . $file);
        multiadmin_json(500, ['status' => false, 'message' => 'PHPMailer was not found. Check that multiadmin/PHPMailer/src/ exists.']);
    }
    require_once $mailerPath . $file;
}

$otp = (string) random_int(100000, 999999);
$mail = new PHPMailer\PHPMailer\PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = MULTIADMIN_SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = MULTIADMIN_SMTP_USERNAME;
    $mail->Password = MULTIADMIN_SMTP_PASSWORD;
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = MULTIADMIN_SMTP_PORT;
    $mail->Timeout = 25;
    $mail->CharSet = 'UTF-8';

    $mail->setFrom(MULTIADMIN_SMTP_FROM_EMAIL, MULTIADMIN_SMTP_FROM_NAME);
    $mail->addAddress(MULTIADMIN_OTP_EMAIL);
    $mail->isHTML(true);
    $mail->Subject = 'Your Multiadmin Login OTP';

    $safeOtp = htmlspecialchars($otp, ENT_QUOTES, 'UTF-8');
    $mail->Body = '<div style="font-family:Arial,sans-serif;max-width:560px;margin:20px auto;padding:28px;border:1px solid #e5e7eb;border-radius:14px"><h2 style="color:#1456a0">Multiadmin Security</h2><p>Use this one-time password to sign in:</p><div style="font-size:34px;font-weight:700;letter-spacing:9px;text-align:center;padding:18px;background:#eef4ff;border-radius:10px">' . $safeOtp . '</div><p>This code expires in 10 minutes. Do not share it with anyone.</p></div>';
    $mail->AltBody = "Your Multiadmin login OTP is {$otp}. It expires in 10 minutes.";
    $mail->send();

    $_SESSION['ma_otp_hash'] = password_hash($otp, PASSWORD_DEFAULT);
    $_SESSION['ma_otp_created'] = $now;
    $_SESSION['ma_otp_attempts'] = 0;
    $_SESSION['ma_otp_sent'] = $now;
    $_SESSION['ma_otp_pending'] = true;

    multiadmin_json(200, ['status' => true, 'message' => 'A six-digit OTP has been sent to the registered administrator email.']);
} catch (Throwable $e) {
    error_log('Multiadmin OTP email error: ' . $e->getMessage());
    multiadmin_json(500, ['status' => false, 'message' => 'Unable to send OTP. Check SMTP settings and the server error log.']);
}
