<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_OFF);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: https://superadmin.livtara.in');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

function adviceResponse(int $code, array $payload): void {
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') adviceResponse(405, ['success'=>false,'message'=>'Invalid request method.']);

try {
    require_once __DIR__ . '/../db.php';
    if (!isset($con) || !($con instanceof mysqli)) adviceResponse(500, ['success'=>false,'message'=>'Database connection failed.']);

    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['healthHubApprovedUser'])) adviceResponse(401, ['success'=>false,'message'=>'User is not logged in.']);
    $user = $_SESSION['healthHubApprovedUser'];
    $email = trim((string)($user['personal_email'] ?? ''));
    if ($email === '') adviceResponse(400, ['success'=>false,'message'=>'Personal email not found in session.']);

    $stmt = $con->prepare('SELECT registration_number FROM medical_firm_registrations WHERE email = ? LIMIT 1');
    if (!$stmt) adviceResponse(500, ['success'=>false,'message'=>'Could not prepare registration query.','error'=>$con->error]);
    $stmt->bind_param('s', $email);
    if (!$stmt->execute()) { $err=$stmt->error; $stmt->close(); adviceResponse(500,['success'=>false,'message'=>'Could not find registration number.','error'=>$err]); }
    $stmt->bind_result($registrationNumber);
    if (!$stmt->fetch()) { $stmt->close(); adviceResponse(404,['success'=>false,'message'=>'Registration number not found for this account.']); }
    $stmt->close();
    $registrationNumber = trim((string)$registrationNumber);
    if ($registrationNumber === '') adviceResponse(400,['success'=>false,'message'=>'Registration number is empty.']);

    $raw = file_get_contents('php://input');
    $input = json_decode($raw ?: '', true);
    if (!is_array($input) || json_last_error() !== JSON_ERROR_NONE) adviceResponse(400,['success'=>false,'message'=>'Invalid JSON request body.']);

    // Store the three language HTML strings together in the JSON column.
    $advice = [
        'english' => (string)($input['english'] ?? ''),
        'hindi' => (string)($input['hindi'] ?? ''),
        'regional' => (string)($input['regional'] ?? '')
    ];
    $json = json_encode($advice, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) adviceResponse(400,['success'=>false,'message'=>'Could not encode advice as JSON.']);

    // One row per registration number. Duplicate registration numbers update the existing row.
    $stmt = $con->prepare('INSERT INTO hospital_advice (registration_number, advice_json) VALUES (?, ?) ON DUPLICATE KEY UPDATE advice_json = VALUES(advice_json), updated_at = CURRENT_TIMESTAMP');
    if (!$stmt) adviceResponse(500,['success'=>false,'message'=>'Could not prepare advice save query.','error'=>$con->error]);
    $stmt->bind_param('ss', $registrationNumber, $json);
    if (!$stmt->execute()) { $err=$stmt->error; $stmt->close(); adviceResponse(500,['success'=>false,'message'=>'Failed to save advice.','error'=>$err]); }
    $affected = $stmt->affected_rows;
    $stmt->close();

    adviceResponse(200,[
        'success'=>true,
        'status'=>'success',
        'message'=>'Hospital advice saved successfully.',
        'registration_number'=>$registrationNumber,
        'affected_rows'=>$affected,
        'data'=>$advice
    ]);
} catch (Throwable $e) {
    adviceResponse(500,['success'=>false,'message'=>'Server error while saving advice.']);
}
