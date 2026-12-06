<?php

/**
 * Database connection for authentication.
 *
 * This database contains:
 * hospital_admin_requests
 *
 * DO NOT use the Health Hub database connection here.
 */

if (
    ($_SERVER['HTTP_HOST'] ?? '') === 'localhost' ||
    ($_SERVER['HTTP_HOST'] ?? '') === '127.0.0.1' ||
    str_starts_with($_SERVER['HTTP_HOST'] ?? '', 'localhost:')
) {

    // =========================
    // LOCAL
    // =========================
    $authHost = "localhost";
    $authUser = "root";
    $authPassword = "";
    $authDatabase = "multidigibooks";

} else {

    // =========================
    // LIVE - HOSTINGER
    // =========================
    $authHost = "localhost";
    $authUser = "u117643329_multidigibooks";
    $authPassword = "Multi#@123!";
    $authDatabase = "u117643329_multidigibooks";
}

$authCon = mysqli_connect(
    $authHost,
    $authUser,
    $authPassword,
    $authDatabase
);

if (!$authCon) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Authentication database connection failed.'
    ]);

    exit;
}

mysqli_set_charset($authCon, "utf8mb4");