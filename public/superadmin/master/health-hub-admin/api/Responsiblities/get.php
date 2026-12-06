<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_OFF);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: https://superadmin.livtara.in');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
function responsibilityGetResponse(int $code, array $payload): void { http_response_code($code); echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'GET') responsibilityGetResponse(405,['success'=>false,'message'=>'Invalid request method.']);
try {
    require_once __DIR__ . '/../db.php';
    if (!isset($con) || !($con instanceof mysqli)) responsibilityGetResponse(500,['success'=>false,'message'=>'Database connection failed.']);
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['healthHubApprovedUser'])) responsibilityGetResponse(401,['success'=>false,'message'=>'User is not logged in.']);
    $user = $_SESSION['healthHubApprovedUser'];
    $email = trim((string)($user['personal_email'] ?? ''));
    if ($email === '') responsibilityGetResponse(400,['success'=>false,'message'=>'Personal email not found in session.']);
    $stmt = $con->prepare('SELECT registration_number FROM medical_firm_registrations WHERE email = ? LIMIT 1');
    if (!$stmt) responsibilityGetResponse(500,['success'=>false,'message'=>'Could not prepare registration query.','error'=>$con->error]);
    $stmt->bind_param('s',$email);
    if (!$stmt->execute()) { $err=$stmt->error; $stmt->close(); responsibilityGetResponse(500,['success'=>false,'message'=>'Registration query failed.','error'=>$err]); }
    $stmt->bind_result($registrationNumber);
    if (!$stmt->fetch()) { $stmt->close(); responsibilityGetResponse(404,['success'=>false,'message'=>'Registration number not found for this account.']); }
    $stmt->close();
    $registrationNumber = trim((string)$registrationNumber);
    $stmt = $con->prepare('SELECT responsibilities_json FROM hospital_responsibilities WHERE registration_number = ? LIMIT 1');
    if (!$stmt) responsibilityGetResponse(500,['success'=>false,'message'=>'Could not prepare responsibilities query.','error'=>$con->error]);
    $stmt->bind_param('s',$registrationNumber);
    if (!$stmt->execute()) { $err=$stmt->error; $stmt->close(); responsibilityGetResponse(500,['success'=>false,'message'=>'Responsibilities query failed.','error'=>$err]); }
    $stmt->bind_result($json);
    if (!$stmt->fetch()) { $stmt->close(); $con->close(); responsibilityGetResponse(200,['success'=>true,'registration_number'=>$registrationNumber,'data'=>null,'message'=>'No saved responsibilities found.']); }
    $stmt->close();
    $data = json_decode($json,true);
    if (!is_array($data)) responsibilityGetResponse(500,['success'=>false,'message'=>'Saved responsibilities JSON is invalid.']);
    $con->close();
    responsibilityGetResponse(200,['success'=>true,'registration_number'=>$registrationNumber,'data'=>['english'=>$data['english']??'','hindi'=>$data['hindi']??'','regional'=>$data['regional']??'']]);
} catch (Throwable $e) { error_log('Responsibilities get API error: '.$e->getMessage()); responsibilityGetResponse(500,['success'=>false,'message'=>'Server error while loading responsibilities.']); }
