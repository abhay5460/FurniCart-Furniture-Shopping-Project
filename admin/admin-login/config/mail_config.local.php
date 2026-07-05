<?php

declare(strict_types=1);

/**
 * Replace the placeholders below with your real Gmail (or other SMTP) credentials.
 * For Gmail: use an App Password (Google Account → Security → 2-Step Verification → App passwords),
 * not your normal Gmail password.
 */

return [
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_secure' => 'tls',
    'smtp_user' => 'gajjarabhay82@gmail.com',
    'smtp_pass' => 'jzqycsgsvofoguty',
    'from_email' => 'gajjarabhay82@gmail.com',
    'from_name' => 'Password Reset',

    // Fixes many "SMTP connect() failed" cases on XAMPP/Windows (TLS verification).
    'smtp_relaxed_ssl' => true,
];
