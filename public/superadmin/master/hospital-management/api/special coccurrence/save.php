
<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    require_once __DIR__ . '/special-occurrences-db.php';

    if (!isset($specialCon) || !($specialCon instanceof mysqli)) {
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

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $doctor = $_SESSION['doctorLogin'] ?? null;

    if (
    !is_array($doctor) ||
    empty($doctor['user_id']) ||
    empty($doctor['user_id2']) ||
    empty($doctor['choice_id'])
) {
        http_response_code(401);

        echo json_encode([
            'success' => false,
            'message' => 'Please log in again.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid JSON request.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    $hospitalId = filter_var(
        $input['hospital_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $date = trim((string) ($input['date'] ?? ''));
    $time = trim((string) ($input['time'] ?? ''));
    $description = trim((string) ($input['description'] ?? ''));

    if (!$hospitalId || $hospitalId < 1 || $date === '' || $time === '' || $description === '') {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Hospital, date, time and description are required.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $date);
    $dateErrors = DateTime::getLastErrors();

    if (
        !$dateObject ||
        $dateObject->format('Y-m-d') !== $date ||
        ($dateErrors !== false && (
            $dateErrors['warning_count'] > 0 ||
            $dateErrors['error_count'] > 0
        ))
    ) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid occurrence date.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    $timeObject = DateTime::createFromFormat('!H:i', $time);

    if (!$timeObject || $timeObject->format('H:i') !== $time) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Invalid occurrence time.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    require_once __DIR__ . '/medical-firms-db.php';

    if (!isset($firmCon) || !($firmCon instanceof mysqli)) {
        throw new Exception('Medical firms database connection unavailable.');
    }

    $firmId = (int) $hospitalId;

    $firmStmt = mysqli_prepare(
        $firmCon,
        "SELECT firm_name
         FROM medical_firm_registrations
         WHERE id = ?
         LIMIT 1"
    );

    mysqli_stmt_bind_param($firmStmt, 'i', $firmId);
    mysqli_stmt_execute($firmStmt);

    $firmResult = mysqli_stmt_get_result($firmStmt);
    $firmRow = mysqli_fetch_assoc($firmResult);

    mysqli_stmt_close($firmStmt);

    if (!$firmRow) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Selected hospital was not found.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }
$hospitalName = trim((string) $firmRow['firm_name']);
$userId = (int) $doctor['user_id'];
$userId2 = (string) $doctor['user_id2'];
$choiceId = (string) $doctor['choice_id'];
$role = 'doctor';
    $duplicateStmt = mysqli_prepare(
        $specialCon,
        "SELECT id
         FROM special_occurrences
         WHERE hospital_id = ?
           AND occurrence_date = ?
           AND occurrence_time = ?
           AND is_deleted = 0
         LIMIT 1"
    );

    mysqli_stmt_bind_param(
        $duplicateStmt,
        'iss',
        $firmId,
        $date,
        $time
    );

    mysqli_stmt_execute($duplicateStmt);
    $duplicateResult = mysqli_stmt_get_result($duplicateStmt);
    $duplicate = mysqli_fetch_assoc($duplicateResult);

    mysqli_stmt_close($duplicateStmt);

    if ($duplicate) {
        http_response_code(409);

        echo json_encode([
            'success' => false,
            'message' => 'An occurrence already exists for this hospital, date and time.'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

  
$sql = "
    INSERT INTO special_occurrences (
        doctor_user_id,
        doctor_user_id2,
        doctor_choices_id,
        hospital_id,
        hospital_name,
        occurrence_date,
        occurrence_time,
        description,
        created_by_role,
        is_deleted,
        status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 'active')
";

$stmt = mysqli_prepare($specialCon, $sql);

mysqli_stmt_bind_param(
    $stmt,
  'ississsss',
    $userId,
    $userId2,
    $choiceId,
    $firmId,
    $hospitalName,
    $date,
    $time,
    $description,
    $role
);

mysqli_stmt_execute($stmt);
$newId = mysqli_insert_id($specialCon);
mysqli_stmt_close($stmt);


    echo json_encode([
        'success' => true,
        'message' => 'Special occurrence saved successfully.',
        'id' => $newId,
        'hospital_name' => $hospitalName,
        'created_by_choice_id' => $choiceId,
        'created_by_role' => $role
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log('Special Occurrence SAVE API: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to save special occurrence.'
    ], JSON_UNESCAPED_UNICODE);
}
