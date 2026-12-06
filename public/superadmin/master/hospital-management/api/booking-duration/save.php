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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, [
        'success' => false,
        'message' => 'Use POST to save booking duration.'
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

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    respond(400, [
        'success' => false,
        'message' => 'Invalid request data.'
    ]);
}

$type = (string)($input['duration_type'] ?? '');
$customDays = null;

if ($type === 'months') {
    $months = filter_var(
        $input['duration_value'] ?? null,
        FILTER_VALIDATE_INT
    );

    $types = [
        1 => '1_month',
        2 => '2_months',
        3 => '3_months'
    ];

    if (!isset($types[$months])) {
        respond(400, [
            'success' => false,
            'message' => 'Select a valid booking duration.'
        ]);
    }

    $durationType = $types[$months];

} elseif ($type === 'days') {
    $customDays = filter_var(
        $input['duration_value'] ?? null,
        FILTER_VALIDATE_INT
    );

    $today = new DateTimeImmutable('today');
    $maximumDate = $today->modify('+3 months');
    $maximumDays = (int)$today->diff($maximumDate)->days;

    if (
        $customDays === false ||
        $customDays < 1 ||
        $customDays > $maximumDays
    ) {
        respond(400, [
            'success' => false,
            'message' => 'Custom days must be within the next 3 calendar months.'
        ]);
    }

    $durationType = 'custom_days';

} else {
    respond(400, [
        'success' => false,
        'message' => 'Invalid booking duration type.'
    ]);
}

$sql = "
    INSERT INTO booking_duration
        (doctor_choice_id, doctor_user_id2, doctor_user_id,
         duration_type, custom_days, is_active)
    VALUES (?, ?, ?, ?, ?, 1)
    ON DUPLICATE KEY UPDATE
        duration_type = VALUES(duration_type),
        custom_days = VALUES(custom_days),
        is_active = 1,
        updated_at = CURRENT_TIMESTAMP
";

$stmt = mysqli_prepare($scheduleCon, $sql);

if (!$stmt) {
    error_log('Booking duration prepare failed: ' . mysqli_error($scheduleCon));
    respond(500, [
        'success' => false,
        'message' => 'Unable to prepare booking duration.'
    ]);
}

mysqli_stmt_bind_param(
    $stmt,
    'ssisi',
    $doctorChoiceId,
    $doctorUserId2,
    $doctorUserId,
    $durationType,
    $customDays
);

if (!mysqli_stmt_execute($stmt)) {
    error_log('Booking duration save failed: ' . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);

    respond(500, [
        'success' => false,
        'message' => 'Unable to save booking duration.'
    ]);
}

mysqli_stmt_close($stmt);

echo json_encode([
    'success' => true,
    'message' => 'Booking duration saved successfully.',
    'duration_type' => $durationType,
    'custom_days' => $customDays
]);

mysqli_close($scheduleCon);
