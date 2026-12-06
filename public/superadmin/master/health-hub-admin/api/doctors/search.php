
<?php

header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', '0');
error_reporting(E_ALL);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/**
 * Return a consistent JSON response.
 */
function respond($success, $message, $data = null, $status = 200)
{
    http_response_code($status);

    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

/**
 * Only GET requests are supported.
 */
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Allow: GET');
    respond(false, 'Only GET requests are allowed.', null, 405);
}

$choiceId = trim($_GET['choice_id'] ?? '');

if ($choiceId === '') {
    respond(false, 'Please provide a Choice ID.', null, 422);
}

/**
 * Health Hub Admin database connection.
 */
require_once __DIR__ . '/../db.php';

$adminDb = $con ?? $conn ?? null;

if (!($adminDb instanceof mysqli) || $adminDb->connect_error) {
    error_log('Doctor search: Health Hub Admin database connection failed.');
    respond(false, 'Health Hub Admin database connection failed.', null, 500);
}

$userDb = null;

try {
    /**
     * Connect to the database containing user_register
     * and user_profileinfo.
     *
     * These credentials must belong to a MySQL user that
     * has permission to access u117643329_multidigibooks.
     */
    $userDb = new mysqli(
        'localhost',
        'u117643329_multidigibooks',
        'Multi#@123!',
        'u117643329_multidigibooks'
    );

    $userDb->set_charset('utf8mb4');

    /*
    |--------------------------------------------------------------------------
    | 1. Find the account by Choice ID.
    |--------------------------------------------------------------------------
    |
    | user_register.user_id2 is the identifier that matches
    | user_profileinfo.user_id.
    |
    */

    $registerStmt = $userDb->prepare(
        'SELECT *
         FROM user_register
         WHERE choice_id = ?
         LIMIT 1'
    );

    $registerStmt->bind_param('s', $choiceId);
    $registerStmt->execute();

    $user = $registerStmt->get_result()->fetch_assoc();

    $registerStmt->close();

    if (!$user) {
        respond(
            false,
            'No user was found with this Choice ID.',
            null,
            404
        );
    }

    $userId = trim((string)($user['user_id'] ?? ''));
    $userId2 = trim((string)($user['user_id2'] ?? ''));

    if ($userId2 === '') {
        respond(
            false,
            'The account does not have a user_id2 for profile lookup.',
            null,
            404
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Fetch the actual profile from user_profileinfo.
    |--------------------------------------------------------------------------
    |
    | Correct relationship:
    |
    | user_register.choice_id = submitted Choice ID
    | user_register.user_id2 = user_profileinfo.user_id
    |
    */

   $profileStmt = $userDb->prepare(
    'SELECT *
     FROM user_profileinfo
     WHERE user_id = ?
     LIMIT 1'
);

    $profileStmt->bind_param('s', $userId2);
    $profileStmt->execute();

    $profileRow = $profileStmt->get_result()->fetch_assoc();

    $profileStmt->close();

    if (!$profileRow) {
        respond(
            false,
            'The Choice ID was found, but its matching user profile was not found.',
            [
                'choice_id' => $choiceId,
                'register_user_id' => $userId,
                'user_id2' => $userId2
            ],
            404
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 3. Fetch known languages.
    |--------------------------------------------------------------------------
    */

    $languagesKnown = [];

    try {
        $languageStmt = $userDb->prepare(
            'SELECT known_languages
             FROM user_casteinfo
             WHERE user_id = ?
             LIMIT 1'
        );

        $languageStmt->bind_param('s', $userId2);
        $languageStmt->execute();

        $languageRow = $languageStmt->get_result()->fetch_assoc();

        $languageStmt->close();

        if (!empty($languageRow['known_languages'])) {
            $decodedLanguages = json_decode(
                $languageRow['known_languages'],
                true
            );

            $languagesKnown = is_array($decodedLanguages)
                ? $decodedLanguages
                : [$languageRow['known_languages']];
        }
    } catch (Throwable $languageError) {
        error_log(
            'Doctor search: unable to read user_casteinfo: ' .
            $languageError->getMessage()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 4. Fetch related user information.
    |--------------------------------------------------------------------------
    */

    $relatedTables = [
        'user_aadhaar',
        'user_addressinfo',
        'user_documents',
        'user_education',
        'user_languages',
        'user_professions',
        'user_profileinfo'
    ];

    $tablesUsingUserId2 = [
        'user_aadhaar',
        'user_documents',
        'user_education',
        'user_professions',
        'user_profileinfo'
    ];

    $related = [];

    foreach ($relatedTables as $table) {
        $related[$table] = [];

        if ($table === 'user_addressinfo') {

    // Try profile user_id first, then registration user_id.
    $lookupUserIds = array_unique(
        array_filter([$userId2, $userId])
    );

} else {

    $lookupUserIds = [
        in_array($table, $tablesUsingUserId2, true)
            ? $userId2
            : $userId
    ];

}

       if (empty($lookupUserIds)) {
            continue;
        }

       try {

    foreach ($lookupUserIds as $lookupUserId) {

        $relatedStmt = $userDb->prepare(
            "SELECT * FROM `$table` WHERE user_id = ?"
        );

        $relatedStmt->bind_param('s', $lookupUserId);
        $relatedStmt->execute();

        $rows = $relatedStmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);

        $relatedStmt->close();

        if (!empty($rows)) {
            $related[$table] = $rows;
            break;
        }

    }

} catch (Throwable $tableError) {
            error_log(
                'Doctor search: unable to read ' . $table . ': ' .
                $tableError->getMessage()
            );

            $related[$table] = [];
        }
    }
    



/*
|--------------------------------------------------------------------------
| Fetch Qualifications from NEW JSON table
|--------------------------------------------------------------------------
*/

$related['user_education'] = [];

try {

    $educationStmt = $userDb->prepare(
        'SELECT education_json
         FROM user_education_json
         WHERE user_id = ?
         LIMIT 1'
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

        $educationJson = json_decode(
            $educationRow['education_json'],
            true
        );

        if (is_array($educationJson)) {

            foreach ($educationJson as $item) {

                if (!is_array($item)) {
                    continue;
                }

                $related['user_education'][] = [

                    'id' => $item['id'] ?? '',

                    'course_name' =>
                        $item['course_name']
                        ?: ($item['course_short_name']
                        ?: ($item['course_type_name'] ?? 'Qualification')),

                    'course_short_name' =>
                        $item['course_short_name'] ?? '',

                    'institution_name' =>
                        $item['institution_name'] ?? '',

                    'board_university_name' =>
                        $item['board_university_name'] ?? '',

                    'course_branch' =>
                        $item['course_branch'] ?? '',

                    'branch_short_name' =>
                        $item['branch_short_name'] ?? '',

                    'board_universityclassification' =>
                        $item['board_universityclassification'] ?? '',

                    'board_universitytype' =>
                        $item['board_universitytype'] ?? '',

                    'passing_month' =>
                        $item['passing_month'] ?? '',

                    'passing_year' =>
                        $item['passing_year'] ?? '',

                    'percentage' =>
                        $item['percentage'] ?? '',

                    'grade' =>
                        $item['grade'] ?? '',

                    'certificate_path' =>
                        $item['certificate_path'] ?? ''

                ];
            }
        }
    }

} catch (Throwable $educationError) {

    error_log(
        'Unable to fetch JSON qualifications: ' .
        $educationError->getMessage()
    );

    $related['user_education'] = [];
}
    
    
/*
|--------------------------------------------------------------------------
| Fetch Life Experiences from the NEW JSON table
|--------------------------------------------------------------------------
*/

$related['user_life_experiences'] = [];

try {

    $experienceStmt = $userDb->prepare(
        'SELECT experience_data
         FROM user_life_experiences_json
         WHERE user_id = ?
         LIMIT 1'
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

        $experienceJson = json_decode(
            $experienceRow['experience_data'],
            true
        );

        if (is_array($experienceJson)) {

            $experienceTypes = [
                'internship',
                'apprenticeship',
                'fellowship',
                'experience'
            ];

            foreach ($experienceTypes as $type) {

                if (
                    empty($experienceJson[$type]) ||
                    !is_array($experienceJson[$type])
                ) {
                    continue;
                }

                foreach ($experienceJson[$type] as $item) {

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

} catch (Throwable $experienceError) {

    error_log(
        'Unable to fetch JSON life experiences: ' .
        $experienceError->getMessage()
    );

    $related['user_life_experiences'] = [];
}


    /*
    |--------------------------------------------------------------------------
    | 5. Build the profile response.
    |--------------------------------------------------------------------------
    |
    | Personal information comes from user_profileinfo,
    | not user_register.
    |
    */

    $profile = [
        'choice_id' => $user['choice_id'] ?? $choiceId,

        // Account identifiers
        'user_id' => $profileRow['user_id'],
        'register_user_id' => $userId,
        'user_id2' => $userId2,
        'login_user_id' => $profileRow['login_user_id'] ?? '',

        // Personal information from user_profileinfo
        'first_name' => $profileRow['first_name'] ?? '',
        'middle_name' => $profileRow['middle_name'] ?? '',
        'last_name' => $profileRow['last_name'] ?? '',
        'gender' => $profileRow['gender'] ?? '',
        'date_of_birth' => $profileRow['dob'] ?? '',

        // Contact information from user_profileinfo
        'email' => $profileRow['email'] ?? '',
        'mobile' => $profileRow['phone'] ?? '',
        'phone' => $profileRow['phone'] ?? '',

        'profile_image' => $profileRow['profile_image'] ?? '',

        // Additional information
        'aadhaar_number' => $user['user_adhar_no']
    ?? $related['user_aadhaar'][0]['user_adhar_no']
    ?? $related['user_aadhaar'][0]['aadhaar_number']
    ?? $related['user_aadhaar'][0]['aadhar_number']
    ?? $related['user_aadhaar'][0]['user_aadhaar_number']
    ?? '',
        'main_address' => $user['per_address'] ?? '',
        'languages_known' => $languagesKnown,

        'related' => $related
    ];

    /*
    |--------------------------------------------------------------------------
    | 6. Return the response expected by the frontend.
    |--------------------------------------------------------------------------
    */

    respond(
        true,
        'User profile found successfully.',
        [
            'user' => $user,
            'profile' => $profile,
            'related' => $related
        ]
    );

} catch (Throwable $error) {
    // Keep detailed database errors in the server error log only.
    error_log(
        'Doctor search API error: ' . $error->getMessage()
    );

    respond(
        false,
        'Unable to retrieve user records. Check the server error log.',
        null,
        500
    );

} finally {
    if ($userDb instanceof mysqli) {
        $userDb->close();
    }
}
