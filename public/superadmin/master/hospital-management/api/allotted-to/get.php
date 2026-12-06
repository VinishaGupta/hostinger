<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function getResponse($success, $message, $data = [], $status = 200) {
    http_response_code($status);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {

    $doctor = $_SESSION['doctorLogin'] ?? null;

    if (
        !is_array($doctor) ||
        empty($doctor['user_id']) ||
        empty($doctor['choice_id'])
    ) {
        getResponse(false, 'Please log in again.', [], 401);
    }

    $doctorUserId = (int)$doctor['user_id'];
    $doctorUserId2 = (string)($doctor['user_id2'] ?? '');
    $doctorChoiceId = (string)$doctor['choice_id'];

    require_once __DIR__ . '/../weekly-timings/weekly-timings-db.php';

    $stmt = $scheduleCon->prepare("
        SELECT
            medical_firm_id,
            selected_staff
        FROM allotted_to
        WHERE doctor_user_id = ?
          AND doctor_user_id2 = ?
          AND doctor_choice_id = ?
    ");

    $stmt->bind_param(
        'iss',
        $doctorUserId,
        $doctorUserId2,
        $doctorChoiceId
    );

    $stmt->execute();

    $result = $stmt->get_result();

    $data = [];

    while ($row = $result->fetch_assoc()) {

        $selectedStaff = json_decode(
            $row['selected_staff'],
            true
        );

        if (!is_array($selectedStaff)) {
            $selectedStaff = [];
        }

        $data[] = [
            'hospital_id' => (int)$row['medical_firm_id'],
            'selected_staff' => $selectedStaff
        ];
    }

    $stmt->close();

    getResponse(
        true,
        'Saved allotments loaded successfully.',
        $data
    );

} catch (Throwable $e) {

    error_log('Allotted To Get Error: ' . $e->getMessage());

    getResponse(false, 'Unable to fetch saved allotments.', [], 500);
}
