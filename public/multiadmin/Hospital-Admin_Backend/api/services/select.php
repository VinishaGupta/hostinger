<?php

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: https://superadmin.livtara.in");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Accept");
header("Vary: Origin");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed."]);
    exit;
}

require_once __DIR__ . "/../db.php";

$payload = json_decode(file_get_contents("php://input"), true);
if (!is_array($payload) || !isset($payload["service_ids"]) || !is_array($payload["service_ids"])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "service_ids must be an array."]);
    exit;
}

$ids = array_values(array_unique(array_filter(array_map("intval", $payload["service_ids"]), function ($id) {
    return $id > 0;
})));

$conn->begin_transaction();
try {
    if (!$conn->query("UPDATE services SET is_selected = 0")) {
        throw new RuntimeException($conn->error);
    }

    if (count($ids) > 0) {
        $stmt = $conn->prepare("UPDATE services SET is_selected = 1 WHERE id = ?");
        if (!$stmt) throw new RuntimeException($conn->error);

        foreach ($ids as $id) {
            $stmt->bind_param("i", $id);
            if (!$stmt->execute()) throw new RuntimeException($stmt->error);
        }
        $stmt->close();
    }

    $conn->commit();
    echo json_encode([
        "status" => "success",
        "message" => "Approved services saved successfully.",
        "selected_ids" => $ids
    ]);
} catch (Throwable $error) {
    $conn->rollback();
    http_response_code(500);
    error_log("Master services selection save failed: " . $error->getMessage());
    echo json_encode(["status" => "error", "message" => "Unable to save approved services.", "debug" => $error->getMessage()]);
}

$conn->close();
?>
