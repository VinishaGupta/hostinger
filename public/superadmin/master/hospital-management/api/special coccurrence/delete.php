
<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

try {
    require_once __DIR__ . '/special-occurrences-db.php';
    if (!isset($specialCon) || !($specialCon instanceof mysqli)) {
    throw new Exception('Database connection unavailable.');
}

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'POST method required.'
        ]);
        exit;
    }

    $doctor = $_SESSION['doctorLogin'] ?? [];
    $choiceId = trim((string)($doctor['choice_id'] ?? ''));

    if ($choiceId === '') {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Doctor session not found. Please log in again.'
        ]);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $id = (int)($input['id'] ?? 0);

    if ($id <= 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Valid special occurrence ID is required.'
        ]);
        exit;
    }

   
$sql = "
    UPDATE special_occurrences
    SET
        is_deleted = 1,
        status = 'deleted',
        deleted_by_choice_id = ?,
        deleted_by_role = 'doctor',
        deleted_at = NOW()
    WHERE id = ?
      AND (is_deleted = 0 OR is_deleted IS NULL)
";


$stmt = mysqli_prepare($specialCon, $sql);

mysqli_stmt_bind_param($stmt, 'si', $choiceId, $id);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    echo json_encode([
        'success' => true,
        'message' => 'Special occurrence deleted successfully.',
        'deleted_by_choice_id' => $choiceId
    ], JSON_UNESCAPED_UNICODE);
} else {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Record not found or already deleted.'
    ], JSON_UNESCAPED_UNICODE);
}

mysqli_stmt_close($stmt);


 } catch (Throwable $e) {
    error_log('Special Occurrence Delete API Error: ' . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

