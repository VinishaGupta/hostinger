<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/medical-firms-db.php';

function staffJsonResponse($success, $message, $data = [], $status = 200) {
    http_response_code($status);

    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

try {

    if (empty($_SESSION['doctorLogin']['choice_id'])) {
        staffJsonResponse(
            false,
            'Doctor session not found. Please log in again.',
            [],
            401
        );
    }

    $choiceId = (string) $_SESSION['doctorLogin']['choice_id'];

    if (!isset($firmCon) || !($firmCon instanceof mysqli)) {
        throw new Exception('Health Hub Admin database connection unavailable.');
    }

    $sql = "
        SELECT
            mfr.id AS hospital_id,
            mfs.id AS association_id,
            s.id AS staff_id,
            s.choice_id,
            s.full_name,
            s.mobile,
            s.email,
            mfs.category,
            mfs.designation,
            mfs.department

        FROM doctors d

        INNER JOIN medical_firm_doctors mfd
            ON mfd.doctor_id = d.id

        INNER JOIN medical_firm_registrations mfr
            ON mfr.id = mfd.medical_firm_id

        INNER JOIN medical_firm_staff mfs
            ON mfs.medical_firm_id = mfr.id

        INNER JOIN staff s
            ON s.id = mfs.staff_id

        WHERE d.choice_id = ?

        ORDER BY mfr.id, mfs.id DESC
    ";

    $stmt = $firmCon->prepare($sql);

    if (!$stmt) {
        throw new Exception('Unable to prepare staff query.');
    }

    $stmt->bind_param('s', $choiceId);
    $stmt->execute();

    $result = $stmt->get_result();

    $staff = [];

    while ($row = $result->fetch_assoc()) {
        $staff[] = $row;
    }

    $stmt->close();

    staffJsonResponse(
        true,
        'Hospital staff loaded successfully.',
        $staff
    );

} catch (Throwable $e) {

    error_log('Hospital Staff API: ' . $e->getMessage());

    staffJsonResponse(
        false,
        'Unable to load hospital staff.',
        [],
        500
    );
}