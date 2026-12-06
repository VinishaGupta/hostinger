
<?php
declare(strict_types=1);

/*
 * Multiadmin Email OTP Configuration
 */

// Fixed administrator email (OTP recipient)
const MULTIADMIN_OTP_EMAIL = 'vinishasgupta@gmail.com';

// SMTP Configuration
const MULTIADMIN_SMTP_HOST = 'smtp.hostinger.com';
const MULTIADMIN_SMTP_PORT = 587;
const MULTIADMIN_SMTP_USERNAME = 'signup@livtara.in';
const MULTIADMIN_SMTP_PASSWORD = '>b37yCrLHY';
const MULTIADMIN_SMTP_FROM_EMAIL = 'signup@livtara.in';
const MULTIADMIN_SMTP_FROM_NAME = 'Hospital Administration';

// OTP Settings
const MULTIADMIN_OTP_TTL = 600;          // 10 minutes
const MULTIADMIN_OTP_RESEND_WAIT = 60;   // 60 seconds
const MULTIADMIN_OTP_MAX_ATTEMPTS = 5;

// Session Settings
const MULTIADMIN_IDLE_TIMEOUT = 1800;    // 30 minutes inactivity
