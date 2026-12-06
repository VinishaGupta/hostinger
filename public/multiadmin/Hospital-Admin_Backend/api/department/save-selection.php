
<?php

header("Content-Type: application/json");

require_once "../db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);
    exit;
}

// Receive selected department IDs
$selectedIds = json_decode(
    $_POST["selected_ids"] ?? "[]",
    true
);

if (!is_array($selectedIds)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid department data"
    ]);
    exit;
}

// Validate IDs
$selectedIds = array_values(array_unique(
    array_filter($selectedIds, function ($id) {
        return filter_var($id, FILTER_VALIDATE_INT) !== false
            && (int)$id > 0;
    })
));

$selectedIds = array_map('intval', $selectedIds);

try {

    $conn->begin_transaction();

    // First unselect all departments
    if (!$conn->query(
        "UPDATE departments SET is_selected = 0"
    )) {
        throw new Exception($conn->error);
    }

    // Then select only the chosen departments
    if (!empty($selectedIds)) {

        $placeholders = implode(
            ',',
            array_fill(0, count($selectedIds), '?')
        );

        $sql = "UPDATE departments
                SET is_selected = 1
                WHERE id IN ($placeholders)";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            throw new Exception($conn->error);
        }

        $types = str_repeat('i', count($selectedIds));

        $stmt->bind_param($types, ...$selectedIds);

        if (!$stmt->execute()) {
            throw new Exception($stmt->error);
        }

        $stmt->close();
    }

    $conn->commit();

    echo json_encode([
        "success" => true,
        "message" => "Departments saved successfully",
        "selected_count" => count($selectedIds)
    ]);

} catch (Exception $e) {

    $conn->rollback();

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}

$conn->close();

?>
