
<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
  require_once __DIR__ . '/medical-firms-db.php';
    if (!isset($firmCon) || !($firmCon instanceof mysqli)) {
        throw new Exception('Database connection unavailable.');
    }

    if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$choiceId = $_SESSION['doctorLogin']['choice_id'] ?? '';

if ($choiceId === '') {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Doctor session not found. Please log in again.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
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

} catch (Throwable $e) {
    error_log('Special Occurrence Medical Firms API Error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to load medical firms.'
    ], JSON_UNESCAPED_UNICODE);
}
