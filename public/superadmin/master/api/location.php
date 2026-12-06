<?php

header('Content-Type: application/json; charset=utf-8');

$type = strtolower(trim((string)($_GET['type'] ?? '')));
$allowedTypes = [
    'state',
    'district',
    'city',
    'village',
    'pincode'
];

if (!in_array($type, $allowedTypes, true)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid location type.'
    ]);
    exit;
}

$remoteBase = 'https://smartjisolutions.smartbulkji.com/smartwebji/api';
$urls = [
    'state' => $remoteBase . '/medico_state.php',
    'district' => $remoteBase . '/medico_district.php?stateid=' . rawurlencode((string)($_GET['stateid'] ?? '')),
    'city' => $remoteBase . '/medico_city.php?districtid=' . rawurlencode((string)($_GET['districtid'] ?? '')),
    'village' => $remoteBase . '/medico_village.php?cityid=' . rawurlencode((string)($_GET['cityid'] ?? '')),
    'pincode' => 'https://smartbulkji.com/api/getallpincode.php?village_short_name=' . rawurlencode((string)($_GET['village_short_name'] ?? ''))
];

$curl = curl_init($urls[$type]);
curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
    CURLOPT_SSLVERSION => CURL_SSLVERSION_TLSv1_2,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 20,
    CURLOPT_HTTPHEADER => ['Accept: application/json'],
    CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120 Safari/537.36'
]);

$body = curl_exec($curl);
$status = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
$error = curl_error($curl);
curl_close($curl);

if ($status === 404) {
    echo json_encode([]);
    exit;
}

if ($body === false || $status < 200 || $status >= 300) {
    http_response_code(502);
    echo json_encode([
        'success' => false,
        'message' => 'Location service is unavailable.',
        'error' => $error
    ]);
    exit;
}

$json = json_decode($body, true);

if ($json === null && trim((string)$body) === '') {
    echo json_encode([]);
    exit;
}

if (!is_array($json)) {
    http_response_code(502);
    echo json_encode([
        'success' => false,
        'message' => 'Location service returned invalid data.'
    ]);
    exit;
}

echo json_encode($json);
       
