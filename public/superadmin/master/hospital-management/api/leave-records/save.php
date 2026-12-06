<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    require_once __DIR__ . '/db.php';

    if (!isset($con) || !($con instanceof mysqli)) {
        throw new Exception('Database connection unavailable.');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);

        echo json_encode([
            'success' => false,
            'message' => 'Only POST requests are allowed.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        throw new Exception('Invalid JSON request.');
    }

   $hospitalId = (int) ($input['hospital_id'] ?? 0);
    $leaveDate = trim((string) ($input['leave_date'] ?? ''));
    $startDate = trim((string) ($input['start_date'] ?? $leaveDate));
$endDate = trim((string) ($input['end_date'] ?? $leaveDate));
    $reason = trim((string) ($input['reason'] ?? ''));
    $hospitalName = '';
require_once __DIR__ . '/medical-firms-db.php';

if (!isset($firmCon) || !($firmCon instanceof mysqli)) {
    error_log('Leave Records: Medical firms database connection unavailable.');
} else {
    $firmId = (int) $hospitalId;

    $stmtFirm = mysqli_prepare(
        $firmCon,
        "SELECT firm_name
         FROM medical_firm_registrations
         WHERE id = ?
         LIMIT 1"
    );

    mysqli_stmt_bind_param($stmtFirm, 'i', $firmId);
    mysqli_stmt_execute($stmtFirm);

    $firmResult = mysqli_stmt_get_result($stmtFirm);
    $firmRow = mysqli_fetch_assoc($firmResult);

    if ($firmRow) {
        $hospitalName = trim((string) $firmRow['firm_name']);
    } else {
        error_log('Leave Records: Hospital not found for ID: ' . $firmId);
    }

    error_log('Leave Records: Hospital ID = ' . $firmId);
    error_log('Leave Records: Hospital Name = ' . $hospitalName);

    mysqli_stmt_close($stmtFirm);
}

    $slot1 = (int) ($input['slot1_off'] ?? 0);
    $slot2 = (int) ($input['slot2_off'] ?? 0);
    $slot3 = (int) ($input['slot3_off'] ?? 0);
    $slot4 = (int) ($input['slot4_off'] ?? 0);
    $wholeDay = (int) ($input['whole_day_off'] ?? 0);

    // Required field validation
    if ($hospitalId <= 0 || $leaveDate === '' || $reason === '') {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Hospital, leave date and reason are required.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // Validate date
    $date = DateTime::createFromFormat('!Y-m-d', $leaveDate);

    if (!$date || $date->format('Y-m-d') !== $leaveDate) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid leave date.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // Validate slot values
    foreach ([$slot1, $slot2, $slot3, $slot4, $wholeDay] as $value) {
        if (!in_array($value, [0, 1], true)) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Invalid leave slot value.'
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }
    }

    // Do not accept identity fields from the client as trusted identity.
    // Login session mapping must be confirmed before enabling this endpoint.
   if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$doctor = $_SESSION['doctorLogin'] ?? null;

if (
    !is_array($doctor) ||
    empty($doctor['user_id']) ||
    empty($doctor['choice_id'])
) {
    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Please log in again.'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

$doctorUserId = (int) $doctor['user_id'];
$doctorUserId2 = (string) ($doctor['user_id2'] ?? '');
$choiceId = (string) $doctor['choice_id'];
$role = 'doctor';
    $sql = "
    INSERT INTO leave_records (
        hospital_id,
        hospital_name,
        doctor_user_id,
        doctor_user_id2,
        leave_date,
        start_date,
        end_date,
        reason,
        slot1_off,
        slot2_off,
        slot3_off,
        slot4_off,
        whole_day_off,
        doctor_choice_id,
        created_by_role,
        is_deleted,
        status
       
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 'active')
";
    $stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    throw new Exception('Prepare failed: ' . mysqli_error($con));
}
mysqli_stmt_bind_param(
    $stmt,
    'isisssssiiiiiss',
    $hospitalId,
    $hospitalName,
    $doctorUserId,
    $doctorUserId2,
    $leaveDate,
    $startDate,
    $endDate,
    $reason,
    $slot1,
    $slot2,
    $slot3,
    $slot4,
    $wholeDay,
    $choiceId,
    $role
);
    mysqli_stmt_execute($stmt);
    if (mysqli_stmt_affected_rows($stmt) !== 1) {
    throw new Exception('Leave record was not saved.');
}

    echo json_encode([
        'success' => true,
        'message' => 'Leave record saved successfully.',
        'id' => mysqli_insert_id($con)
    ], JSON_UNESCAPED_UNICODE);

    mysqli_stmt_close($stmt);

}  catch (Throwable $e) {
    error_log('Leave Records SAVE API: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}