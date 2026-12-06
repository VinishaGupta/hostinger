<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Use DELETE to remove a schedule.']);
    exit;
}

$doctor = $_SESSION['doctorLogin'] ?? null;
if (!is_array($doctor) || empty($doctor['user_id']) || empty($doctor['choice_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in again.']);
    exit;
}
$doctorUserId = (int)$doctor['user_id'];
$doctorUserId2 = (string)($doctor['user_id2'] ?? '');
$doctorChoiceId = (string)$doctor['choice_id'];

require_once __DIR__ . '/weekly-timings-db.php';

if (!isset($scheduleCon) || !($scheduleCon instanceof mysqli)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Weekly-timings database connection is unavailable.']);
    exit;
}

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'A valid schedule ID is required.']);
    exit;
}

$stmt = mysqli_prepare($scheduleCon, "
    DELETE FROM doctor_weekly_timings
    WHERE id = ? AND doctor_user_id = ? AND doctor_choice_id = ?
");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to prepare schedule deletion.']);
    exit;
}
mysqli_stmt_bind_param($stmt, 'iis', $id, $doctorUserId, $doctorChoiceId);
$ok = mysqli_stmt_execute($stmt);
$deleted = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

if (!$ok) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to delete schedule.']);
    exit;
}
if ($deleted < 1) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Schedule not found for this doctor.']);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Schedule deleted successfully.']);
