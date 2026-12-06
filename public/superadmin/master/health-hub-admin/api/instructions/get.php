<?php
ini_set('display_errors','0');
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD']==='OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD']!=='GET') { http_response_code(405); echo json_encode(['success'=>false,'message'=>'GET required']); exit; }
session_start();
try {
    if (empty($_SESSION['healthHubApprovedUser']['personal_email'])) throw new RuntimeException('Not logged in',401);
    require_once dirname(__DIR__) . '/db.php';
    $email=trim((string)$_SESSION['healthHubApprovedUser']['personal_email']);
    $stmt=$con->prepare('SELECT registration_number FROM medical_firm_registrations WHERE email=? LIMIT 1');
    $stmt->bind_param('s',$email); $stmt->execute(); $stmt->bind_result($registrationNumber);
    if (!$stmt->fetch()) throw new RuntimeException('Hospital registration not found',404);
    $stmt->close();
    $stmt=$con->prepare('SELECT instructions_json FROM hospital_instructions WHERE registration_number=? LIMIT 1');
    $stmt->bind_param('s',$registrationNumber); $stmt->execute(); $stmt->bind_result($json);
    $found=$stmt->fetch(); $stmt->close();
    $data=$found?json_decode($json,true,512,JSON_THROW_ON_ERROR):null;
    echo json_encode(['success'=>true,'registration_number'=>$registrationNumber,'data'=>$data],JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $code=($e instanceof RuntimeException && in_array($e->getCode(),[401,404],true))?$e->getCode():500;
    http_response_code($code); error_log('Instruction get error: '.$e->getMessage());
    echo json_encode(['success'=>false,'message'=>$code===500?'Server error loading instructions':$e->getMessage()]);
}
