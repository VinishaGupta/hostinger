
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../db.php';

$registrationNumber = trim($_GET['registration_number'] ?? '');

if ($registrationNumber === '') {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'registration_number is required',
        'data' => []
    ]);

    exit;
}

$sql = "
    SELECT selected_medical_firm_types
    FROM medical_firm_types
    WHERE registration_number = ?
    LIMIT 1
";

$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Database query failed',
        'data' => []
    ]);

    exit;
}

mysqli_stmt_bind_param($stmt, 's', $registrationNumber);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo json_encode([
        'success' => true,
        'registration_number' => $registrationNumber,
        'data' => []
    ]);

    mysqli_stmt_close($stmt);
    exit;
}

$medicalFirmTypes = json_decode(
    $row['selected_medical_firm_types'],
    true
);

if (!is_array($medicalFirmTypes)) {
    $medicalFirmTypes = [];
}

echo json_encode([
    'success' => true,
    'registration_number' => $registrationNumber,
    'data' => $medicalFirmTypes
]);

mysqli_stmt_close($stmt);
?>
