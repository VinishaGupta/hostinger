<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

if (index_auth_valid()) {
    header('Location: ../index.php');
    exit;
}

$notice = '';
if (isset($_GET['expired'])) {
    $notice = 'Your session expired after 30 minutes of inactivity. Please sign in again.';
} elseif (isset($_GET['logged_out'])) {
    $notice = 'You have been logged out successfully.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign In | Hospital Administration</title>
<style>

:root {
    --navy: #071b49;
    --blue: #2085ff;
    --muted: #9299aa;
}

* {
    box-sizing: border-box;
}

html, body {
    margin: 0;
    min-height: 100%;
    font-family: Inter, Arial, Helvetica, sans-serif;
}

body {
    min-height: 100vh;
    background: #0799b5;
    overflow-x: hidden;
}

.auth-layout {
    min-height: 100vh;
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(480px, 0.95fr);
    position: relative;
    overflow: hidden;
    isolation: isolate;
    background: linear-gradient(
        135deg,
        #009bb9 0%,
        #006b9c 34%,
        #071b49 70%,
        #0b1f51 100%
    );
}

/* Orange decorative background */
.auth-layout::before {
    content: "";
    position: absolute;
    z-index: -1;
    width: 1050px;
    height: 850px;
    left: 18%;
    top: -410px;
    border-radius: 0 0 48% 48%;
    background: linear-gradient(135deg, #ffdf00, #ff8700);
    transform: rotate(38deg);
    pointer-events: none;
}

/* Navy decorative background */
.auth-layout::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 750px;
    height: 750px;
    right: -300px;
    bottom: -500px;
    border-radius: 50%;
    background: rgba(4, 19, 65, .85);
    pointer-events: none;
}

/* Left branding */
.brand-panel {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    padding: 8vh 9%;
    background: transparent;
    color: #fff;
}

.brand-copy {
    color: #fff;
    max-width: 540px;
}

.brand-mark {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 25px;
    font-size: clamp(30px, 3vw, 46px);
    font-weight: 800;
    letter-spacing: -1px;
    line-height: 1.2;
}

.brand-symbol {
    width: 68px;
    height: 68px;
    flex-shrink: 0;
    border: 5px solid #fff;
    border-radius: 19px;
    display: grid;
    place-items: center;
    font-size: 42px;
    line-height: 1;
}

.brand-copy p {
    font-size: 20px;
    line-height: 1.6;
    color: rgba(255,255,255,.9);
    margin: 15px 0 0;
}

/* Right panel */
.form-panel {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 45px 7%;
    background: transparent;
    position: relative;
    z-index: 1;
}

/* White sign-in card */
.form-inner {
    width: 100%;
    max-width: 680px;
    padding: 65px 10%;
    min-height: 570px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 15px 50px rgba(0,0,0,.12);
    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* Heading */
h1 {
    font-size: 32px;
    color: #20232c;
    text-align: center;
    margin: 0 0 14px;
    font-weight: 800;
}

.subtitle {
    text-align: center;
    color: var(--muted);
    font-size: 15px;
    line-height: 1.7;
    margin: 0 0 35px;
}

.rule {
    border: 0;
    border-top: 1px solid #edf0f5;
    margin: 0 0 38px;
}

/* OTP label */
.field-label {
    display: block;
    font-size: 15px;
    font-weight: 700;
    color: #424957;
    margin: 0 0 12px;
}

/* Buttons */
.action {
    width: 100%;
    min-height: 59px;
    border: 0;
    border-radius: 11px;
    background: var(--blue);
    color: #fff;
    font-size: 17px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.action:hover {
    background: #0875f5;
    box-shadow: 0 5px 15px rgba(32,133,255,.2);
}

.action:disabled {
    opacity: .6;
    cursor: not-allowed;
}

/* OTP section */
.otp-area {
    display: none;
    margin-top: 28px;
}

.otp-input {
    width: 100%;
    height: 59px;
    border: 1px solid #dce2ec;
    border-radius: 11px;
    background: #edf3ff;
    padding: 0 18px;
    font-size: 22px;
    letter-spacing: 10px;
    text-align: center;
    outline: none;
    margin-bottom: 18px;
}

.otp-input:focus {
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(32,133,255,.12);
}

/* Resend button */
.secondary {
    margin-top: 12px;
    background: #eaf2ff;
    color: var(--blue);
}

.secondary:hover {
    background: #dceaff;
    color: #0875f5;
    box-shadow: none;
}

/* Status messages */
.status {
    display: none;
    margin-top: 20px;
    padding: 14px 16px;
    border-radius: 10px;
    font-size: 14px;
    line-height: 1.6;
}

.status.success {
    display: block;
    background: #e7f6ed;
    color: #17643a;
}

.status.error {
    display: block;
    background: #fff0f0;
    color: #a12626;
}

/* Footer */
.footnote {
    text-align: center;
    color: #a0a8b8;
    font-size: 13px;
    line-height: 1.7;
    margin-top: 38px;
}

/* Responsive */
@media(max-width: 900px) {
    .auth-layout {
        grid-template-columns: 1fr;
    }

    .brand-panel {
        display: none;
    }

    .form-panel {
        min-height: 100vh;
        padding: 32px 22px;
    }

    .form-inner {
        max-width: 520px;
        min-height: 520px;
        padding: 45px 8%;
    }
}

@media(max-width: 480px) {
    .form-inner {
        padding: 40px 24px;
        border-radius: 16px;
    }

    h1 {
        font-size: 28px;
    }

    .subtitle {
        font-size: 14px;
    }
}

</style>
</head>
<body>
<div class="auth-layout">
    <section class="brand-panel" aria-label="Hospital Administration">
        <div class="brand-copy">
            <div class="brand-mark"><span class="brand-symbol">✚</span><span>Hospital Administration</span></div>
            <p>Secure access to hospital master data</p>
        </div>
    </section>

    <main class="form-panel">
        <div class="form-inner">
            <h1>Sign In</h1>
            <p class="subtitle">Verify your administrator email to access the Hospital Administration dashboard.</p>
            <hr class="rule">

            <button type="button" id="sendOtpBtn" class="action">Send OTP</button>

            <section id="otpArea" class="otp-area">
                <label class="field-label" for="otpInput">Enter OTP</label>
                <input id="otpInput" class="otp-input" type="text" inputmode="numeric"
                       autocomplete="one-time-code" maxlength="6" placeholder="••••••">
                <button type="button" id="verifyOtpBtn" class="action" style="margin-top:18px">Verify OTP</button>
                <button type="button" id="resendOtpBtn" class="action secondary">Resend OTP</button>
            </section>

            <div id="statusMessage" class="status" role="status" aria-live="polite"><?php
                echo htmlspecialchars($notice, ENT_QUOTES, 'UTF-8');
            ?></div>
            <p class="footnote">For security, your session automatically ends after 30 minutes of inactivity.</p>
        </div>
    </main>
</div>

<script>
(function () {
    const sendButton = document.getElementById('sendOtpBtn');
    const verifyButton = document.getElementById('verifyOtpBtn');
    const resendButton = document.getElementById('resendOtpBtn');
    const otpArea = document.getElementById('otpArea');
    const otpInput = document.getElementById('otpInput');
    const statusBox = document.getElementById('statusMessage');

    function showStatus(message, success) {
        statusBox.textContent = message;
        statusBox.className = 'status ' + (success ? 'success' : 'error');
    }

    const initialNotice = statusBox.textContent.trim();
    if (initialNotice) statusBox.classList.add('error');

    async function postAuth(endpoint, values) {
        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded; charset=UTF-8'},
            body: new URLSearchParams(values || {}),
            credentials: 'same-origin'
        });
        let data;
        try { data = await response.json(); }
        catch (e) { throw new Error('Server returned an unexpected response. Check PHP configuration and error logs.'); }
        if (!response.ok || !data.status) throw new Error(data.message || 'Request failed. Please try again.');
        return data;
    }

    async function sendOtp(isResend) {
        const button = isResend ? resendButton : sendButton;
        button.disabled = true;
        try {
            const result = await postAuth('send-otp.php', {});
            otpArea.style.display = 'block';
            sendButton.style.display = 'none';
            otpInput.value = '';
            otpInput.focus();
            showStatus(result.message || 'OTP sent to the configured administrator email.', true);
        } catch (error) {
            showStatus(error.message, false);
            button.disabled = false;
        } finally {
            if (isResend) resendButton.disabled = false;
        }
    }

    sendButton.addEventListener('click', () => sendOtp(false));
    resendButton.addEventListener('click', () => sendOtp(true));

    verifyButton.addEventListener('click', async function () {
        const otp = otpInput.value.trim();
        if (!/^\d{6}$/.test(otp)) {
            showStatus('Please enter the 6-digit OTP.', false);
            otpInput.focus();
            return;
        }
        verifyButton.disabled = true;
        try {
            const result = await postAuth('verify-otp.php', {otp: otp});
            showStatus('OTP verified. Opening dashboard...', true);
            window.location.replace(result.redirect || '../index.php');
        } catch (error) {
            showStatus(error.message, false);
            verifyButton.disabled = false;
        }
    });

    otpInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
    });
    otpInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') verifyButton.click();
    });
})();
</script>
</body>
</html>

