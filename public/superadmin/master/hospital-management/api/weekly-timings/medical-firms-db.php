<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

if (!isset($con) || !($con instanceof mysqli)) {
    error_log('Medical firms database connection unavailable.');
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'success' => false,
        'message' => 'Medical firms database connection unavailable.'
    ]);
    exit;
}

$firmCon = $con;