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
   CONTROLLED BY
========================================================== */

$controlledSql = "
    SELECT selected
    FROM hospital_controlled_by
    WHERE registration_number = ?
    LIMIT 1
";

$controlledStmt = mysqli_prepare($con, $controlledSql);

if (!$controlledStmt) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => mysqli_error($con)
    ]);

    exit;
}

mysqli_stmt_bind_param(
    $controlledStmt,
    's',
    $registrationNumber
);

mysqli_stmt_execute($controlledStmt);

$controlledResult = mysqli_stmt_get_result($controlledStmt);

$controlledRow = mysqli_fetch_assoc($controlledResult);


/* ==========================================================
   PUBLIC HEALTHCARE
========================================================== */

$publicSql = "
    SELECT selected
    FROM public_healthcare
    WHERE registration_number = ?
    LIMIT 1
";

$publicStmt = mysqli_prepare($con, $publicSql);

if (!$publicStmt) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => mysqli_error($con)
    ]);

    exit;
}

mysqli_stmt_bind_param(
    $publicStmt,
    's',
    $registrationNumber
);

mysqli_stmt_execute($publicStmt);

$publicResult = mysqli_stmt_get_result($publicStmt);

$publicRow = mysqli_fetch_assoc($publicResult);


/* ==========================================================
   PRIVATE HEALTHCARE
========================================================== */

$privateSql = "
    SELECT selected
    FROM private_healthcare
    WHERE registration_number = ?
    LIMIT 1
";

$privateStmt = mysqli_prepare($con, $privateSql);

if (!$privateStmt) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => mysqli_error($con)
    ]);

    exit;
}

mysqli_stmt_bind_param(
    $privateStmt,
    's',
    $registrationNumber
);

mysqli_stmt_execute($privateStmt);

$privateResult = mysqli_stmt_get_result($privateStmt);

$privateRow = mysqli_fetch_assoc($privateResult);


/* ==========================================================
   RESPONSE
========================================================== */

echo json_encode([
    'success' => true,
    'registration_number' => $registrationNumber,

    'controlled_by' => [
        'selected' => $controlledRow['selected'] ?? ''
    ],

    'public_healthcare' => [
        'selected' => $publicRow['selected'] ?? ''
    ],

    'private_healthcare' => [
        'selected' => $privateRow['selected'] ?? ''
    ]
]);

?>