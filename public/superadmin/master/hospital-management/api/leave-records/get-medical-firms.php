<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
   require_once __DIR__ . '/medical-firms-db.php';
   error_log('STEP 1: medical-firms-db.php loaded');

error_log('STEP 2: firmCon exists = ' . (isset($firmCon) ? 'YES' : 'NO'));

error_log('STEP 3: DB connection status = ' . (
    isset($firmCon) && $firmCon instanceof mysqli
        ? 'VALID'
        : 'INVALID'
));

   if (!isset($firmCon) || !($firmCon instanceof mysqli)) {
    throw new Exception('Database connection unavailable.');

    }

  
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

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['doctorLogin']['choice_id'])) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Doctor session not found. Please log in again.'
    ]);
    exit;
}

$choiceId = (string) $_SESSION['doctorLogin']['choice_id'];

$stmt = mysqli_prepare($firmCon, $sql);
mysqli_stmt_bind_param($stmt, 's', $choiceId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

    $firms = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $firms[] = [
            'id' => (int) $row['id'],
            'firm_name' => $row['firm_name']
        ];
    }

    echo json_encode([
        'success' => true,
        'data' => $firms
    ], JSON_UNESCAPED_UNICODE);

} 


catch (Throwable $e) {
    error_log('Medical Firms API Error: ' . $e->getMessage());

    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

