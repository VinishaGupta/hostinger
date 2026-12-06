<?php


header('Content-Type: application/json');
require_once(__DIR__ . "/../db.php");

$action = $_POST['action'] ?? '';

/*==========================================
ADD CATEGORY
==========================================*/

if ($action == "add_category") {

    $category_name = trim($_POST['category_name']);

    if ($category_name == "") {
        echo json_encode([
            "status" => false,
            "message" => "Category name is required."
        ]);
        exit;
    }

    // Check duplicate category
    $check = mysqli_query(
        $conn,
        "SELECT id FROM types_of_medical_firm
        WHERE category_name='$category_name'
        LIMIT 1"
    );

    if (mysqli_num_rows($check) > 0) {

        echo json_encode([
            "status" => false,
            "message" => "Category already exists."
        ]);
        exit;
    }

    $insert = mysqli_query(
        $conn,
        "INSERT INTO types_of_medical_firm
        (category_name,medical_firm_name)
        VALUES
        ('$category_name',NULL)"
    );

    if ($insert) {

        echo json_encode([
            "status" => true,
            "message" => "Category added successfully."
        ]);

    } else {

        echo json_encode([
            "status" => false,
            "message" => mysqli_error($conn)
        ]);
    }

    exit;
}

/*==========================================
ADD MEDICAL FIRM
==========================================*/

if ($action == "add_type") {

    $category_name = mysqli_real_escape_string($conn, trim($_POST['category_name']));
    $medical_firm_name = mysqli_real_escape_string($conn, trim($_POST['medical_firm_name']));

    if ($category_name == "" || $medical_firm_name == "") {

        echo json_encode([
            "status" => false,
            "message" => "All fields are required."
        ]);
        exit;
    }

    // Duplicate check
    $check = mysqli_query(
        $conn,
        "SELECT id
        FROM types_of_medical_firm
        WHERE category_name='$category_name'
        AND medical_firm_name='$medical_firm_name'
        LIMIT 1"
    );

    if (mysqli_num_rows($check) > 0) {

        echo json_encode([
            "status" => false,
            "message" => "Medical firm already exists."
        ]);
        exit;
    }

    $insert = mysqli_query(
        $conn,
        "INSERT INTO types_of_medical_firm
        (category_name,medical_firm_name)
        VALUES
        ('$category_name','$medical_firm_name')"
    );

    if ($insert) {

        echo json_encode([
            "status" => true,
            "message" => "Medical firm added successfully."
        ]);

    } else {

        echo json_encode([
            "status" => false,
            "message" => mysqli_error($conn)
        ]);
    }

    exit;
}

echo json_encode([
    "status" => false,
    "message" => "Invalid Action"
]);

?>