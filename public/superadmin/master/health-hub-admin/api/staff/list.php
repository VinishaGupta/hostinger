
<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', '0');
ini_set('log_errors', '1');

function listResponse($success, $message, $data = [], $status = 200) {
    if (ob_get_level()) ob_clean();
    http_response_code($status);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

try {
    require_once __DIR__ . '/../db.php';

    $db = $con ?? $conn ?? null;

    if (!$db instanceof mysqli) {
        throw new Exception('Database connection unavailable.');
    }

    $db->set_charset('utf8mb4');

    $registration = trim($_GET['registration_number'] ?? '');

    if ($registration === '') {
        listResponse(false, 'Hospital registration is required.', [], 422);
    }

    $hospital = $db->prepare(
        'SELECT id FROM medical_firm_registrations
         WHERE registration_number = ? OR hospital_code = ?
         LIMIT 1'
    );

    $hospital->bind_param('ss', $registration, $registration);
    $hospital->execute();
    $hospital->bind_result($hospitalId);
    $found = $hospital->fetch();
    $hospital->close();

    if (!$found) {
        listResponse(false, 'Hospital not found.', [], 404);
    }

    $query = $db->prepare(
        'SELECT
            mfs.id AS association_id,
            s.id AS staff_id,
            s.choice_id,
            s.full_name,
            s.mobile,
            s.email,
            s.gender,
            mfs.category,
            mfs.designation,
            mfs.department
         FROM medical_firm_staff mfs
         INNER JOIN staff s ON s.id = mfs.staff_id
         WHERE mfs.medical_firm_id = ?
         ORDER BY mfs.id DESC'
    );

    $query->bind_param('i', $hospitalId);
    $query->execute();

    $result = $query->get_result();
    $records = [];

    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }

    $query->close();

    listResponse(true, 'Staff records loaded.', $records);

} catch (Throwable $e) {
    error_log('Staff List API: ' . $e->getMessage());
    listResponse(false, 'Unable to load staff records.', [], 500);
}
?>
