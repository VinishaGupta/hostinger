
<?php

header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');
error_reporting(E_ALL);

session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function sendResponse($success, $message, $data = null, $status = 200)
{
    http_response_code($status);

    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// 1. Verify the logged-in doctor.
$doctor = $_SESSION['doctorLogin'] ?? null;

if (
    !is_array($doctor) ||
    empty($doctor['user_id']) ||
    empty($doctor['user_id2']) ||
    empty($doctor['choice_id'])
) {
    sendResponse(false, 'Please log in first.', null, 401);
}

$choiceId = trim((string)$doctor['choice_id']);
$userId = trim((string)$doctor['user_id']);
$userId2 = trim((string)$doctor['user_id2']);

require_once __DIR__ . '/auth-db.php';

try {

    $db = $authCon;
    $db->set_charset('utf8mb4');

    // 2. Get the account using the Choice ID from the session.
    $stmt = $db->prepare(
        "SELECT * FROM user_register
         WHERE choice_id = ? AND user_id = ?
         LIMIT 1"
    );

    $stmt->bind_param('ss', $choiceId, $userId);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$user) {
        sendResponse(false, 'Logged-in account was not found.', null, 404);
    }

    // 3. Get the corresponding profile.
    $stmt = $db->prepare(
        "SELECT * FROM user_profileinfo
         WHERE user_id = ?
         LIMIT 1"
    );

    $stmt->bind_param('s', $userId2);
    $stmt->execute();

    $profile = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$profile) {
        sendResponse(false, 'Doctor profile was not found.', null, 404);
    }

    // 4. Fetch the additional language information.
    $languages = [];

    try {
        $stmt = $db->prepare(
            "SELECT known_languages FROM user_casteinfo
             WHERE user_id = ? LIMIT 1"
        );

        $stmt->bind_param('s', $userId2);
        $stmt->execute();

        $languageRow = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!empty($languageRow['known_languages'])) {
            $decoded = json_decode(
                $languageRow['known_languages'],
                true
            );

            $languages = is_array($decoded)
                ? $decoded
                : [$languageRow['known_languages']];
        }

    } catch (Throwable $e) {
        error_log('Doctor languages: ' . $e->getMessage());
    }


    // 5. Fetch related tables using the correct ID mapping.

    // These tables use the login account's user_id.
    $tablesUsingUserId = [
        'user_languages'
    ];

    // These tables use the doctor's profile user_id2.
    $tablesUsingUserId2 = [
        'user_documents',
        'user_education',
        'user_professions',
        'user_profileinfo',
        'user_aadhaar',
        'user_addressinfo'
    ];



    $related = [];

    $allTables = array_merge(
        $tablesUsingUserId,
        $tablesUsingUserId2
    );

    foreach ($allTables as $table) {

        $lookupId = in_array(
            $table,
            $tablesUsingUserId2,
            true
        ) ? $userId2 : $userId;
        
        if ($table === 'user_addressinfo') {
    error_log(
        'ADDRESS DEBUG: userId=' . $userId .
        ', userId2=' . $userId2 .
        ', lookupId=' . $lookupId
    );
}
        try {

            // Table names are restricted to the lists above.
            $stmt = $db->prepare(
                "SELECT * FROM `$table` WHERE user_id = ?"
            );

            $stmt->bind_param('s', $lookupId);
            $stmt->execute();

            $result = $stmt->get_result();

$related[$table] = $result->fetch_all(MYSQLI_ASSOC);

if ($table === 'user_addressinfo') {
    error_log(
        'ADDRESS DEBUG: rows=' .
        count($related[$table])
    );
}

            $stmt->close();

        } catch (Throwable $e) {

            error_log(
                "Doctor profile table $table: " .
                $e->getMessage()
            );

            $related[$table] = [];
        }
    }
    
    

// 5B. Fetch qualifications from the NEW JSON table.

$related['user_education'] = [];

try {

    $educationStmt = $db->prepare(
        "SELECT education_json
         FROM user_education_json
         WHERE user_id = ?
         LIMIT 1"
    );

    $educationStmt->bind_param('s', $userId2);
    $educationStmt->execute();

    $educationRow = $educationStmt
        ->get_result()
        ->fetch_assoc();

    $educationStmt->close();

    if (
        $educationRow &&
        !empty($educationRow['education_json'])
    ) {

        $educationData = json_decode(
            $educationRow['education_json'],
            true
        );

        if (is_array($educationData)) {

            foreach ($educationData as $item) {

                if (!is_array($item)) {
                    continue;
                }

                $related['user_education'][] = [

                    'qualification' =>
                        $item['course_name']
                        ?: ($item['course_short_name']
                        ?: ($item['course_type_name'] ?? '')),

                    'university' =>
                        $item['institution_name']
                        ?: ($item['board_university_name'] ?? ''),

                    'year' =>
                        $item['passing_year'] ?? '',

                    'document' =>
                        $item['certificate_path'] ?? ''

                ];
            }
        }
    }

} catch (Throwable $e) {

    error_log(
        'JSON education fetch error: ' . $e->getMessage()
    );

    $related['user_education'] = [];
}

    
// 5A. Fetch life experiences from the NEW JSON table.

$related['user_life_experiences'] = [];

try {

    $experienceStmt = $db->prepare(
        "SELECT experience_data
         FROM user_life_experiences_json
         WHERE user_id = ?
         LIMIT 1"
    );

    $experienceStmt->bind_param('s', $userId2);
    $experienceStmt->execute();

    $experienceRow = $experienceStmt
        ->get_result()
        ->fetch_assoc();

    $experienceStmt->close();

    if (
        $experienceRow &&
        !empty($experienceRow['experience_data'])
    ) {

        $experienceData = json_decode(
            $experienceRow['experience_data'],
            true
        );

        if (is_array($experienceData)) {

            $experienceTypes = [
                'internship',
                'apprenticeship',
                'fellowship',
                'experience'
            ];

            foreach ($experienceTypes as $type) {

                if (
                    empty($experienceData[$type]) ||
                    !is_array($experienceData[$type])
                ) {
                    continue;
                }

                foreach ($experienceData[$type] as $item) {

                    if (!is_array($item)) {
                        continue;
                    }

                    $related['user_life_experiences'][] = [
                        'company_description' =>
                            $item['company'] ?? '',

                        'county_town' =>
                            $item['town'] ?? '',

                        'from_date' =>
                            $item['from_date'] ?? '',

                        'to_date' =>
                            $item['to_date'] ?? '',

                        'experience_type' => $type
                    ];
                }
            }
        }
    }

} catch (Throwable $e) {

    error_log(
        'JSON life experiences fetch error: ' .
        $e->getMessage()
    );

    $related['user_life_experiences'] = [];
}


    // 6. Return the actual records.
    sendResponse(
        true,
        'Doctor profile fetched successfully.',
        [
            'user' => $user,

            'profile' => $profile,

            'languages_known' => $languages,

            'related' => $related
        ]
    );

} catch (Throwable $e) {

    error_log(
        'Doctor my profile API: ' . $e->getMessage()
    );

    sendResponse(
        false,
        'Unable to fetch doctor profile. Check server logs.',
        null,
        500
    );
}
