<?php
/*
 * Optional include for each protected PHP page under /multiadmin.
 * Place this immediately after <?php, before any output:
 * require_once __DIR__ . '/otp-auth/auth-check.php';
 *
 * If the page is inside a subfolder, adjust the relative path, for example:
 * require_once dirname(__DIR__) . '/otp-auth/auth-check.php';
 */
require_once __DIR__ . '/bootstrap.php';
multiadmin_require_auth();
