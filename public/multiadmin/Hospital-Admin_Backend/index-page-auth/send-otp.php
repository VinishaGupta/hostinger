<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') index_auth_json(405, ['status'=>false,'message'=>'Invalid request method.']);
if (INDEX_AUTH_EMAIL === 'REPLACE_WITH_YOUR_ADMIN_EMAIL' || INDEX_AUTH_SMTP_PASSWORD === 'REPLACE_WITH_NEW_HOSTINGER_SMTP_PASSWORD') {
    index_auth_json(500, ['status'=>false,'message'=>'Configure the admin email and new SMTP password in config.php.']);
}
$now=time();
$last=(int)($_SESSION['hospital_index_otp_sent_at']??0);
if($last && $now-$last<INDEX_AUTH_RESEND_WAIT) index_auth_json(429,['status'=>false,'message'=>'Please wait before requesting another OTP.']);

$src = dirname(__DIR__, 2) . '/PHPMailer/src/';
foreach(['Exception.php','PHPMailer.php','SMTP.php'] as $f){
    if(!is_file($src.$f)) index_auth_json(500,['status'=>false,'message'=>'PHPMailer was not found at the expected vendor path.']);
    require_once $src.$f;
}
$otp=(string)random_int(100000,999999);
$mail=new PHPMailer\PHPMailer\PHPMailer(true);
try{
    $mail->isSMTP();$mail->Host=INDEX_AUTH_SMTP_HOST;$mail->SMTPAuth=true;
    $mail->Username=INDEX_AUTH_SMTP_USERNAME;$mail->Password=INDEX_AUTH_SMTP_PASSWORD;
    $mail->SMTPSecure=PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;$mail->Port=INDEX_AUTH_SMTP_PORT;$mail->Timeout=30;
    $mail->setFrom(INDEX_AUTH_FROM_EMAIL,INDEX_AUTH_FROM_NAME);$mail->addAddress(INDEX_AUTH_EMAIL);
    $mail->isHTML(true);$mail->CharSet='UTF-8';$mail->Subject='Hospital Administration Dashboard OTP';
    $safe=htmlspecialchars($otp,ENT_QUOTES,'UTF-8');
    $mail->Body='<div style="font-family:Arial,sans-serif;max-width:560px;margin:20px auto;padding:28px;border:1px solid #e5e7eb;border-radius:12px"><h2 style="color:#174a91">Hospital Administration</h2><p>Your login verification code is:</p><div style="font-size:32px;font-weight:bold;letter-spacing:8px;text-align:center;padding:18px;background:#f1f5f9;border-radius:8px">'.$safe.'</div><p>This OTP expires in 10 minutes. Do not share it.</p></div>';
    $mail->AltBody="Hospital Administration OTP: {$otp}. It expires in 10 minutes.";
    $mail->send();
    $_SESSION['hospital_index_otp_hash']=password_hash($otp,PASSWORD_DEFAULT);
    $_SESSION['hospital_index_otp_time']=$now;
    $_SESSION['hospital_index_otp_attempts']=0;
    $_SESSION['hospital_index_otp_sent_at']=$now;
    $_SESSION['hospital_index_pending']=true;
    index_auth_json(200,['status'=>true,'message'=>'OTP sent to the configured administrator email.']);
}catch(Throwable $e){
    error_log('Hospital index OTP mail error: '.$e->getMessage());
    index_auth_json(500,['status'=>false,'message'=>'Unable to send OTP. Check SMTP configuration and server error logs.']);
}
