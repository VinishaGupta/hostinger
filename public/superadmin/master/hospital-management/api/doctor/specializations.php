
<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

mysqli_report(MYSQLI_REPORT_OFF);

/*
|--------------------------------------------------------------------------
| JSON RESPONSE
|--------------------------------------------------------------------------
*/

function sendResponse($success, $message, $data = [], $statusCode = 200)
{
    http_response_code($statusCode);

    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

/*
|--------------------------------------------------------------------------
| 1. CHECK DOCTOR SESSION
|--------------------------------------------------------------------------
*/

if (
    empty($_SESSION['doctorLogin']['user_id']) ||
    empty($_SESSION['doctorLogin']['user_id2'])
) {
    sendResponse(false, 'Doctor session expired. Please login again.', [], 401);
}

$doctorId = (int) $_SESSION['doctorLogin']['user_id'];

$professionUserId = (string) $_SESSION['doctorLogin']['user_id2'];

/*
|--------------------------------------------------------------------------
| 2. DATABASE CONNECTIONS
|--------------------------------------------------------------------------
|
| MultiDigiBooks:
|   user_professions
|   Connection: $authCon
|
| Hospital Management:
|   doctor_specialization_details
|   Connection: $scheduleCon
|
*/

// MultiDigiBooks database connection
require_once __DIR__ . '/../../../api/auth-db.php';

// Hospital Management database connection
require_once __DIR__ . '/../weekly-timings/weekly-timings-db.php';

if (!isset($authCon) || !$authCon) {
    sendResponse(false, 'MultiDigiBooks database connection failed.', [], 500);
}

if (!isset($scheduleCon) || !$scheduleCon) {
    sendResponse(false, 'Hospital Management database connection failed.', [], 500);
}

mysqli_set_charset($authCon, 'utf8mb4');
mysqli_set_charset($scheduleCon, 'utf8mb4');

/*
|--------------------------------------------------------------------------
| 3. FETCH PROFESSIONS FROM MULTIDIGIBOOKS
|--------------------------------------------------------------------------
*/

function fetchEnglishSpecializations($authCon, $professionUserId)
{
    $sql = "
        SELECT professions
        FROM user_professions
        WHERE user_id = ?
        ORDER BY id DESC
        LIMIT 1
    ";

    $stmt = mysqli_prepare($authCon, $sql);

    if (!$stmt) {
        sendResponse(
            false,
            'MultiDigiBooks professions query failed: ' .
            mysqli_error($authCon),
            [],
            500
        );
    }

    mysqli_stmt_bind_param($stmt, 's', $professionUserId);

    if (!mysqli_stmt_execute($stmt)) {
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);

        sendResponse(
            false,
            'Unable to fetch MultiDigiBooks professions: ' . $error,
            [],
            500
        );
    }

    mysqli_stmt_bind_result($stmt, $professionsJson);

    $hasRow = mysqli_stmt_fetch($stmt);

    mysqli_stmt_close($stmt);

    if (!$hasRow || empty($professionsJson)) {
        return [];
    }

    $professions = json_decode($professionsJson, true);

    if (!is_array($professions)) {
        sendResponse(
            false,
            'Invalid professions JSON in MultiDigiBooks.',
            [],
            500
        );
    }

    $specializations = [];
    $seen = [];

    foreach ($professions as $profession) {

        if (!is_array($profession)) {
            continue;
        }

        $mainCategory = strtolower(
            trim($profession['main_category'] ?? '')
        );

        // Only medical specializations
        if ($mainCategory !== 'medical') {
            continue;
        }

        $name = trim($profession['specialist'] ?? '');

        // Fallback if specialist is empty
        if ($name === '') {
            $name = trim($profession['profession'] ?? '');
        }

        if ($name === '') {
            continue;
        }

        $uniqueKey = mb_strtolower($name, 'UTF-8');

        // Avoid duplicate specialization names
        if (isset($seen[$uniqueKey])) {
            continue;
        }

        $seen[$uniqueKey] = true;

        $specializations[] = [
            'specialization_id' => md5($uniqueKey),
            'specialization_name' => $name,
            'hindi_name' => '',
            'regional_name' => ''
        ];

        // Maximum 10 specializations supported by the table
        if (count($specializations) >= 10) {
            break;
        }
    }

    return $specializations;
}

