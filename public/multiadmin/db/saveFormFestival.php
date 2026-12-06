<?php
include "mainadmin_db_con.php";
$dmy = date("d-m-y | H:i:s");
?>
<?php

// Get text data 
$content = $_POST['content'];
$subject = $_POST['subjectName'];
$festShowDate = $_POST['subjectDate'];
//
$sql = "INSERT INTO today_festival (fest_subject, fest_msg,fest_dt,fest_showdate) VALUES (?,?,?,?)";
$stmt = $con->prepare($sql);
$stmt->bind_param("ssss", $subject, $content, $dmy, $festShowDate);

if ($stmt->execute()) {
    echo "Data successfully inserted!";
}


?>