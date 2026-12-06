
<?php

ini_set('display_errors', '0');
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_OFF);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('Access-Control-Allow-Origin: https://superadmin.livtara.in');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

function rightsSaveResponse(int $code, array $payload): void {
    http_response_code($code);
    echo json_encode(
        $payload,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rightsSaveResponse(405, [
        'success' => false,
        'message' => 'POST required'
    ]);
}

session_start();

try {
    if (empty($_SESSION['healthHubApprovedUser']['personal_email'])) {
        rightsSaveResponse(401, [
            'success' => false,
            'message' => 'Not logged in.'
        ]);
    }

    require_once dirname(__DIR__) . '/db.php';

    if (!isset($con) || !($con instanceof mysqli)) {
        rightsSaveResponse(500, [
            'success' => false,
            'message' => 'Database connection failed.'
        ]);
    }

    // Resolve registration number from the logged-in user's email.
    $email = trim(
        (string) $_SESSION['healthHubApprovedUser']['personal_email']
    );

    $stmt = $con->prepare(
        'SELECT registration_number
         FROM medical_firm_registrations
         WHERE email = ?
         LIMIT 1'
    );

    if (!$stmt) {
        rightsSaveResponse(500, [
            'success' => false,
            'message' => 'Could not prepare registration query.'
        ]);
    }

    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->bind_result($registrationNumber);

    if (!$stmt->fetch()) {
        $stmt->close();

        rightsSaveResponse(404, [
            'success' => false,
            'message' => 'Hospital registration not found for this account.'
        ]);
    }

    $stmt->close();

    // Read the three language values from JavaScript.
    $input = json_decode(
        file_get_contents('php://input') ?: '',
        true
    );

    if (!is_array($input)) {
        rightsSaveResponse(400, [
            'success' => false,
            'message' => 'Invalid JSON payload.'
        ]);
    }

    $rights = [];

    foreach (['english', 'hindi', 'regional'] as $language) {
        if (!isset($input[$language]) || !is_string($input[$language])) {
            rightsSaveResponse(400, [
                'success' => false,
                'message' => 'Missing or invalid language: ' . $language
            ]);
        }

        $rights[$language] = $input[$language];
    }

    if (!array_filter($rights, fn($value) => trim(strip_tags($value)) !== '')) {
        rightsSaveResponse(400, [
            'success' => false,
            'message' => 'Enter at least one right before saving.'
        ]);
    }

    $json = json_encode(
        $rights,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_THROW_ON_ERROR
    );

    $stmt = $con->prepare(
        'INSERT INTO hospital_rights_json
            (registration_number, rights_json)
         VALUES (?, ?)
         ON DUPLICATE KEY UPDATE
            rights_json = VALUES(rights_json)'
    );

    if (!$stmt) {
        rightsSaveResponse(500, [
            'success' => false,
            'message' => 'Could not prepare rights save query.'
        ]);
    }

    $stmt->bind_param('ss', $registrationNumber, $json);

    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();

        error_log('Rights save database error: ' . $error);

        rightsSaveResponse(500, [
            'success' => false,
            'message' => 'Failed to save rights.'
        ]);
    }

    $stmt->close();
    $con->close();

    rightsSaveResponse(200, [
        'success' => true,
        'message' => 'Rights saved successfully.',
        'registration_number' => $registrationNumber,
        'data' => $rights
    ]);

} catch (Throwable $e) {
    error_log('Rights save API error: ' . $e->getMessage());

    rightsSaveResponse(500, [
        'success' => false,
        'message' => 'Server error while saving rights.'
    ]);
}
?>