/*
|--------------------------------------------------------------------------
| FETCH ENGLISH SPECIALIZATIONS
|--------------------------------------------------------------------------
*/

$specializations = fetchEnglishSpecializations(
    $authCon,
    $professionUserId
);

/*
|--------------------------------------------------------------------------
| 4. GET SAVED DATA FROM HOSPITAL MANAGEMENT
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $sql = "
        SELECT *
        FROM doctor_specialization_details
        WHERE doctor_id = ?
        LIMIT 1
    ";

    $stmt = mysqli_prepare($scheduleCon, $sql);

    if (!$stmt) {
        sendResponse(
            false,
            'Hospital Management SELECT query failed: ' .
            mysqli_error($scheduleCon),
            [],
            500
        );
    }

    mysqli_stmt_bind_param($stmt, 'i', $doctorId);

    if (!mysqli_stmt_execute($stmt)) {
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);

        sendResponse(
            false,
            'Unable to load saved specialization details: ' . $error,
            [],
            500
        );
    }

    $result = mysqli_stmt_get_result($stmt);

    if ($result === false) {
        mysqli_stmt_close($stmt);

        sendResponse(
            false,
            'Unable to read saved specialization details.',
            [],
            500
        );
    }

    $savedData = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    /*
    | Attach saved Hindi and Regional names
    | to the corresponding English specialization.
    */

    foreach ($specializations as $index => &$specialization) {

        $number = $index + 1;

        if ($savedData) {

            $specialization['hindi_name'] =
                $savedData["specialization_{$number}_hindi"] ?? '';

            $specialization['regional_name'] =
                $savedData["specialization_{$number}_regional"] ?? '';
        }
    }

    unset($specialization);

    /*
    | Fetch five descriptions
    */

    $descriptions = [];

    for ($i = 1; $i <= 5; $i++) {

        $descriptions[] = $savedData
            ? ($savedData["description_{$i}"] ?? '')
            : '';
    }

    sendResponse(
        true,
        'Specializations fetched successfully.',
        [
            'doctor_id' => $doctorId,
            'profession_user_id' => $professionUserId,
            'specializations' => $specializations,
            'descriptions' => $descriptions
        ]
    );
}

