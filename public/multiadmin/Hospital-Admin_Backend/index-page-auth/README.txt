SEPARATE AUTHENTICATION FOR Hospital-Admin_Backend/index.php
=============================================================

This is an independent authentication package. It uses separate session keys
from the other Hospital Admin OTP package, so the two login systems do not
share authentication state.

EXTRACT LOCATION
----------------
Extract the ZIP into public_html. It creates:
public_html/multiadmin/Hospital-Admin_Backend/index-page-auth/

CONFIGURE
---------
Edit:
multiadmin/Hospital-Admin_Backend/index-page-auth/config.php

Set:
- INDEX_AUTH_EMAIL to the fixed administrator email address.
- INDEX_AUTH_SMTP_PASSWORD to your NEW Hostinger SMTP mailbox password.

SMTP uses smtp.hostinger.com, port 587, STARTTLS, and signup@livtara.in as
the sender. PHPMailer is loaded from the existing:
Hospital-Admin_Backend/vendor/phpmailer/phpmailer/src/

PROTECT index.php WITHOUT EDITING IT
------------------------------------
For the original index.php to stay unchanged, Apache/LiteSpeed must route
requests through gate.php.

Open the existing .htaccess in:
public_html/multiadmin/Hospital-Admin_Backend/

Follow the exact rewrite instructions in HTACCESS_RULE.txt. Back up the
existing .htaccess first; do not overwrite existing rewrite rules.

LOGIN
-----
After configuring the rewrite, visit:
https://YOUR-DOMAIN/multiadmin/Hospital-Admin_Backend/index.php

Unauthenticated visitors are redirected to:
.../index-page-auth/login.php

SECURITY SETTINGS
-----------------
- Email OTP: 6 digits
- OTP lifetime: 10 minutes
- Resend cooldown: 60 seconds
- Maximum wrong attempts: 5 per OTP
- Idle session timeout: 30 minutes
- Separate session keys from the other authentication package

LOGOUT
------
Login session can be cleared at:
.../index-page-auth/logout.php

IMPORTANT
---------
The rewrite rule is required. Uploading this ZIP alone does not protect index.php.
Do not test before backing up the existing .htaccess file.


AUTOMATIC AND MANUAL LOGOUT
---------------------------
After a successful login, the dashboard response includes a Logout button
at the top-right. Clicking it ends this dashboard's authentication and
returns to the Sign In page.

If there is no mouse, keyboard, touch, click, or scroll activity for 30
minutes, the browser automatically redirects to logout.php and ends the
dashboard login. The server-side gate.php also enforces the 30-minute
inactivity limit on every dashboard request.

The logout endpoint clears only this dashboard's separate session keys;
it does not destroy unrelated PHP session data used elsewhere on the site.
