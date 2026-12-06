
<?php

header('Content-Type: application/json; charset=utf-8');
session_start();

require_once __DIR__ . '/auth-db.php';

/*
 * Separate Doctor login API.
 * Uses the existing authentication database connection.
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Login must use POST.'
    ]);
    exit;
}

$request = json_decode(file_get_contents('php://input'), true);

if (!is_array($request)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid login request.'
    ]);
    exit;
}

$choiceId = trim((string)($request['username'] ?? ''));
$password = (string)($request['password'] ?? '');

if ($choiceId === '' || $password === '') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Choice ID and password are required.'
    ]);
    exit;
}

/* 1. Find an active account using Choice ID */
$sql = "
    SELECT user_id, user_id2, choice_id, user_password,
           user_fname, user_mname, user_lname, user_email
    FROM user_register
    WHERE choice_id = ?
      AND deactivate = 0
    LIMIT 1
";

$stmt = mysqli_prepare($authCon, $sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to prepare login query.'
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $choiceId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (
    !$user ||
    !hash_equals((string)$user['user_password'], $password)
) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid Choice ID or password.'
    ]);
    exit;
}

/* 2. Check profession using user_id2 */
$professionUserId = trim((string)($user['user_id2'] ?? ''));

if ($professionUserId === '') {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'No Doctor profession is linked to this account.'
    ]);
    exit;
}

$sql = "
    SELECT professions
    FROM user_professions
    WHERE user_id = ?
";

$stmt = mysqli_prepare($authCon, $sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to prepare profession query.'
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $professionUserId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$isDoctor = false;

while ($professionRow = mysqli_fetch_assoc($result)) {
    $professions = json_decode(
        (string)($professionRow['professions'] ?? ''),
        true
    );

    if (!is_array($professions)) {
        continue;
    }

    foreach ($professions as $profession) {
        if (
            is_array($profession) &&
            strcasecmp(
            trim((string)($profession['main_category'] ?? '')),
            'Medical'
        ) === 0
        ) {
            $isDoctor = true;
            break 2;
        }
    }
}

mysqli_stmt_close($stmt);

if (!$isDoctor) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Access is allowed only for Doctor accounts.'
    ]);
    exit;
}

/* 3. Regenerate session and store Doctor authentication */
session_regenerate_id(true);

$_SESSION['doctorLogin'] = [
    'user_id' => (int)$user['user_id'],
    'choice_id' => (string)$user['choice_id'],
    'user_id2' => $professionUserId,
    'name' => trim(
        (string)$user['user_fname'] . ' ' .
        (string)$user['user_mname'] . ' ' .
        (string)$user['user_lname']
    ),
    'email' => (string)$user['user_email']
];

/* 4. Return success */
echo json_encode([
    'success' => true,
    'message' => 'Doctor login successful.',
    'user' => [
        'user_id' => (int)$user['user_id'],
        'choice_id' => (string)$user['choice_id'],
        'name' => $_SESSION['doctorLogin']['name'],
        'personal_email' => (string)$user['user_email']
    ]
]);
