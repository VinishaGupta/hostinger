<?php
declare(strict_types=1);

ob_start();
error_reporting(0);
ini_set('display_errors', '0');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

function sendJson($status, $payload) {
    if (ob_get_length()) {
        ob_clean();
    }
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJson(405, ['success' => false, 'message' => 'Only GET requests are allowed.']);
}

$choiceId = isset($_GET['choice_id']) ? trim((string) $_GET['choice_id']) : '';
if ($choiceId === '') {
    sendJson(400, ['success' => false, 'message' => 'choice_id is required.']);
}

$dbFile = __DIR__ . '/../../config/db.php';
if (!is_file($dbFile)) {
    error_log('OPD API: Database file not found at ' . $dbFile);
    sendJson(500, ['success' => false, 'message' => 'Database connection file not found. Expected public_html/user/config/db.php']);
}

require_once $dbFile;

if (!isset($scheduleCon) || !$scheduleCon) {
    sendJson(500, ['success' => false, 'message' => 'Database connection unavailable.']);
}

$sql = "
    SELECT
        id,
        doctor_user_id,
        doctor_user_id2,
        doctor_choice_id,
        medical_firm_id,
        hospital_name,
        TIME_FORMAT(opd_booking_from, '%H:%i') AS opd_booking_from,
        TIME_FORMAT(opd_booking_to, '%H:%i') AS opd_booking_to,
        opd_booking_mode,
        patient_arrival_mode,
        patient_arrival_before_minutes,
        schedule_json
    FROM doctor_weekly_timings
    WHERE doctor_choice_id = ?
    ORDER BY id ASC
";

$stmt = mysqli_prepare($scheduleCon, $sql);
if (!$stmt) {
    error_log('OPD API prepare error: ' . mysqli_error($scheduleCon));
    sendJson(500, ['success' => false, 'message' => 'Failed to prepare schedule query.']);
}

mysqli_stmt_bind_param($stmt, 's', $choiceId);
if (!mysqli_stmt_execute($stmt)) {
    error_log('OPD API execute error: ' . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    sendJson(500, ['success' => false, 'message' => 'Failed to execute schedule query.']);
}

mysqli_stmt_bind_result(
    $stmt,
    $id,
    $doctorUserId,
    $doctorUserId2,
    $doctorChoiceId,
    $medicalFirmId,
    $hospitalName,
    $bookingFrom,
    $bookingTo,
    $bookingMode,
    $arrivalMode,
    $arrivalMinutes,
    $scheduleJson
);

$data = [];
while (mysqli_stmt_fetch($stmt)) {
    $decoded = json_decode($scheduleJson, true);
    $data[] = [
        'id' => $id,
        'doctor_user_id' => $doctorUserId,
        'doctor_user_id2' => $doctorUserId2,
        'doctor_choice_id' => $doctorChoiceId,
        'medical_firm_id' => $medicalFirmId,
        'hospital_name' => $hospitalName,
        'opd_booking_from' => $bookingFrom,
        'opd_booking_to' => $bookingTo,
        'opd_booking_mode' => $bookingMode,
        'patient_arrival_mode' => $arrivalMode,
        'patient_arrival_before_minutes' => $arrivalMinutes,
        'schedule_json' => is_array($decoded) ? $decoded : []
    ];
}

mysqli_stmt_close($stmt);
sendJson(200, ['success' => true, 'count' => count($data), 'data' => $data]);
