<?php

header("Content-Type: application/json");
require_once("../db.php");

$id = $_POST['id'] ?? '';

if($id == ""){

    echo json_encode([
        "status"=>"error",
        "message"=>"Invalid Service"
    ]);

    exit;

}

$row = mysqli_fetch_assoc(

    mysqli_query(

        $conn,

        "SELECT service_image
        FROM services
        WHERE id='$id'"

    )

);

if(!empty($row['service_image'])){

    $file =
    "../../uploads/services/" .
    $row['service_image'];

    if(file_exists($file)){

        unlink($file);

    }

}

mysqli_query(

    $conn,

    "DELETE FROM services
    WHERE id='$id'"

);

echo json_encode([

    "status"=>"success",

    "message"=>"Service Deleted Successfully"

]);