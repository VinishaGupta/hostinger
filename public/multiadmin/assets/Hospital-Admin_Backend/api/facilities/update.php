<?php

header("Content-Type: application/json");
require_once("../db.php");

$id = $_POST['id'] ?? '';
$facility_name = trim($_POST['facility_name'] ?? '');
$description = trim($_POST['description'] ?? '');

if($id == "" || $facility_name == ""){
    echo json_encode([
        "status"=>"error",
        "message"=>"Required fields missing."
    ]);
    exit;
}

$imageSql = "";

if(isset($_FILES['image']) && $_FILES['image']['error']==0){

    $uploadDir = "../../uploads/facilities/";

    if(!file_exists($uploadDir)){
        mkdir($uploadDir,0777,true);
    }

    $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

    $imageName = time()."_".rand(1000,9999).".".$extension;

    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        $uploadDir.$imageName
    );

    $old = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT facility_image
             FROM facilities
             WHERE id='$id'"
        )
    );

    if(!empty($old['facility_image'])){

        $oldFile =
            "../../uploads/facilities/".$old['facility_image'];

        if(file_exists($oldFile)){
            unlink($oldFile);
        }

    }

    $imageSql = ", facility_image=?";
}

if($imageSql==""){

    $stmt = $conn->prepare(
        "UPDATE facilities
        SET
        facility_name=?,
        facility_description=?
        WHERE id=?"
    );

    $stmt->bind_param(
        "ssi",
        $facility_name,
        $description,
        $id
    );

}else{

    $stmt = $conn->prepare(
        "UPDATE facilities
        SET
        facility_name=?,
        facility_description=?,
        facility_image=?
        WHERE id=?"
    );

    $stmt->bind_param(
        "sssi",
        $facility_name,
        $description,
        $imageName,
        $id
    );

}

if($stmt->execute()){

    echo json_encode([
        "status"=>"success",
        "message"=>"Facility Updated Successfully"
    ]);

}else{

    echo json_encode([
        "status"=>"error",
        "message"=>$conn->error
    ]);

}