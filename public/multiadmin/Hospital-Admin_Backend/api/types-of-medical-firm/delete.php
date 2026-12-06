<?php

header('Content-Type: application/json');
require_once("../db.php");

/* ===========================================
   DELETE CATEGORY
=========================================== */

if (isset($_POST['action']) && $_POST['action'] == "delete_category") {

    $category_name = trim($_POST['category_name']);

    if ($category_name == "") {

        echo json_encode([
            "status" => false,
            "message" => "Invalid Category"
        ]);

        exit;
    }

    $sql = "DELETE FROM types_of_medical_firm
            WHERE category_name='$category_name'
            AND (
                medical_firm_name IS NULL
                OR medical_firm_name=''
            )";

    if (mysqli_query($conn, $sql)) {

        echo json_encode([
            "status" => true,
            "message" => "Category Deleted Successfully."
        ]);

    } else {

        echo json_encode([
            "status" => false,
            "message" => mysqli_error($conn)
        ]);

    }

    exit;
}

/* ===========================================
   DELETE MEDICAL FIRM
=========================================== */

$id = intval($_POST['id']);

$sql = "DELETE FROM types_of_medical_firm
        WHERE id='$id'";

if (mysqli_query($conn, $sql)) {

    echo json_encode([
        "status" => true,
        "message" => "Medical Firm Deleted Successfully."
    ]);

} else {

    echo json_encode([
        "status" => false,
        "message" => mysqli_error($conn)
    ]);

}

?>