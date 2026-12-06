<?php
include "mainadmin_db_con.php";
$dmy = date("d-m-y | H:i:s");
?>
<?php
session_start();  // Start the session

if (isset($_POST['content'])) {
    $content = $_POST['content'];

    // Insert the data into the database
    $sql = "INSERT INTO instruction_method (instruction_method_msg, instruction_method_dt) 
            VALUES ('$content', '$dmy')";

    $result = mysqli_query($con, $sql);

    if ($result) {
        // On success, set a session message and redirect
        // $_SESSION['msg'] = "Successfully inserted the information.";
        // $_SESSION['msg_type'] = "success";  // Optional: Store message type for success
    } else {
        // On failure, set a session message and redirect
        // $_SESSION['msg'] = "Error inserting the information.";
        // $_SESSION['msg_type'] = "error";  // Optional: Store message type for error
    }

    // Redirect to the target page
    header("location: ../instructionandmethodNote.php");
    exit();  // Always exit after a redirect to prevent further execution
}
?>