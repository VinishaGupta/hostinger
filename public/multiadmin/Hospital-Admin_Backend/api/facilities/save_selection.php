
<?php

header("Content-Type: application/json");

require_once(__DIR__ . "/../db.php");

// Get selected facility IDs
$selected_ids = json_decode(
    $_POST["selected_ids"] ?? "[]",
    true
);

// Validate input
if (!is_array($selected_ids)) {

    echo json_encode([
        "status" => "error",
        "message" => "Invalid facility selection."
    ]);

    exit;
}

// Validate IDs
foreach ($selected_ids as $id) {

    if (!is_int($id) && !(is_string($id) && ctype_digit($id))) {

        echo json_encode([
            "status" => "error",
            "message" => "Invalid facility ID."
        ]);

        exit;
    }

    if ((int)$id <= 0) {

        echo json_encode([
            "status" => "error",
            "message" => "Invalid facility ID."
        ]);

        exit;
    }
}

$selected_ids = array_values(
    array_unique(
        array_map("intval", $selected_ids)
    )
);

try {

    $conn->begin_transaction();

    // First, deselect all facilities
    $reset = $conn->prepare(
        "UPDATE facilities SET is_selected = 0"
    );

    $reset->execute();

    $reset->close();

    // Select only the chosen facilities
    if (!empty($selected_ids)) {

        $stmt = $conn->prepare(
            "UPDATE facilities
             SET is_selected = 1
             WHERE id = ?"
        );

        foreach ($selected_ids as $id) {

            $stmt->bind_param("i", $id);

            $stmt->execute();

        }

        $stmt->close();

    }

    $conn->commit();

    echo json_encode([

        "status" => "success",

        "message" => "Selected facilities saved successfully."

    ]);

} catch (Throwable $e) {

    $conn->rollback();

    http_response_code(500);

    echo json_encode([

        "status" => "error",

        "message" => "Unable to save facility selection."

    ]);

}

$conn->close();

?>
