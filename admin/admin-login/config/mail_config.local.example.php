<?php

declare(strict_types=1);

/**
 * Copy this file to mail_config.local.php in the same folder and fill in values.
 * Do not commit mail_config.local.php if it contains secrets.
 */

return [
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_secure' => 'tls',
    'smtp_user' => 'your-email@gmail.com',
    'smtp_pass' => 'your-app-password',
    'from_email' => 'your-email@gmail.com',
    'from_name' => 'Password Reset',

    // If you see "SMTP connect() failed" on XAMPP/Windows, try true (dev only; less secure).
    // Better fix: set openssl.cafile in php.ini to curl's cacert.pem (see PHPMailer troubleshooting).
    'smtp_relaxed_ssl' => true,

    // If 587 keeps failing, try: port 465, smtp_secure 'ssl'
];
