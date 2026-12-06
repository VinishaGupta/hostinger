
<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Update this path if your dbfile.php is located elsewhere.
require_once __DIR__ . '/../../../health-hub-admin/api/db.php';
    if (!isset($con) || !($con instanceof mysqli)) {
        throw new Exception('Database connection variable $con is unavailable.');
    }

    $sql = "
        SELECT id, firm_name
        FROM medical_firm_registrations
        WHERE firm_name IS NOT NULL
          AND TRIM(firm_name) <> ''
        ORDER BY firm_name ASC
    ";

    $result = mysqli_query($con, $sql);

    $firms = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $firms[] = [
            'id' => (string) $row['id'],
            'firm_name' => $row['firm_name']
        ];
    }

    echo json_encode([
        'success' => true,
        'data' => $firms
    ]);

} catch (Throwable $e) {
    error_log('Appointments firms API: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to fetch medical firms.'
    ]);
}
