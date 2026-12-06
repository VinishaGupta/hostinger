<?php

header('Content-Type: application/json; charset=utf-8');

session_start();

require_once __DIR__ . '/auth-db.php';
require_once __DIR__ . '/active-session.php';


/* ==========================================================
   ONLY POST ALLOWED
========================================================== */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Login must use POST.'
    ]);

    exit;
}


/* ==========================================================
   READ REQUEST
========================================================== */

$request = json_decode(
    file_get_contents('php://input'),
    true
);

if (!is_array($request)) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid login request.'
    ]);

    exit;
}


$username = trim(
    (string)($request['username'] ?? '')
);

$password = (string)(
    $request['password'] ?? ''
);

$loginInstanceId = trim(
    (string)($request['loginInstanceId'] ?? '')
);


/* ==========================================================
   VALIDATE INPUT
========================================================== */

if (
    $username === '' ||
    $password === '' ||
    $loginInstanceId === ''
) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Username, password, and login session are required.'
    ]);

    exit;
}


/* ==========================================================
   FIND APPROVED HOSPITAL ADMIN
========================================================== */

$sql = "
    SELECT
        id,
        requester_name,
        personal_email,
        hospital_name,
        username,
        password,
        status
    FROM hospital_admin_requests
    WHERE username = ?
      AND status = 'approved'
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


mysqli_stmt_bind_param(
    $stmt,
    's',
    $username
);


if (!mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to execute login query.'
    ]);

    exit;
}


$result = mysqli_stmt_get_result($stmt);

$profile = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


/* ==========================================================
   USER NOT FOUND
========================================================== */

if (!$profile) {

    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid username or password.'
    ]);

    exit;
}


/* ==========================================================
   CHECK PASSWORD
========================================================== */

$storedPassword = (string)(
    $profile['password'] ?? ''
);

if (
    $storedPassword === '' ||
    !hash_equals($storedPassword, $password)
) {

    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid username or password.'
    ]);

    exit;
}


/* ==========================================================
   CHECK ACTIVE SESSION
========================================================== */

/* ==========================================================
   REGENERATE SESSION BEFORE CLAIMING ACTIVE SESSION
========================================================== */

session_regenerate_id(true);


/* ==========================================================
   CHECK ACTIVE SESSION
========================================================== */

try {

    $sessionClaimed = claimActiveSession(
        $username,
        session_id(),
        $loginInstanceId
    );

} catch (RuntimeException $exception) {

    http_response_code(503);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to check active sessions.'
    ]);

    exit;
}


/* ==========================================================
   ACTIVE SESSION DENIED
========================================================== */

if (!$sessionClaimed) {

    http_response_code(409);

    echo json_encode([
        'success' => false,
        'message' => 'This username is already logged in on another device.'
    ]);

    exit;
}






/* ==========================================================
   STORE LOGIN SESSION
========================================================== */

$_SESSION['healthHubLoginInstanceId'] =
    $loginInstanceId;

$_SESSION['healthHubApprovedUser'] = [

    'id' => (int)$profile['id'],

    'username' => (string)$profile['username'],

    'requester_name' =>
        (string)$profile['requester_name'],

    'personal_email' =>
        (string)$profile['personal_email'],

    'hospital_name' =>
        (string)$profile['hospital_name'],

    'status' => 'approved'
];


/* ==========================================================
   SUCCESS
========================================================== */

echo json_encode([

    'success' => true,

    'message' => 'Login successful.',

    'user' => [

        'id' => (int)$profile['id'],

        'username' =>
            (string)$profile['username'],

        'personal_email' =>
            (string)$profile['personal_email'],

        'requester_name' =>
            (string)$profile['requester_name'],

        'hospital_name' =>
            (string)$profile['hospital_name'],

        'status' => 'approved'
    ]

]);