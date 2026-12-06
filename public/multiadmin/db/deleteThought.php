<?php
include "mainadmin_db_con.php";
$dmy = date("d-m-y | H:i:s");
?>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['checked'];
   
    $sql = "DELETE FROM today_thought WHERE thought_id ='$id'";
    $result = mysqli_query($con, $sql);
    if ($result) {
        echo "Your thought has been deleted successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($con);
    }

}
?>