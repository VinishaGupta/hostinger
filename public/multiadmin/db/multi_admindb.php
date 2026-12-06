<?php
include "mainadmin_db_con.php";
$dmy = date("d-m-y | H:i:s");
?>
<!--  Login  Multiadmin-->
<?php
if (isset($_POST['admin_submit'])) {
    if (isset($_POST['admin_email']) && isset($_POST['admin_pass'])) {

        $admin_email = $_POST['admin_email'];
        $admin_pass = $_POST['admin_pass'];

        $selUser = "SELECT * FROM multiadmin_login WHERE multiadmin_email='$admin_email' AND multiadmin_password='$admin_pass'";
        $sqlUser = mysqli_query($con, $selUser);
        $rowUser = mysqli_fetch_assoc($sqlUser);

        session_start();
        if (($rowUser['multiadmin_email'] == $admin_email) && ($rowUser['multiadmin_password'] == $admin_pass)) {

            $_SESSION['multiadmin_id'] = $rowUser['multiadmin_id'];
            $_SESSION['multiadmin_email'] = $rowUser['multiadmin_email'];
            $_SESSION['loginmsg'] = "Login Successful!";

            // Redirect to index page
            header("location: ../index.php");
            exit();

        } else {
            $_SESSION['loginerr'] = "Invalid Username Or Password!";

            // Redirect to sign-in page
            header("location: ../sign_in.php");
            exit();
        }
    }
}
