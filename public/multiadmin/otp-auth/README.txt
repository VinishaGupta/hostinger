MULTIADMIN EMAIL OTP ADD-ON
============================

WHAT THIS ZIP CONTAINS
----------------------
This is an add-on package for the existing public_html/multiadmin folder.
It does NOT replace or include your existing multiadmin/index.php,
sign_in.php, dashboards, database, pages, or other project files.

EXTRACT
-------
Extract the folder named "multiadmin" from this ZIP into public_html.
If your hosting panel asks to merge folders, choose merge. It should create:

public_html/multiadmin/otp-auth/

Your existing multiadmin/index.php is not modified.

CONFIGURE EMAIL
---------------
Open:
public_html/multiadmin/otp-auth/config.php

Set these values:
1. MULTIADMIN_OTP_EMAIL = the one fixed admin mailbox that receives OTPs.
2. MULTIADMIN_SMTP_USERNAME = your Hostinger sender mailbox.
3. MULTIADMIN_SMTP_PASSWORD = the NEW password for that mailbox.
4. MULTIADMIN_SMTP_FROM_EMAIL = the same sender mailbox.

SMTP defaults:
Host: smtp.hostinger.com
Port: 587
Encryption: STARTTLS

SECURITY: A previous project archive contained an SMTP password in plain text.
Rotate that password in Hostinger before configuring this package. Do not paste
the new password into chat or commit config.php to a public repository.

PHPMailer LOCATION
------------------
The code expects the existing PHPMailer library at:
public_html/multiadmin/PHPMailer/src/

Required files:
Exception.php
PHPMailer.php
SMTP.php

LOGIN URL
---------
After configuring config.php, open:
https://YOUR-DOMAIN/multiadmin/otp-auth/login.php

Flow:
Send OTP -> receive email -> enter six-digit OTP -> verify -> dashboard.

DASHBOARD WRAPPER
-----------------
After successful verification, the package opens:
public_html/multiadmin/otp-auth/dashboard.php

That wrapper loads your existing:
public_html/multiadmin/index.php

It does not edit that existing file. It adds a base URL so relative assets and
links resolve from /multiadmin/, and adds a Logout button plus 30-minute
inactivity timeout.

IMPORTANT ACCESS-CONTROL LIMITATION
-----------------------------------
Because the existing index.php must remain untouched, directly visiting
https://YOUR-DOMAIN/multiadmin/index.php can still bypass this add-on unless
you configure a server rewrite or add the auth check to protected pages.

For every other PHP page that must require OTP, add this immediately after
the opening <?php tag:

require_once __DIR__ . '/otp-auth/auth-check.php';

For PHP pages in subfolders, adjust the relative path. Example for a page one
folder below multiadmin:

require_once dirname(__DIR__) . '/otp-auth/auth-check.php';

Do not add the include to otp-auth files or PHPMailer files.

If you need the existing /multiadmin/index.php URL itself to enforce OTP while
keeping its PHP source unchanged, ask for a rewrite rule tailored to your
existing .htaccess. Back up the current .htaccess before changing it.

OTP SETTINGS
------------
OTP length: 6 digits
OTP expiry: 10 minutes
Resend cooldown: 60 seconds
Incorrect attempts: maximum 5 per OTP
Idle timeout: 30 minutes
Authentication: email OTP only (no password)
