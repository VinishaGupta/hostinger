<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
if($_SERVER['REQUEST_METHOD']!=='POST') index_auth_json(405,['status'=>false,'message'=>'Invalid request method.']);
$otp=trim((string)($_POST['otp']??''));
if(!preg_match('/^\d{6}$/',$otp)) index_auth_json(400,['status'=>false,'message'=>'Enter the six-digit OTP.']);
$hash=$_SESSION['hospital_index_otp_hash']??'';
$created=(int)($_SESSION['hospital_index_otp_time']??0);
$attempts=(int)($_SESSION['hospital_index_otp_attempts']??0);
if(!$hash||!$created||time()-$created>INDEX_AUTH_OTP_TTL){
    unset($_SESSION['hospital_index_otp_hash'],$_SESSION['hospital_index_otp_time'],$_SESSION['hospital_index_pending']);
    index_auth_json(400,['status'=>false,'message'=>'OTP expired or not found. Request a new OTP.']);
}
if($attempts>=INDEX_AUTH_MAX_ATTEMPTS){
    unset($_SESSION['hospital_index_otp_hash'],$_SESSION['hospital_index_otp_time'],$_SESSION['hospital_index_pending']);
    index_auth_json(429,['status'=>false,'message'=>'Too many incorrect attempts. Request a new OTP.']);
}
if(!password_verify($otp,$hash)){
    $_SESSION['hospital_index_otp_attempts']=$attempts+1;
    index_auth_json(400,['status'=>false,'message'=>'Incorrect OTP. Please try again.']);
}
session_regenerate_id(true);
unset($_SESSION['hospital_index_otp_hash'],$_SESSION['hospital_index_otp_time'],$_SESSION['hospital_index_otp_attempts'],$_SESSION['hospital_index_pending']);
$_SESSION['hospital_index_authenticated']=true;
$_SESSION['hospital_index_email']=INDEX_AUTH_EMAIL;
$_SESSION['hospital_index_last_activity']=time();
index_auth_json(200,['status'=>true,'message'=>'Email verified.','redirect'=>'../index.php']);
