<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../db.php';


/* ==========================================================
   GET REGISTRATION NUMBER
========================================================== */

$registrationNumber = trim($_GET['registration_number'] ?? '');


/* ==========================================================
   REGISTRATION NUMBER REQUIRED
========================================================== */

if ($registrationNumber === '') {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'registration_number is required'
    ]);

    exit;
}


/* ==========================================================
   GET DEPARTMENTS
========================================================== */

$sql = "
    SELECT
        registration_number,
        selected_departments,
        updated_at
    FROM hospital_departments
    WHERE registration_number = ?
    LIMIT 1
";

$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => mysqli_error($con)
    ]);

    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    's',
    $registrationNumber
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$row = mysqli_fetch_assoc($result);


/* ==========================================================
   NO DEPARTMENT DATA
========================================================== */

if (!$row) {

    echo json_encode([
        'success' => true,
        'registration_number' => $registrationNumber,
        'data' => []
    ]);

    exit;
}


/* ==========================================================
   JSON → ARRAY
========================================================== */

$departments = json_decode(
    $row['selected_departments'],
    true
);

if (!is_array($departments)) {
    $departments = [];
}


/* ==========================================================
   RESPONSE
========================================================== */

echo json_encode([
    'success' => true,
    'registration_number' => $registrationNumber,
    'data' => $departments,
    'updated_at' => $row['updated_at']
]);

?>