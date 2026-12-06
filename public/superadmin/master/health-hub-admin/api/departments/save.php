
<?php

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: https://superadmin.livtara.in");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method."
    ]);
    exit;
}

require_once __DIR__ . "/../db.php";

if (!$con || !($con instanceof mysqli)) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed."
    ]);
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION["healthHubApprovedUser"] ?? null;
$email = trim((string)($user["personal_email"] ?? ""));

if ($email === "") {
    http_response_code(401);
    echo json_encode([
        "status" => "error",
        "message" => "User is not logged in or email is missing."
    ]);
    exit;
}

try {
    // Find the logged-in hospital's registration number.
    $stmt = $con->prepare(
        "SELECT registration_number
         FROM medical_firm_registrations
         WHERE email = ?
         LIMIT 1"
    );

    if (!$stmt) {
        throw new Exception($con->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($registrationNumber);

    if (!$stmt->fetch()) {
        $stmt->close();
        throw new Exception("Hospital registration number not found.");
    }

    $stmt->close();
    $registrationNumber = trim((string)$registrationNumber);

    // Read the department data sent by departments.js.
    $input = json_decode(file_get_contents("php://input"), true);

    if (!is_array($input) || !isset($input["departments"])
        || !is_array($input["departments"])) {
        throw new Exception("Invalid department data received.");
    }

    $selectedDepartments = [];
    
    

    foreach ($input["departments"] as $department) {
        if (!is_array($department)) {
            continue;
        }

        if ((int)($department["selected"] ?? 0) !== 1) {
            continue;
        }

        $name = trim((string)(
            $department["department_name"] ?? ""
        ));

        if ($name !== "") {
            $selectedDepartments[] = $name;
        }
    }

    $selectedDepartments = array_values(
        array_unique($selectedDepartments)
    );
    
    // Get department descriptions sent from JavaScript.
$departmentDescriptions = $input["department_descriptions"] ?? [];

if (!is_array($departmentDescriptions)) {
    $departmentDescriptions = [];
}

// Clean descriptions.
$cleanDescriptions = [];

foreach ($departmentDescriptions as $departmentId => $description) {

    $departmentId = trim((string)$departmentId);
    $description = trim((string)$description);

    if ($departmentId !== "" && $description !== "") {
        $cleanDescriptions[$departmentId] = mb_substr(
            $description,
            0,
            50,
            "UTF-8"
        );
    }
}

$descriptionsJson = json_encode(
    $cleanDescriptions,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);

if ($descriptionsJson === false) {
    throw new Exception("Could not encode department descriptions.");
}

    $json = json_encode(
        $selectedDepartments,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    if ($json === false) {
        throw new Exception("Could not encode department data.");
    }

    // Save one row per hospital; update it when it already exists.
   $stmt = $con->prepare(
    "INSERT INTO hospital_departments
        (registration_number, selected_departments, department_descriptions)
     VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE
        selected_departments = VALUES(selected_departments),
        department_descriptions = VALUES(department_descriptions)"
);

    if (!$stmt) {
        throw new Exception($con->error);
    }

   $stmt->bind_param(
    "sss",
    $registrationNumber,
    $json,
    $descriptionsJson
);

    if (!$stmt->execute()) {
        throw new Exception($stmt->error);
    }

    $stmt->close();

    echo json_encode([
        "status" => "success",
        "message" => "Departments saved successfully.",
        "registration_number" => $registrationNumber,
        "selected_departments" => $selectedDepartments
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log("Department save error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Unable to save departments.",
        "debug" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
