<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
multiadmin_clear_auth();
if (session_status() === PHP_SESSION_ACTIVE) {
    session_regenerate_id(true);
}
$loginUrl = 'login.php';
if (isset($_GET['reason']) && $_GET['reason'] === 'timeout') {
    $loginUrl .= '?expired=1';
} else {
    $loginUrl .= '?logged_out=1';
}
header('Location: ' . $loginUrl);
exit;
