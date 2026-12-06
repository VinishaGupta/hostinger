<?php

header('Content-Type: application/json; charset=UTF-8');

$url = 'https://livtara.in/api/profile/get_requests.php';
$body = false;

if (function_exists('curl_init')) {
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_HTTPHEADER => ['Accept: application/json']
    ]);
    $body = curl_exec($curl);
    $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
} else {
    $body = @file_get_contents($url);
    $status = $body === false ? 502 : 200;
}

$decoded = is_string($body) ? json_decode($body, true) : null;
if (!is_array($decoded)) {
    http_response_code(502);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to connect to the profile service.'
    ]);
    exit;
}

http_response_code($status >= 200 && $status < 300 ? 200 : $status);
echo json_encode($decoded);
