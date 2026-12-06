<?php

header("Content-Type: application/json");
require_once("../db.php");

$id = $_POST['id'] ?? '';

if($id==""){

    echo json_encode([
        "status"=>"error",
        "message"=>"Invalid Facility"
    ]);

    exit;

}

$row = mysqli_fetch_assoc(

    mysqli_query(
        $conn,
        "SELECT facility_image
        FROM facilities
        WHERE id='$id'"
    )

);

if(!empty($row['facility_image'])){

    $file =
    "../../uploads/facilities/".
    $row['facility_image'];

    if(file_exists($file)){
        unlink($file);
    }

}

mysqli_query(
    $conn,
    "DELETE FROM facilities
    WHERE id='$id'"
);

echo json_encode([
    "status"=>"success",
    "message"=>"Facility Deleted Successfully"
]);