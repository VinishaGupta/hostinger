<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../db.php';

/* ==========================================================
   GET REGISTRATION NUMBER
========================================================== */

$registrationNumber = trim($_GET['registration_number'] ?? '');

if ($registrationNumber === '') {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'registration_number is required'
    ]);

    exit;
}


/* ==========================================================
   GET SERVICES FOR THIS HOSPITAL
========================================================== */

$sql = "
    SELECT selected_services
    FROM hospital_services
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

mysqli_stmt_bind_param($stmt, 's', $registrationNumber);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$row = mysqli_fetch_assoc($result);


/* ==========================================================
   NO DATA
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
   JSON COLUMN → PHP ARRAY
========================================================== */

$services = json_decode($row['selected_services'], true);

if (!is_array($services)) {
    $services = [];
}


/* ==========================================================
   RESPONSE
========================================================== */

echo json_encode([
    'success' => true,
    'registration_number' => $registrationNumber,
    'data' => $services
]);

?>