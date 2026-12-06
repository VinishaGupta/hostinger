<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

// Clear only this dashboard's authentication keys.
// Do not destroy the whole PHP session, because other parts of the site
// may use the same session for unrelated login state.
index_auth_clear();

$loginUrl = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/\\') . '/login.php';
header('Location: ' . $loginUrl . '?logged_out=1');
exit;
