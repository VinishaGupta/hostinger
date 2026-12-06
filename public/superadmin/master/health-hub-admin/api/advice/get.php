
<?php

ini_set('display_errors', '0');
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_OFF);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: https://superadmin.livtara.in');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

function adviceGetResponse(int $code, array $data): void {
    http_response_code($code);
    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    adviceGetResponse(405, [
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
}

try {

    // Use the SAME database connection path as save.php.
    require_once __DIR__ . '/../db.php';

    if (!isset($con) || !($con instanceof mysqli)) {
        adviceGetResponse(500, [
            'success' => false,
            'message' => 'Database connection failed.'
        ]);
    }

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['healthHubApprovedUser'])) {
        adviceGetResponse(401, [
            'success' => false,
            'message' => 'User is not logged in.'
        ]);
    }

    $user = $_SESSION['healthHubApprovedUser'];

    $email = trim(
        (string)($user['personal_email'] ?? '')
    );

    if ($email === '') {
        adviceGetResponse(400, [
            'success' => false,
            'message' => 'Personal email not found in session.'
        ]);
    }

    // Find the logged-in hospital's registration number.
    $stmt = $con->prepare(
        'SELECT registration_number
         FROM medical_firm_registrations
         WHERE email = ?
         LIMIT 1'
    );

    if (!$stmt) {
        adviceGetResponse(500, [
            'success' => false,
            'message' => 'Could not prepare registration query.'
        ]);
    }

    $stmt->bind_param('s', $email);

    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();

        adviceGetResponse(500, [
            'success' => false,
            'message' => 'Registration query failed.',
            'error' => $error
        ]);
    }

    $stmt->bind_result($registrationNumber);

    if (!$stmt->fetch()) {
        $stmt->close();

        adviceGetResponse(404, [
            'success' => false,
            'message' => 'Registration number not found.'
        ]);
    }

    $stmt->close();

    $registrationNumber = trim(
        (string)$registrationNumber
    );

    // Fetch advice saved for this hospital.
    $stmt = $con->prepare(
        'SELECT advice_json
         FROM hospital_advice
         WHERE registration_number = ?
         LIMIT 1'
    );

    if (!$stmt) {
        adviceGetResponse(500, [
            'success' => false,
            'message' => 'Could not prepare advice query.',
            'error' => $con->error
        ]);
    }

    $stmt->bind_param('s', $registrationNumber);

    if (!$stmt->execute()) {
        $error = $stmt->error;
        $stmt->close();

        adviceGetResponse(500, [
            'success' => false,
            'message' => 'Advice query failed.',
            'error' => $error
        ]);
    }

    $stmt->bind_result($adviceJson);

    if (!$stmt->fetch()) {
        $stmt->close();

        adviceGetResponse(200, [
            'success' => true,
            'registration_number' => $registrationNumber,
            'data' => null,
            'message' => 'No saved advice found.'
        ]);
    }

    $stmt->close();

    $advice = json_decode($adviceJson, true);

    if (!is_array($advice)) {
        adviceGetResponse(500, [
            'success' => false,
            'message' => 'Saved advice JSON is invalid.'
        ]);
    }

    $con->close();

    adviceGetResponse(200, [
        'success' => true,
        'registration_number' => $registrationNumber,
        'data' => [
            'english' => $advice['english'] ?? '',
            'hindi' => $advice['hindi'] ?? '',
            'regional' => $advice['regional'] ?? ''
        ]
    ]);

} catch (Throwable $e) {

    error_log('Advice get API error: ' . $e->getMessage());

    adviceGetResponse(500, [
        'success' => false,
        'message' => 'Server error while loading advice.'
    ]);
}
