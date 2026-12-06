<?php
include "mainadmin_db_con.php";
$dmy = date("d-m-y | H:i:s");
?>

<?php

// Get text data
$message = $_POST['message'];
$subject = $_POST['subject'];
$festShowDate = $_POST['festShowDate'];
// echo $files = $_FILES['file'];
// // Handle file upload
// if (isset($_FILES['file'])) {
//     $file = $_FILES['file'];

//     // Define the directory to save the uploaded file
//     $uploadDir = "uploads/";
//     $filePath = $uploadDir . basename($file["name"]);

//     // Move the uploaded file to the specified directory
//     if (move_uploaded_file($file["tmp_name"], $filePath)) {
//         // Insert data into database
$sql = "INSERT INTO today_festival (fest_subject, fest_msg,fest_dt,fest_showdate) VALUES (?,?,?,?)";
$stmt = $con->prepare($sql);
$stmt->bind_param("ssss", $subject, $message, $dmy, $festShowDate);

if ($stmt->execute()) {
    echo "Data successfully inserted!";
}
?>