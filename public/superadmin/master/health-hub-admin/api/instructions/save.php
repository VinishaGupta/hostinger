<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['success'=>false,'message'=>'POST required']); exit; }
session_start();
try {
    if (empty($_SESSION['healthHubApprovedUser']['personal_email'])) throw new RuntimeException('Not logged in',401);
    require_once dirname(__DIR__) . '/db.php';
    $email = trim((string)$_SESSION['healthHubApprovedUser']['personal_email']);
    $stmt=$con->prepare('SELECT registration_number FROM medical_firm_registrations WHERE email=? LIMIT 1');
    $stmt->bind_param('s',$email); $stmt->execute(); $stmt->bind_result($registrationNumber);
    if (!$stmt->fetch()) throw new RuntimeException('Hospital registration not found',404);
    $stmt->close();
    $data=json_decode(file_get_contents('php://input'),true);
    if (!is_array($data)) throw new RuntimeException('Invalid JSON payload',400);
    $instructions=[];
    foreach (['english','hindi','regional'] as $language) {
        if (!isset($data[$language]) || !is_string($data[$language])) throw new RuntimeException('Missing or invalid '.$language,400);
        $instructions[$language]=$data[$language];
    }
    if (!array_filter($instructions,fn($v)=>trim(strip_tags($v))!=='')) throw new RuntimeException('Enter at least one instruction',400);
    $json=json_encode($instructions,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
    $stmt=$con->prepare('INSERT INTO hospital_instructions (registration_number,instructions_json) VALUES (?,?) ON DUPLICATE KEY UPDATE instructions_json=VALUES(instructions_json)');
    $stmt->bind_param('ss',$registrationNumber,$json); $stmt->execute(); $stmt->close();
    echo json_encode(['success'=>true,'message'=>'Instructions saved successfully','registration_number'=>$registrationNumber]);
} catch (Throwable $e) {
    $code=($e instanceof RuntimeException && in_array($e->getCode(),[400,401,404],true))?$e->getCode():500;
    http_response_code($code);
    error_log('Instruction save error: '.$e->getMessage());
    echo json_encode(['success'=>false,'message'=>$code===500?'Server error saving instructions':$e->getMessage()]);
}
