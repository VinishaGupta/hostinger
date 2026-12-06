<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_OFF);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: https://superadmin.livtara.in');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

function responsibilityResponse(int $code, array $payload): void {
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') responsibilityResponse(405, ['success'=>false,'message'=>'Invalid request method.']);

try {
    require_once __DIR__ . '/../db.php';
    if (!isset($con) || !($con instanceof mysqli)) responsibilityResponse(500, ['success'=>false,'message'=>'Database connection failed.']);
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['healthHubApprovedUser'])) responsibilityResponse(401, ['success'=>false,'message'=>'User is not logged in.']);
    $user = $_SESSION['healthHubApprovedUser'];
    $email = trim((string)($user['personal_email'] ?? ''));
    if ($email === '') responsibilityResponse(400, ['success'=>false,'message'=>'Personal email not found in session.']);

    $stmt = $con->prepare('SELECT registration_number FROM medical_firm_registrations WHERE email = ? LIMIT 1');
    if (!$stmt) responsibilityResponse(500, ['success'=>false,'message'=>'Could not prepare registration query.','error'=>$con->error]);
    $stmt->bind_param('s', $email);
    if (!$stmt->execute()) { $err=$stmt->error; $stmt->close(); responsibilityResponse(500,['success'=>false,'message'=>'Registration query failed.','error'=>$err]); }
    $stmt->bind_result($registrationNumber);
    if (!$stmt->fetch()) { $stmt->close(); responsibilityResponse(404,['success'=>false,'message'=>'Registration number not found for this account.']); }
    $stmt->close();
    $registrationNumber = trim((string)$registrationNumber);
    if ($registrationNumber === '') responsibilityResponse(400,['success'=>false,'message'=>'Registration number is empty.']);

    $input = json_decode(file_get_contents('php://input') ?: '', true);
    if (!is_array($input) || json_last_error() !== JSON_ERROR_NONE) responsibilityResponse(400,['success'=>false,'message'=>'Invalid JSON request body.']);
    $data = [
        'english' => (string)($input['english'] ?? ''),
        'hindi' => (string)($input['hindi'] ?? ''),
        'regional' => (string)($input['regional'] ?? '')
    ];
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) responsibilityResponse(400,['success'=>false,'message'=>'Could not encode responsibilities JSON.']);

    $stmt = $con->prepare('INSERT INTO hospital_responsibilities (registration_number, responsibilities_json) VALUES (?, ?) ON DUPLICATE KEY UPDATE responsibilities_json = VALUES(responsibilities_json), updated_at = CURRENT_TIMESTAMP');
    if (!$stmt) responsibilityResponse(500,['success'=>false,'message'=>'Could not prepare save query.','error'=>$con->error]);
    $stmt->bind_param('ss', $registrationNumber, $json);
    if (!$stmt->execute()) { $err=$stmt->error; $stmt->close(); responsibilityResponse(500,['success'=>false,'message'=>'Failed to save responsibilities.','error'=>$err]); }
    $affected = $stmt->affected_rows;
    $stmt->close();
    $con->close();
    responsibilityResponse(200,['success'=>true,'message'=>'Responsibilities saved successfully.','registration_number'=>$registrationNumber,'affected_rows'=>$affected,'data'=>$data]);
} catch (Throwable $e) {
    error_log('Responsibilities save API error: '.$e->getMessage());
    responsibilityResponse(500,['success'=>false,'message'=>'Server error while saving responsibilities.']);
}
