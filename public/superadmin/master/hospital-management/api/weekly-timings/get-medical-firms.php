
<?php
header('Content-Type: application/json; charset=utf-8');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/medical-firms-db.php';

if (empty($_SESSION['doctorLogin']['choice_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Doctor session not found. Please log in again.'
    ]);
    exit;
}

$choiceId = (string) $_SESSION['doctorLogin']['choice_id'];

$sql = "
    SELECT DISTINCT
        mfr.id,
        TRIM(mfr.firm_name) AS firm_name
    FROM doctors AS d
    INNER JOIN medical_firm_doctors AS mfd
        ON mfd.doctor_id = d.id
    INNER JOIN medical_firm_registrations AS mfr
        ON mfr.id = mfd.medical_firm_id
    WHERE d.choice_id = ?
      AND mfr.firm_name IS NOT NULL
      AND TRIM(mfr.firm_name) <> ''
    ORDER BY firm_name ASC
";

$stmt = mysqli_prepare($firmCon, $sql);

if (!$stmt) {
    error_log('Get medical firms prepare failed: ' . mysqli_error($firmCon));
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to load hospitals.'
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $choiceId);

if (!mysqli_stmt_execute($stmt)) {
    error_log('Get medical firms execute failed: ' . mysqli_stmt_error($stmt));
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to load hospitals.'
    ]);
    exit;
}

$result = mysqli_stmt_get_result($stmt);
$firms = [];

while ($row = mysqli_fetch_assoc($result)) {
    $firms[] = [
        'id' => (int) $row['id'],
        'firm_name' => $row['firm_name']
    ];
}

mysqli_stmt_close($stmt);

echo json_encode([
    'success' => true,
    'data' => $firms
]);
