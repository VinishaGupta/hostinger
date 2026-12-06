<?php
declare(strict_types=1);
mysqli_report(MYSQLI_REPORT_OFF);
require_once __DIR__ . '/weekly-timings-db.php';
header('Content-Type: application/json; charset=utf-8');
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Use POST to save a schedule.']);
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

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON request.']);
    exit;
}

$firmId = filter_var($input['hospital_id'] ?? null, FILTER_VALIDATE_INT);
$hospitalName = trim((string)($input['hospital_name'] ?? ''));
$bookingMode = (string)($input['opd_booking_mode'] ?? 'timed');
$arrivalMode = (string)($input['patient_arrival_mode'] ?? 'advance');
$opdFrom = trim((string)($input['opd_booking_from'] ?? ''));
$opdTo = trim((string)($input['opd_booking_to'] ?? ''));
$arrivalMinutes = (int)($input['patient_arrival_before_minutes'] ?? 0);
$days = $input['days'] ?? null;
$scheduleId = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);

if (!$firmId || !is_array($days) || count($days) === 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Select a hospital and add at least one day or shift.']);
    exit;
}
if (!in_array($bookingMode, ['timed', '24_hours'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid OPD booking mode.']);
    exit;
}
if (!in_array($arrivalMode, ['advance', 'right_time'], true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid patient arrival mode.']);
    exit;
}
if ($bookingMode === 'timed' && ($opdFrom === '' || $opdTo === '' || $opdFrom >= $opdTo)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Enter valid OPD start and end times.']);
    exit;
}
if ($arrivalMode === 'advance' && ($arrivalMinutes < 1 || $arrivalMinutes > 20)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Arrival minutes must be between 1 and 20.']);
    exit;
}
if ($bookingMode === '24_hours') {
    $opdFrom = '';
    $opdTo = '';
}
if ($arrivalMode === 'right_time') {
    $arrivalMinutes = 0;
}


/*
 * Verify that this hospital is associated with the logged-in doctor.
 * Do not trust the hospital ID or name supplied by the browser.
 */
$firmStmt = mysqli_prepare($con, "
    SELECT DISTINCT TRIM(mfr.firm_name) AS firm_name
    FROM medical_firm_registrations AS mfr
    INNER JOIN medical_firm_doctors AS mfd
        ON mfd.medical_firm_id = mfr.id
    INNER JOIN doctors AS d
        ON d.id = mfd.doctor_id
    WHERE mfr.id = ?
      AND d.choice_id = ?
    LIMIT 1
");

if (!$firmStmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to validate the selected hospital.'
    ]);
    exit;
}

mysqli_stmt_bind_param($firmStmt, 'is', $firmId, $doctorChoiceId);
mysqli_stmt_execute($firmStmt);

$firmResult = mysqli_stmt_get_result($firmStmt);
$firm = mysqli_fetch_assoc($firmResult);

mysqli_stmt_close($firmStmt);

if (!$firm) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'This hospital is not associated with your doctor account.'
    ]);
    exit;
}

$hospitalName = (string)$firm['firm_name'];

$daysJson = json_encode($days, JSON_UNESCAPED_UNICODE);
if ($daysJson === false) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Unable to encode schedule days.']);
    exit;
}

if ($scheduleId && $scheduleId > 0) {
    $sql = "
        UPDATE doctor_weekly_timings
        SET medical_firm_id = ?, hospital_name = ?, opd_booking_from = NULLIF(?, ''),
            opd_booking_to = NULLIF(?, ''), opd_booking_mode = ?, patient_arrival_mode = ?,
            patient_arrival_before_minutes = ?, schedule_json = ?
        WHERE id = ? AND doctor_user_id = ? AND doctor_choice_id = ?
    ";
    $stmt = mysqli_prepare($scheduleCon, $sql);
    if (!$stmt) {
        http_response_code(500);
        error_log('Weekly timings UPDATE prepare failed: ' . mysqli_error($scheduleCon));
        echo json_encode(['success' => false, 'message' => 'Unable to prepare schedule update. Check the table columns in u117643329_hos_management.']);
        exit;
    }
    mysqli_stmt_bind_param(
        $stmt, 'isssssisiis',
        $firmId, $hospitalName, $opdFrom, $opdTo, $bookingMode, $arrivalMode,
        $arrivalMinutes, $daysJson, $scheduleId, $doctorUserId, $doctorChoiceId
    );
    $ok = mysqli_stmt_execute($stmt);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    if (!$ok) {
        http_response_code(500);
        error_log('Weekly timings UPDATE execute failed: ' . mysqli_stmt_error($stmt));
        echo json_encode(['success' => false, 'message' => 'Unable to update schedule.']);
        exit;
    }
    if ($affected === 0) {
        /* It may be unchanged; verify ownership and existence. */
        $check = mysqli_prepare($scheduleCon, "SELECT id FROM doctor_weekly_timings WHERE id = ? AND doctor_user_id = ? AND doctor_choice_id = ? LIMIT 1");
        mysqli_stmt_bind_param($check, 'iis', $scheduleId, $doctorUserId, $doctorChoiceId);
        mysqli_stmt_execute($check);
        $exists = mysqli_stmt_get_result($check)->num_rows > 0;
        mysqli_stmt_close($check);
        if (!$exists) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Schedule not found for this doctor.']);
            exit;
        }
    }
    $savedId = $scheduleId;
} else {
    $sql = "
        INSERT INTO doctor_weekly_timings
        (doctor_user_id, doctor_user_id2, doctor_choice_id, medical_firm_id, hospital_name,
         opd_booking_from, opd_booking_to, opd_booking_mode, patient_arrival_mode,
         patient_arrival_before_minutes, schedule_json)
        VALUES (?, ?, ?, ?, ?, NULLIF(?, ''), NULLIF(?, ''), ?, ?, ?, ?)
    ";
    $stmt = mysqli_prepare($scheduleCon, $sql);
    if (!$stmt) {
        http_response_code(500);
        error_log('Weekly timings INSERT prepare failed: ' . mysqli_error($scheduleCon));
        echo json_encode(['success' => false, 'message' => 'Unable to prepare schedule insert. Check the table columns in u117643329_hos_management.']);
        exit;
    }
    mysqli_stmt_bind_param(
        $stmt, 'ississsssis',
        $doctorUserId, $doctorUserId2, $doctorChoiceId, $firmId, $hospitalName,
        $opdFrom, $opdTo, $bookingMode, $arrivalMode, $arrivalMinutes, $daysJson
    );
    $ok = mysqli_stmt_execute($stmt);
    $savedId = (int)mysqli_insert_id($scheduleCon);
    mysqli_stmt_close($stmt);

    if (!$ok || $savedId <= 0) {
        http_response_code(500);
        error_log('Weekly timings INSERT execute failed: ' . mysqli_error($scheduleCon));
        echo json_encode(['success' => false, 'message' => 'Unable to save schedule.']);
        exit;
    }
}

echo json_encode([
    'success' => true,
    'message' => 'Schedule saved successfully.',
    'id' => $savedId
], JSON_UNESCAPED_UNICODE);
mysqli_close($scheduleCon);
