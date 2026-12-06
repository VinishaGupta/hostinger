<?php
include '../db/mainadmin_db_con.php';
?>
<?php
// Get today's date in 'd-m-Y' format
if (isset($_POST['from']) && (isset($_POST['to']))) {
    $from = $_POST['from'];
    $to = $_POST['to'];
    // Convert the 'from' date to 'd-m-Y' format
    $fromDateTime = DateTime::createFromFormat('Y-m-d', $from);
    $fromFormatted = $fromDateTime->format('d-m-Y');

    // Convert the 'to' date to 'd-m-Y' format
    $toDateTime = DateTime::createFromFormat('Y-m-d', $to);
    $toFormatted = $toDateTime->format('d-m-Y');

    $select = "SELECT * FROM payment WHERE DATE_FORMAT(STR_TO_DATE(added_on, '%d-%m-%Y %H:%i:%s'), '%d-%m-%Y') BETWEEN '$fromFormatted' AND '$toFormatted' ORDER BY pay_id DESC";

    $result = mysqli_query($con, $select);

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
                        <td>' . $row['payment_status'] .'</td>
                        <td>' . $row['amount'] . '</td>
                       
                    </tr>';
        $sr++;
    }
}




?>