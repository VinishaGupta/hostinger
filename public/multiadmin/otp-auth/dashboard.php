<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
multiadmin_require_auth();

/*
 * Display the existing multiadmin/index.php without editing that file.
 * The base URL keeps its relative CSS, JS, image and page links rooted at
 * /multiadmin/. If your installation uses a different folder name, update it.
 */
$baseUrl = '/multiadmin/';
$existingDashboard = dirname(__DIR__) . '/index.php';

if (!is_file($existingDashboard)) {
    http_response_code(500);
    exit('The existing multiadmin/index.php was not found.');
}

ob_start();
require $existingDashboard;
$html = ob_get_clean();

if (!is_string($html)) {
    http_response_code(500);
    exit('Dashboard HTML is invalid.');
}

// Keep relative CSS, JS, and image paths rooted at /multiadmin/
$baseTag = '<base href="' . htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') . '">';
if (stripos($html, '<head>') !== false) {
    $html = preg_replace('/<head\b[^>]*>/i', '$0' . $baseTag, $html, 1);
} else {
    $html = $baseTag . $html;
}

// Point existing Metronic Sign Out link to OTP logout
$logoutUrl = '/multiadmin/otp-auth/logout.php';
$html = str_replace(
    'href="authentication/layouts/corporate/sign-in.html"',
    'href="' . htmlspecialchars($logoutUrl, ENT_QUOTES, 'UTF-8') . '"',
    $html
);

// 30-minute client-side inactivity auto-logout (no floating button)
$timeoutScript = '
<script>
(function(){
  const url = ' . json_encode($logoutUrl) . ';
  const limit = 30 * 60 * 1000;
  let timer;
  function reset() {
    clearTimeout(timer);
    timer = setTimeout(function() {
      location.replace(url + "?reason=timeout");
    }, limit);
  }
  ["pointerdown", "keydown", "touchstart", "scroll", "click", "mousemove"].forEach(function(e) {
    document.addEventListener(e, reset, { passive: true });
  });
  reset();
})();
</script>';

if (stripos($html, '</body>') !== false) {
    $html = preg_replace('/<\/body>/i', $timeoutScript . '</body>', $html, 1);
} else {
    $html .= $timeoutScript;
}

echo $html;