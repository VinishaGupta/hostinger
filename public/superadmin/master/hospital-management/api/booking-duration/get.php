<?php
declare(strict_types=1);

session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../weekly-timings/weekly-timings-db.php';

function respond(int $status, array $data): void {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    respond(405, [
        'success' => false,
        'message' => 'Use GET to retrieve booking duration.'
    ]);
}

$doctor = $_SESSION['doctorLogin'] ?? null;

if (
    !is_array($doctor) ||
    !isset($doctor['user_id'], $doctor['choice_id']) ||
    (int)$doctor['user_id'] <= 0
) {
    respond(401, [
        'success' => false,
        'message' => 'Please log in again.'
    ]);
}

$doctorUserId = (int)$doctor['user_id'];
$doctorUserId2 = (string)($doctor['user_id2'] ?? '');
$doctorChoiceId = (string)$doctor['choice_id'];

$sql = "
    SELECT duration_type, custom_days, is_active
    FROM booking_duration
    WHERE doctor_choice_id = ?
      AND doctor_user_id2 = ?
      AND doctor_user_id = ?
    LIMIT 1
";

$stmt = mysqli_prepare($scheduleCon, $sql);

if (!$stmt) {
    error_log('Booking duration get prepare failed: ' . mysqli_error($scheduleCon));
    respond(500, [
        'success' => false,
        'message' => 'Unable to retrieve booking duration.'
    ]);
}

mysqli_stmt_bind_param(
    $stmt,
    'ssi',
    $doctorChoiceId,
    $doctorUserId2,
    $doctorUserId
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$row) {
    echo json_encode([
        'success' => true,
        'saved' => false,
        'duration_type' => '1_month',
        'custom_days' => null,
        'is_active' => 1
    ]);
} else {
    echo json_encode([
        'success' => true,
        'saved' => true,
        'duration_type' => $row['duration_type'],
        'custom_days' => $row['custom_days'] === null
            ? null
            : (int)$row['custom_days'],
        'is_active' => (int)$row['is_active']
    ]);
}

mysqli_close($scheduleCon);
