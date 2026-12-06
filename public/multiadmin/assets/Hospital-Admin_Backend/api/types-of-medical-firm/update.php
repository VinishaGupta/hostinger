<?php

header('Content-Type: application/json');
require_once("../db.php");

$id = intval($_POST['id']);
$medical_firm_name = mysqli_real_escape_string(
    $conn,
    trim($_POST['medical_firm_name'])
);

if($medical_firm_name==""){

    echo json_encode([
        "status"=>false,
        "message"=>"Medical Firm Name is required."
    ]);

    exit;

}

$sql = "UPDATE types_of_medical_firm
        SET medical_firm_name='$medical_firm_name'
        WHERE id='$id'";

if(mysqli_query($conn,$sql)){

    echo json_encode([
        "status"=>true,
        "message"=>"Medical Firm Updated Successfully."
    ]);

}else{

    echo json_encode([
        "status"=>false,
        "message"=>mysqli_error($conn)
    ]);

}

?>