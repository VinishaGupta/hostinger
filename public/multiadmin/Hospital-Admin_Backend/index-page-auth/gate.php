<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$authBase = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/\\');

$loginUrl = $authBase . '/login.php';

if (empty($_SESSION['hospital_index_authenticated'])) {
    header('Location: ' . $loginUrl);
    exit;
}

$lastActivity = (int)($_SESSION['hospital_index_last_activity'] ?? 0);

if ($lastActivity <= 0 || (time() - $lastActivity) >= INDEX_AUTH_IDLE_TIMEOUT) {
    index_auth_clear();
    header('Location: ' . $loginUrl . '?expired=1');
    exit;
}

// Refresh the server-side inactivity timestamp for this authenticated request.
$_SESSION['hospital_index_last_activity'] = time();

// Render the existing dashboard unchanged, then add the logout control and
// inactivity timer to its HTML response.
ob_start();
require dirname(__DIR__) . '/index.php';
$html = ob_get_clean();

$logoutUrl = $authBase . '/logout.php';

$logoutUi = '
<style>
#hospitalAdminLogoutControl {
    position: fixed;
    top: 18px;
    right: 22px;
    z-index: 999999;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 17px;
    border: 0;
    border-radius: 9px;
    background: #dc3545;
    color: #fff;
    font: 600 14px Arial, sans-serif;
    text-decoration: none;
    box-shadow: 0 3px 12px rgba(0,0,0,.18);
    cursor: pointer;
}
#hospitalAdminLogoutControl:hover { background: #bb2d3b; color: #fff; }
#hospitalAdminSessionNotice {
    position: fixed;
    right: 22px;
    top: 68px;
    z-index: 999998;
    padding: 7px 11px;
    border-radius: 7px;
    background: rgba(17,24,39,.88);
    color: #fff;
    font: 12px Arial, sans-serif;
}
@media(max-width:600px) {
    #hospitalAdminLogoutControl { top: 10px; right: 10px; padding: 9px 12px; }
    #hospitalAdminSessionNotice { top: 54px; right: 10px; }
}
</style>
<a id="hospitalAdminLogoutControl" href="' . htmlspecialchars($logoutUrl, ENT_QUOTES, 'UTF-8') . '">↪ Logout</a>
<div id="hospitalAdminSessionNotice" aria-live="polite">Auto logout after 30 minutes of inactivity</div>
<script>
(function () {
    const logoutUrl = ' . json_encode($logoutUrl) . ';
    const idleLimit = 30 * 60 * 1000;
    let idleTimer = null;

    function resetIdleTimer() {
        if (idleTimer) window.clearTimeout(idleTimer);
        idleTimer = window.setTimeout(function () {
            window.location.replace(logoutUrl + "?reason=timeout");
        }, idleLimit);
    }

    ["pointerdown", "keydown", "touchstart", "scroll", "click", "mousemove"].forEach(function (eventName) {
        document.addEventListener(eventName, resetIdleTimer, { passive: true });
    });

    resetIdleTimer();
})();
</script>
';

if (stripos($html, '</body>') !== false) {
    $html = preg_replace('/<\/body>/i', $logoutUi . "\n</body>", $html, 1);
} else {
    $html .= $logoutUi;
}

echo $html;
