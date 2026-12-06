<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
if (multiadmin_is_authenticated()) {
    header('Location: dashboard.php');
    exit;
}
$notice = '';
if (isset($_GET['expired'])) $notice = 'Your session expired after 30 minutes of inactivity. Please sign in again.';
elseif (isset($_GET['logged_out'])) $notice = 'You have been logged out successfully.';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign In | Multiadmin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--blue:#0875ed;--muted:#929bad}
*{box-sizing:border-box}
html,body{margin:0;min-height:100%;font-family:Inter,Arial,sans-serif}
body{min-height:100vh;overflow-x:hidden}
.auth-layout{min-height:100vh;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(440px,.95fr);position:relative;isolation:isolate;overflow:hidden;background:linear-gradient(135deg,#009bb9 0%,#006b9c 34%,#071b49 70%,#0b1f51 100%)}
.auth-layout:before{content:"";position:absolute;z-index:-1;width:1050px;height:850px;left:18%;top:-410px;border-radius:0 0 48% 48%;background:linear-gradient(135deg,#ffdf00,#ff8700);transform:rotate(38deg)}
.auth-layout:after{content:"";position:absolute;z-index:-1;width:750px;height:750px;right:-300px;bottom:-500px;border-radius:50%;background:rgba(4,19,65,.85)}
.brand-panel{display:flex;align-items:center;padding:8vh 9%;color:#fff}
.brand-mark{display:flex;align-items:center;gap:18px;margin-bottom:25px;font-size:clamp(30px,3vw,46px);font-weight:800;letter-spacing:-1px}
.brand-symbol{width:68px;height:68px;flex-shrink:0;border:5px solid #fff;border-radius:19px;display:grid;place-items:center;font-size:42px}
.brand-copy p{font-size:20px;line-height:1.6;color:rgba(255,255,255,.9)}
.form-panel{display:flex;align-items:center;justify-content:center;padding:42px 7%;position:relative;z-index:1}
.form-inner{width:100%;max-width:680px;min-height:570px;padding:60px 10%;background:#fff;border-radius:20px;box-shadow:0 15px 50px rgba(0,0,0,.12);display:flex;flex-direction:column;justify-content:center}
h1{font-size:32px;color:#20232c;text-align:center;margin:0 0 14px;font-weight:800}
.subtitle{text-align:center;color:var(--muted);font-size:15px;line-height:1.7;margin:0 0 35px}
.rule{border:0;border-top:1px solid #edf0f5;margin:0 0 34px}
.action{width:100%;min-height:59px;border:0;border-radius:11px;background:var(--blue);color:#fff;font-size:17px;font-weight:700;cursor:pointer;transition:.2s}
.action:hover{background:#0867d2}
.action:disabled{opacity:.6;cursor:not-allowed}
.otp-area{display:none;margin-top:26px}
.field-label{display:block;font-size:15px;font-weight:700;color:#424957;margin:0 0 12px}
.otp-input{width:100%;height:59px;border:1px solid #dce2ec;border-radius:11px;background:#edf3ff;padding:0 18px;font-size:22px;letter-spacing:10px;text-align:center;outline:none;margin-bottom:18px}
.otp-input:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(32,133,255,.12)}
.secondary{margin-top:12px;background:#eaf2ff;color:var(--blue)}
.secondary:hover{background:#dceaff;color:#0867d2}
.status{display:none;margin-top:20px;padding:14px 16px;border-radius:10px;font-size:14px;line-height:1.6}
.status.success{display:block;background:#e7f6ed;color:#17643a}
.status.error{display:block;background:#fff0f0;color:#a12626}
.footnote{text-align:center;color:#a0a8b8;font-size:13px;line-height:1.7;margin-top:34px}
@media(max-width:900px){.auth-layout{grid-template-columns:1fr}.brand-panel{display:none}.form-panel{min-height:100vh;padding:28px 20px}.form-inner{max-width:520px;min-height:520px;padding:44px 8%}}
@media(max-width:480px){.form-inner{padding:38px 24px;border-radius:16px}h1{font-size:28px}.subtitle{font-size:14px}}
</style>
</head>
<body>
<div class="auth-layout">
<section class="brand-panel"><div class="brand-copy"><div class="brand-mark"><span class="brand-symbol">✚</span><span>Multi Admin</span></div><p>Secure access to your administration dashboard</p></div></section>
<main class="form-panel"><div class="form-inner">
<h1>Sign In</h1>
<p class="subtitle">Verify your registered administrator email to continue.</p>
<hr class="rule">
<button type="button" id="sendOtpBtn" class="action">Send OTP</button>
<section id="otpArea" class="otp-area">
<label class="field-label" for="otpInput">Enter 6-digit OTP</label>
<input id="otpInput" class="otp-input" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" placeholder="••••••">
<button type="button" id="verifyOtpBtn" class="action">Verify OTP</button>
<button type="button" id="resendOtpBtn" class="action secondary">Resend OTP</button>
</section>
<div id="statusMessage" class="status" role="status" aria-live="polite"><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?></div>
<!--<p class="footnote">Your session automatically ends after 30 minutes of inactivity.</p>-->
</div></main>
</div>
<script>
(function(){
 const send=document.getElementById('sendOtpBtn'),verify=document.getElementById('verifyOtpBtn'),resend=document.getElementById('resendOtpBtn'),area=document.getElementById('otpArea'),input=document.getElementById('otpInput'),status=document.getElementById('statusMessage');
 function message(text,ok){status.textContent=text;status.className='status '+(ok?'success':'error')}
 const notice=status.textContent.trim();if(notice)status.classList.add('error');
 async function post(url,data){const response=await fetch(url,{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded; charset=UTF-8'},body:new URLSearchParams(data||{}),credentials:'same-origin'});let result;try{result=await response.json()}catch(e){throw new Error('Unexpected server response. Check PHP error logs.')}if(!response.ok||!result.status)throw new Error(result.message||'Request failed.');return result}
 async function sendCode(button){button.disabled=true;try{const r=await post('send-otp.php',{});area.style.display='block';send.style.display='none';input.value='';input.focus();message(r.message,true)}catch(e){message(e.message,false);button.disabled=false}}
 send.addEventListener('click',()=>sendCode(send));resend.addEventListener('click',()=>sendCode(resend));
 verify.addEventListener('click',async()=>{const code=input.value.trim();if(!/^\d{6}$/.test(code)){message('Please enter the six-digit OTP.',false);input.focus();return}verify.disabled=true;try{const r=await post('verify-otp.php',{otp:code});message('OTP verified. Opening dashboard...',true);location.replace(r.redirect||'dashboard.php')}catch(e){message(e.message,false);verify.disabled=false}});
 input.addEventListener('input',function(){this.value=this.value.replace(/\D/g,'').slice(0,6)});input.addEventListener('keydown',e=>{if(e.key==='Enter')verify.click()});
})();
</script>
</body>
</html>
