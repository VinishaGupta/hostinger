
<?php

ini_set('display_errors', '0');
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_OFF);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('Access-Control-Allow-Origin: https://superadmin.livtara.in');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

function rightsGetResponse(int $code, array $payload): void {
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

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    rightsGetResponse(405, [
        'success' => false,
        'message' => 'GET required'
    ]);
}

session_start();

try {
    if (empty($_SESSION['healthHubApprovedUser']['personal_email'])) {
        rightsGetResponse(401, [
            'success' => false,
            'message' => 'Not logged in.'
        ]);
    }

    require_once dirname(__DIR__) . '/db.php';

    if (!isset($con) || !($con instanceof mysqli)) {
        rightsGetResponse(500, [
            'success' => false,
            'message' => 'Database connection failed.'
        ]);
    }

    // Identify the logged-in hospital.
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
        rightsGetResponse(500, [
            'success' => false,
            'message' => 'Could not prepare registration query.'
        ]);
    }

    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->bind_result($registrationNumber);

    if (!$stmt->fetch()) {
        $stmt->close();

        rightsGetResponse(404, [
            'success' => false,
            'message' => 'Hospital registration not found for this account.'
        ]);
    }

    $stmt->close();

    // Load rights for this hospital only.
    $stmt = $con->prepare(
        'SELECT rights_json
         FROM hospital_rights_json
         WHERE registration_number = ?
         LIMIT 1'
    );

    if (!$stmt) {
        rightsGetResponse(500, [
            'success' => false,
            'message' => 'Could not prepare rights query.'
        ]);
    }

    $stmt->bind_param('s', $registrationNumber);
    $stmt->execute();
    $stmt->bind_result($rightsJson);

    if (!$stmt->fetch()) {
        $stmt->close();
        $con->close();

        rightsGetResponse(200, [
            'success' => true,
            'registration_number' => $registrationNumber,
            'data' => null,
            'message' => 'No saved rights found.'
        ]);
    }

    $stmt->close();
    $con->close();

    $rights = json_decode($rightsJson, true);

    if (!is_array($rights)) {
        rightsGetResponse(500, [
            'success' => false,
            'message' => 'Saved rights JSON is invalid.'
        ]);
    }

    rightsGetResponse(200, [
        'success' => true,
        'registration_number' => $registrationNumber,
        'data' => [
            'english' => $rights['english'] ?? '',
            'hindi' => $rights['hindi'] ?? '',
            'regional' => $rights['regional'] ?? ''
        ]
    ]);

} catch (Throwable $e) {
    error_log('Rights get API error: ' . $e->getMessage());

    rightsGetResponse(500, [
        'success' => false,
        'message' => 'Server error while loading rights.'
    ]);
}
?>
