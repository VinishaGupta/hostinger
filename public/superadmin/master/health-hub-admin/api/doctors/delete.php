
<?php
ob_start();

header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

function respond($success, $message, $status = 200) {
    http_response_code($status);
    
    
    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Only POST method is allowed.', 405);
}

try {
    // Use the same connection file as list.php.
    $dbFile = __DIR__ . '/../db.php';

    if (!is_file($dbFile)) {
        respond(false, 'Database connection file was not found.', 500);
    }

    require_once $dbFile;

    if (isset($con) && $con instanceof mysqli) {
        $db = $con;
    } elseif (isset($conn) && $conn instanceof mysqli) {
        $db = $conn;
    } else {
        respond(false, 'Database connection is unavailable.', 500);
    }

    if ($db->connect_errno) {
        respond(false, 'Database connection failed.', 500);
    }

    $db->set_charset('utf8mb4');

    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        respond(false, 'Invalid JSON request.', 400);
    }

    $associationId = filter_var(
        $input['association_id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($associationId === false || $associationId === null) {
        respond(false, 'A valid association ID is required.', 400);
    }

    // Check whether this association exists.
    $check = $db->prepare(
        'SELECT id
         FROM medical_firm_doctors
         WHERE id = ?
         LIMIT 1'
    );

    if (!$check) {
        throw new Exception('Unable to prepare association lookup.');
    }

    $check->bind_param('i', $associationId);
    $check->execute();
    $check->store_result();

    $exists = $check->num_rows > 0;
    $check->close();

    if (!$exists) {
        respond(false, 'Doctor association not found. Refresh the records.', 404);
    }

    // Remove the hospital-doctor association only.
    $stmt = $db->prepare(
        'DELETE FROM medical_firm_doctors WHERE id = ?'
    );

    if (!$stmt) {
        throw new Exception('Unable to prepare delete query.');
    }

    $stmt->bind_param('i', $associationId);

    if (!$stmt->execute()) {
        throw new Exception('Unable to execute delete query.');
    }

    $deleted = $stmt->affected_rows;
    $stmt->close();

    if ($deleted !== 1) {
        respond(false, 'The association was not deleted.', 409);
    }

    respond(true, 'Doctor removed from this hospital successfully.');

} catch (Throwable $e) {
    // Keep technical details in server logs, not in public responses.
    error_log('Doctor delete API: ' . $e->getMessage());
    respond(false, 'A server error occurred while removing the doctor.', 500);
}
?>
