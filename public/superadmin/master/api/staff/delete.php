
<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

function deleteResponse($success, $message, $status = 200) {
    if (ob_get_level()) ob_clean();
    http_response_code($status);
    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    deleteResponse(false, 'Only POST is allowed.', 405);
}

try {
    require_once __DIR__ . '/../db.php';

    $db = $con ?? $conn ?? null;

    if (!$db instanceof mysqli) {
        throw new Exception('Database connection unavailable.');
    }

    $input = json_decode(file_get_contents('php://input'), true);

    $associationId = filter_var(
        $input['association_id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if (!$associationId) {
        deleteResponse(false, 'Invalid staff association ID.', 422);
    }

    $stmt = $db->prepare(
        'DELETE FROM medical_firm_staff WHERE id = ?'
    );

    $stmt->bind_param('i', $associationId);
    $stmt->execute();

    if ($stmt->affected_rows !== 1) {
        $stmt->close();
        deleteResponse(false, 'Staff association not found.', 404);
    }

    $stmt->close();

    deleteResponse(true, 'Staff removed from hospital successfully.');

} catch (Throwable $e) {
    error_log('Delete Staff API: ' . $e->getMessage());
    deleteResponse(false, 'Unable to remove staff.', 500);
}
?>
