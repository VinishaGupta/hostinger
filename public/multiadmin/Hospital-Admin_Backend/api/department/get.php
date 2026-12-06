
<?php

header("Content-Type: application/json");

header("Access-Control-Allow-Origin: https://superadmin.livtara.in");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once "../db.php";

$sql = "SELECT
            id,
            department_name AS name,
            department_image AS image,
            is_selected
        FROM departments
        ORDER BY department_name ASC";

$result = $conn->query($sql);

$data = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);

$conn->close();

?>
