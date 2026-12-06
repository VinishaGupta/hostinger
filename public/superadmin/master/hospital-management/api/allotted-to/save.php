<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function response($success, $message, $status = 200) {
    http_response_code($status);
    echo json_encode([
        'success' => $success,
        'message' => $message
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    response(false, 'Only POST is allowed.', 405);
}

try {

    $doctor = $_SESSION['doctorLogin'] ?? null;

    if (
        !is_array($doctor) ||
        empty($doctor['user_id']) ||
        empty($doctor['choice_id'])
    ) {
        response(false, 'Please log in again.', 401);
    }

    $doctorUserId = (int)$doctor['user_id'];
    $doctorUserId2 = (string)($doctor['user_id2'] ?? '');
    $doctorChoiceId = (string)$doctor['choice_id'];

    // Health Hub Admin database.
    require_once __DIR__ . '/../db.php';

    // Hospital Management database.
    require_once __DIR__ . '/../weekly-timings/weekly-timings-db.php';

    if (
        !isset($con) || !($con instanceof mysqli) ||
        !isset($scheduleCon) || !($scheduleCon instanceof mysqli)
    ) {
        throw new Exception('Database connection unavailable.');
    }

    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        response(false, 'Invalid request data.', 400);
    }

    $hospitalId = filter_var(
        $input['hospital_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $selectedIds = $input['selected_staff'] ?? null;

    if (!$hospitalId || !is_array($selectedIds)) {
        response(false, 'Hospital and staff selection are required.', 422);
    }

    // Verify that this hospital belongs to the logged-in doctor.
    $verify = $con->prepare("
        SELECT mfr.id
        FROM medical_firm_registrations mfr
        INNER JOIN medical_firm_doctors mfd
            ON mfd.medical_firm_id = mfr.id
        INNER JOIN doctors d
            ON d.id = mfd.doctor_id
        WHERE mfr.id = ?
          AND d.choice_id = ?
        LIMIT 1
    ");

    $verify->bind_param('is', $hospitalId, $doctorChoiceId);
    $verify->execute();

    $verified = $verify->get_result()->num_rows > 0;
    $verify->close();

    if (!$verified) {
        response(false, 'Hospital is not associated with this doctor.', 403);
    }

    // Normalize selected Choice IDs.
    $choiceIds = [];

    foreach ($selectedIds as $item) {
        $choiceId = is_array($item)
            ? trim((string)($item['choice_id'] ?? ''))
            : trim((string)$item);

        if ($choiceId !== '') {
            $choiceIds[$choiceId] = true;
        }
    }

    $choiceIds = array_keys($choiceIds);

    // Fetch canonical staff data from Health Hub Admin.
    $staffQuery = $con->prepare("
        SELECT
            s.choice_id,
            s.full_name,
            mfs.category,
            mfs.designation,
            mfs.department,
            s.mobile
        FROM medical_firm_staff mfs
        INNER JOIN staff s
            ON s.id = mfs.staff_id
        WHERE mfs.medical_firm_id = ?
        ORDER BY mfs.id DESC
    ");

    $staffQuery->bind_param('i', $hospitalId);
    $staffQuery->execute();

    $result = $staffQuery->get_result();

    $selectedStaff = [];

    while ($row = $result->fetch_assoc()) {

        if (in_array((string)$row['choice_id'], $choiceIds, true)) {

            $selectedStaff[] = [
                'choice_id' => $row['choice_id'],
                'name' => $row['full_name'],
                'category' => $row['category'],
                'designation' => $row['designation'],
                'department' => $row['department'],
                'mobile' => $row['mobile']
            ];

        }
    }

    $staffQuery->close();

    // Ensure every requested Choice ID belongs to this hospital.
    if (count($selectedStaff) !== count($choiceIds)) {
        response(false, 'One or more selected staff records are invalid.', 422);
    }

    $json = json_encode(
        $selectedStaff,
        JSON_UNESCAPED_UNICODE
    );

    if ($json === false) {
        throw new Exception('Unable to encode staff JSON.');
    }

    // One row per hospital + logged-in doctor.
    // Existing row gets updated automatically.
    $stmt = $scheduleCon->prepare("
        INSERT INTO allotted_to (
            medical_firm_id,
            doctor_user_id,
            doctor_user_id2,
            doctor_choice_id,
            selected_staff
        )
        VALUES (?, ?, ?, ?, ?)

        ON DUPLICATE KEY UPDATE
            selected_staff = VALUES(selected_staff),
            updated_at = CURRENT_TIMESTAMP
    ");

    $stmt->bind_param(
        'iisss',
        $hospitalId,
        $doctorUserId,
        $doctorUserId2,
        $doctorChoiceId,
        $json
    );

    if (!$stmt->execute()) {
        throw new Exception('Database save failed.');
    }

    $stmt->close();

    response(true, 'Staff allotment saved successfully.');

} catch (Throwable $e) {

    error_log('Allotted To Save Error: ' . $e->getMessage());

    response(false, 'Unable to save staff allotment. Check PHP error logs.', 500);
}
