<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
session_start();

$doctor = $_SESSION['doctorLogin'] ?? null;
if (!is_array($doctor) || empty($doctor['user_id']) || empty($doctor['choice_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in again.']);
    exit;
}
$doctorUserId = (int)$doctor['user_id'];
$doctorUserId2 = (string)($doctor['user_id2'] ?? '');
$doctorChoiceId = (string)$doctor['choice_id'];

// Connection to medical_firm_registrations (healthhubadmin database).
require_once __DIR__ . '/../db.php';

if (!isset($con) || !($con instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Medical-firm database connection is unavailable.'
    ]);
    exit;
}

// Separate connection to doctor_weekly_timings (hos_management database).
require_once __DIR__ . '/weekly-timings-db.php';

if (!isset($scheduleCon) || !($scheduleCon instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Weekly-timings database connection is unavailable.'
    ]);
    exit;
}

$sql = "
    SELECT id, medical_firm_id, hospital_name, opd_booking_from, opd_booking_to,
           opd_booking_mode, patient_arrival_mode, patient_arrival_before_minutes,
           schedule_json, created_at, updated_at
    FROM doctor_weekly_timings
    WHERE doctor_user_id = ? AND doctor_choice_id = ?
    ORDER BY updated_at DESC, id DESC
";
$stmt = mysqli_prepare($scheduleCon, $sql);
if (!$stmt) {
    http_response_code(500);
    error_log('Weekly timings SELECT prepare failed: ' . mysqli_error($scheduleCon));
    echo json_encode(['success' => false, 'message' => 'Unable to prepare schedules query. Check the table columns in u117643329_hos_management.']);
    exit;
}
mysqli_stmt_bind_param($stmt, 'is', $doctorUserId, $doctorChoiceId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $days = json_decode((string)$row['schedule_json'], true);
    if (!is_array($days)) $days = [];

    $data[] = [
        'id' => (int)$row['id'],
        'hospital_id' => (string)$row['medical_firm_id'],
        'hospital_name' => (string)$row['hospital_name'],
        'opd_booking_from' => (string)($row['opd_booking_from'] ?? ''),
        'opd_booking_to' => (string)($row['opd_booking_to'] ?? ''),
        'opd_booking_mode' => (string)$row['opd_booking_mode'],
        'patient_arrival_mode' => (string)$row['patient_arrival_mode'],
        'patient_arrival_before_minutes' => (int)$row['patient_arrival_before_minutes'],
        'days' => $days,
        'created_at' => $row['created_at'],
        'updated_at' => $row['updated_at']
    ];
}
mysqli_stmt_close($stmt);

echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
mysqli_close($scheduleCon);
