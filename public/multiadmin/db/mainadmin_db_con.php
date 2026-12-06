<?php 
ob_start();
error_reporting(0);
ini_set('display_errors', 0);
date_default_timezone_set('Asia/Kolkata');
$con = mysqli_connect('localhost','u117643329_multidigibooks','Multi#@123!') or die ("NOT CONNECTED TO SERVER");
// $con = mysqli_connect('localhost','root','') or die ("NOT CONNECTED TO SERVER");
mysqli_select_db($con,"u117643329_multidigibooks")  or die ("NOT CONNECTED TO DATABASE");

session_start();

$yesjiURL = 'https://yesji.in/';


?>