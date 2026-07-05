<?php

declare(strict_types=1);

/**
 * SMTP settings: copy mail_config.local.example.php to mail_config.local.php
 * in this directory, or set environment variables ADMIN_SMTP_*.
 */

$relaxed = getenv('ADMIN_SMTP_RELAXED_SSL');
$defaults = [
    'smtp_host' => getenv('ADMIN_SMTP_HOST') ?: 'smtp.gmail.com',
    'smtp_port' => (int) (getenv('ADMIN_SMTP_PORT') ?: 587),
    'smtp_secure' => getenv('ADMIN_SMTP_SECURE') ?: 'tls',
    'smtp_user' => getenv('ADMIN_SMTP_USER') ?: '',
    'smtp_pass' => getenv('ADMIN_SMTP_PASS') ?: '',
    'from_email' => getenv('ADMIN_SMTP_FROM') ?: '',
    'from_name' => getenv('ADMIN_SMTP_FROM_NAME') ?: 'Password Reset',
    // Set true on XAMPP/Windows if connect fails (TLS verify); prefer fixing php.ini openssl.cafile long-term
    'smtp_relaxed_ssl' => $relaxed !== false && $relaxed !== '' ? filter_var($relaxed, FILTER_VALIDATE_BOOLEAN) : false,
    'smtp_timeout' => (int) (getenv('ADMIN_SMTP_TIMEOUT') ?: 30),
];

$local = __DIR__ . '/mail_config.local.php';
if (is_file($local)) {
    $loaded = require $local;
    if (is_array($loaded)) {
        return array_merge($defaults, $loaded);
    }
}

if ($defaults['from_email'] === '' && $defaults['smtp_user'] !== '') {
    $defaults['from_email'] = $defaults['smtp_user'];
}

return $defaults;
