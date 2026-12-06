<?php

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Hospital code generation must use POST.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = $_POST;
}

function normalizePart($value): string
{
    $text = trim((string)$value);
    $text = preg_replace('/[^A-Za-z0-9]/u', '', $text) ?? '';
    return strtoupper(substr($text, 0, 3));
}

$state = normalizePart($input['state_short_name'] ?? $input['state'] ?? '');
$district = normalizePart($input['district_short_name'] ?? $input['district'] ?? '');
$city = normalizePart(
    $input['city_short_name']
    ?? $input['city']
    ?? $input['taluka_short_name']
    ?? $input['taluka']
    ?? ''
);
$village = normalizePart($input['village_short_name'] ?? $input['village'] ?? '');

if ($state === '' || $district === '' || $city === '' || $village === '') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Select a complete address to generate the hospital code.'
    ]);
    exit;
}

// Example: WAG-HAV-PUN-MH-48271. The numeric suffix distinguishes records
// with the same location abbreviations while keeping the code readable.
$code = sprintf('%s-%s-%s-%s-%05d', $village, $city, $district, $state, random_int(0, 99999));

echo json_encode([
    'success' => true,
    'hospital_code' => $code,
    'hospitalCode' => $code,
    'code' => $code
]);
