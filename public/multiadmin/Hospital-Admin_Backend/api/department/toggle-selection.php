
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

$id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

$selected = isset($_POST["selected"])
    ? (int)$_POST["selected"]
    : -1;

if ($id <= 0 || !in_array($selected, [0, 1], true)) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid department selection"
    ]);

    exit;
}

$stmt = $conn->prepare(
    "UPDATE departments
     SET is_selected = ?
     WHERE id = ?"
);

if (!$stmt) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => $conn->error
    ]);

    exit;
}

$stmt->bind_param("ii", $selected, $id);

if ($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "Department selection saved successfully",
        "id" => $id,
        "is_selected" => $selected
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => $stmt->error
    ]);

}

$stmt->close();
$conn->close();

?>
