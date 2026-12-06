<?php
include "mainadmin_db_con.php";
$dmy = date("d-m-y | H:i:s");
?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['thought'];
    $cleanedString = str_replace("'", "", $name);
    $auther = $_POST['auther'];
    $from = $_POST['from'];
    $thoughtShowDate = $_POST['thoughtShowDate'];
    $sql = "INSERT INTO today_thought (thought_msg, thought_auther, thought_from, thought_dt, thought_showdate) 
  VALUES ('$cleanedString', '$auther', '$from', '$dmy', '$thoughtShowDate')";

    $result = mysqli_query($con, $sql);
    if ($result) {
        // echo "Your thought has been added successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($con);
    }

}
?>