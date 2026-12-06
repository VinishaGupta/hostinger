<?php
include '../db/mainadmin_db_con.php';
?>
<?php

// Get today's date in 'd-m-Y' format
$added_on = date('d-m-Y');


$select = "SELECT * FROM payment WHERE only_date = '$added_on' order by pay_id desc";

$result = mysqli_query($con, $select);
$count = mysqli_num_rows($result);

$sr = 1;
while ($row = mysqli_fetch_array($result)) {
    $id = $row['id'];
    $added_on = $row['added_on'];
    list($date, $time) = explode(' ', $added_on);

    $username = "SELECT user_fname,user_lname from user_register where id='$id'";
    $username_result = mysqli_query($con, $username);
    $username_row = mysqli_fetch_array($username_result);
    $username = $username_row['user_fname'] . " " . $username_row['user_lname'];

    echo ' <tr>
                        <td>' . $sr . '</td>
                        <td>' . htmlspecialchars($date) . ' </td>
                        <td>' . htmlspecialchars($time) . ' </td>
                        <td>' . htmlspecialchars($row['payment_id']) . '</td>
                        <td>' . $id . '</td>
                        <td>' . $username . '</td>
                        <td>' . $row['payment_status'] . '</td>
                        <td>' . $row['amount'] . '</td>
                       
                    </tr>';
    $sr++;
}

?>