
<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

echo "<h3>OTP Configuration Test</h3>";

try {
    require_once __DIR__ . '/config.php';

    echo "<p style='color:green'>SUCCESS: config.php loaded.</p>";

    echo "OTP Email: " . htmlspecialchars(MULTIADMIN_OTP_EMAIL);
    echo "<br>SMTP Host: " . htmlspecialchars(MULTIADMIN_SMTP_HOST);
    echo "<br>SMTP Username: " . htmlspecialchars(MULTIADMIN_SMTP_USERNAME);

} catch (Throwable $e) {
    echo "<p style='color:red'>ERROR:</p>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}