/*
|--------------------------------------------------------------------------
| 5. POST: SAVE SPECIALIZATION DETAILS
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $rawInput = file_get_contents('php://input');

    $input = json_decode($rawInput, true);

    if (!is_array($input)) {
        sendResponse(false, 'Invalid JSON request.', [], 400);
    }

    $submittedSpecializations = $input['specializations'] ?? [];

    $submittedDescriptions = $input['descriptions'] ?? [];

    if (
        !is_array($submittedSpecializations) ||
        !is_array($submittedDescriptions)
    ) {
        sendResponse(
            false,
            'Invalid specialization or description data.',
            [],
            400
        );
    }

    if (count($submittedDescriptions) > 5) {
        sendResponse(
            false,
            'Maximum five descriptions are allowed.',
            [],
            400
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATE SPECIALIZATION IDS
    |--------------------------------------------------------------------------
    |
    | Accept only specializations fetched from MultiDigiBooks
    | for the currently logged-in doctor.
    |
    */

    $allowedSpecializations = [];

    foreach ($specializations as $specialization) {

        $allowedSpecializations[
            $specialization['specialization_id']
        ] = $specialization['specialization_name'];
    }

    $submittedMap = [];

    foreach ($submittedSpecializations as $item) {

        if (!is_array($item)) {
            continue;
        }

        $specializationId = trim(
            (string) ($item['specialization_id'] ?? '')
        );

        if (
            $specializationId === '' ||
            !isset($allowedSpecializations[$specializationId])
        ) {
            continue;
        }

        $submittedMap[$specializationId] = [

            'hindi' => mb_substr(
                trim((string) ($item['hindi_name'] ?? '')),
                0,
                100,
                'UTF-8'
            ),

            'regional' => mb_substr(
                trim((string) ($item['regional_name'] ?? '')),
                0,
                100,
                'UTF-8'
            )
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | BUILD ONE DATABASE ROW PER DOCTOR
    |--------------------------------------------------------------------------
    |
    | 10 English names
    | 10 Hindi names
    | 10 Regional names
    | 5 descriptions
    |
    */

    $columns = ['doctor_id'];

    $values = [$doctorId];

    $types = 'i';

    for ($i = 1; $i <= 10; $i++) {

        $specialization = $specializations[$i - 1] ?? null;

        $englishName = $specialization
            ? $specialization['specialization_name']
            : '';

        $specializationId = $specialization
            ? $specialization['specialization_id']
            : '';

        $translation = $submittedMap[$specializationId] ?? [
            'hindi' => '',
            'regional' => ''
        ];

        $columns[] = "specialization_{$i}_english";
        $columns[] = "specialization_{$i}_hindi";
        $columns[] = "specialization_{$i}_regional";

        $values[] = $englishName;
        $values[] = $translation['hindi'];
        $values[] = $translation['regional'];

        $types .= 'sss';
    }

    /*
    |--------------------------------------------------------------------------
    | FIVE DESCRIPTIONS
    |--------------------------------------------------------------------------
    */

    for ($i = 1; $i <= 5; $i++) {

        $columns[] = "description_{$i}";

        $description = $submittedDescriptions[$i - 1] ?? '';

        $values[] = mb_substr(
            trim((string) $description),
            0,
            100,
            'UTF-8'
        );

        $types .= 's';
    }

    /*
    |--------------------------------------------------------------------------
    | INSERT OR UPDATE
    |--------------------------------------------------------------------------
    */

    $columnSql = implode(', ', $columns);

    $placeholders = implode(
        ', ',
        array_fill(0, count($columns), '?')
    );

    $updateParts = [];

    foreach (array_slice($columns, 1) as $column) {

        $updateParts[] =
            "{$column} = VALUES({$column})";
    }

    $sql = "
        INSERT INTO doctor_specialization_details
        ({$columnSql})
        VALUES ({$placeholders})
        ON DUPLICATE KEY UPDATE
        " . implode(', ', $updateParts);

    $stmt = mysqli_prepare($scheduleCon, $sql);

    if (!$stmt) {

        sendResponse(
            false,
            'Hospital Management INSERT query failed: ' .
            mysqli_error($scheduleCon),
            [],
            500
        );
    }

    /*
    | Bind all parameters dynamically
    */

    $bindParams = [$types];

    foreach ($values as $key => $value) {
        $bindParams[] = &$values[$key];
    }

    if (!call_user_func_array(
        [$stmt, 'bind_param'],
        $bindParams
    )) {

        $error = mysqli_stmt_error($stmt);

        mysqli_stmt_close($stmt);

        sendResponse(
            false,
            'Unable to bind database parameters: ' . $error,
            [],
            500
        );
    }

    /*
    | Execute save
    */

    if (!mysqli_stmt_execute($stmt)) {

        $error = mysqli_stmt_error($stmt);

        mysqli_stmt_close($stmt);

        sendResponse(
            false,
            'Database save failed: ' . $error,
            [],
            500
        );
    }

    mysqli_stmt_close($stmt);

    sendResponse(
        true,
        'Specialization details saved successfully.',
        [
            'doctor_id' => $doctorId,
            'saved_specializations' => count($specializations),
            'saved_descriptions' => 5
        ]
    );
}

/*
|--------------------------------------------------------------------------
| 6. INVALID REQUEST METHOD
|--------------------------------------------------------------------------
*/

sendResponse(false, 'Method not allowed.', [], 405);
