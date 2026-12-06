<?php

include '../db/mainadmin_db_con.php';

$sql = "
SELECT
    p.*,
    a.aadhaar_number
FROM user_profileinfo p
LEFT JOIN user_aadhaar a
    ON p.user_id = a.user_id
";

$result = mysqli_query($con, $sql);

$users = [];

while($row = mysqli_fetch_assoc($result))
{
    $users[] = [

    "id" => $row['user_id'],

    "firstName" => $row['first_name'],
    "middleName" => $row['middle_name'],
    "lastName" => $row['last_name'],

    "email" => $row['email'],
    "contact" => $row['phone'],
    "aadhaar" => $row['aadhaar_number'],

    "fatherName" => $row['father_name'],
    "motherName" => $row['mother_name'],

    "husbandName" => $row['husband_name'],
    "wifeName" => $row['wife_name'],

    "gender" => $row['gender'],

    "age" => $row['age'],
    "dob" => $row['dob'],

    "timeOfBirth" => $row['birth_time'],
    "placeOfBirth" => $row['birth_place'],

    "hospitalName" => $row['hospital_name'],

    "maritalStatus" => $row['marital_status'],
    "marriageDate" => $row['marriage_date']

];
}

header('Content-Type: application/json');
echo json_encode($users);