UPDATED PACKAGE: SIGN-IN + AUTO LOGOUT + MANUAL LOGOUT

Upload/replace the files inside this index-page-auth folder at:
public_html/multiadmin/Hospital-Admin_Backend/index-page-auth/

Features:
- Metronic-style Sign In page.
- Send OTP button; OTP input appears after successful send.
- Verify OTP and redirect to ../index.php.
- Automatic logout after 30 minutes of inactivity.
- Visible Logout button injected at the top-right of the dashboard.
- Logout clears only this dashboard's authentication session keys.

Keep config.php configured with the fixed administrator email and NEW Hostinger
SMTP password. The existing Hospital-Admin_Backend/.htaccess rewrite rule is
still required to route index.php through gate.php.

Note: the inactivity timer resets on pointer, keyboard, touch, click, scroll,
and mouse movement. The server-side timeout is also checked by gate.php.
