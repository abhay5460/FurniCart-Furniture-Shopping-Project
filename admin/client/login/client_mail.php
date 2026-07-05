<?php

declare(strict_types=1);

/**
 * Path to admin-login (PHPMailer + mail_config live there — not modified).
 */
function client_admin_login_path(): string
{
    return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'admin-login';
}

/**
 * @return true|string True on success, or error message
 */
function client_send_phpmailer(
    string $to,
    string $subject,
    string $htmlBody,
    string $altBody,
    string $fromName = 'FurniCart'
) {
    $root = client_admin_login_path();
    $cfg = require $root . '/config/mail_config.php';
    if (($cfg['smtp_user'] ?? '') === '' || ($cfg['smtp_pass'] ?? '') === '') {
        return 'Mail is not configured. Set credentials in admin-login/config/mail_config.local.php.';
    }

    require_once $root . '/Mail/phpmailer/PHPMailerAutoload.php';
    $mail = new PHPMailer();

    $mail->isSMTP();
    $mail->Host = $cfg['smtp_host'];
    $mail->Port = (int) $cfg['smtp_port'];
    $mail->SMTPAuth = true;
    $mail->SMTPSecure = $cfg['smtp_secure'];
    $mail->Username = $cfg['smtp_user'];
    $mail->Password = $cfg['smtp_pass'];
    $mail->Timeout = isset($cfg['smtp_timeout']) ? (int) $cfg['smtp_timeout'] : 30;

    if (!empty($cfg['smtp_relaxed_ssl'])) {
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];
    }

    $fromEmail = $cfg['from_email'] ?: $cfg['smtp_user'];
    $mail->setFrom($fromEmail, $fromName);
    $mail->addAddress($to);

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $htmlBody;
    $mail->AltBody = $altBody;

    if (!$mail->send()) {
        return $mail->ErrorInfo;
    }

    return true;
}

/**
 * Registration verification OTP (same SMTP stack as admin).
 *
 * @return true|string
 */
function client_send_verification_otp_email(string $to, string $otpCode)
{
    $otpCode = htmlspecialchars($otpCode, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $html = '<p><b>Welcome to FurniCart</b></p>'
        . '<p>Your verification code is:</p>'
        . '<p style="font-size:1.5rem;font-weight:bold;letter-spacing:0.2em;">' . $otpCode . '</p>'
        . '<p>Enter this code on the verification page to complete registration.</p>'
        . '<p>If you did not create an account, you can ignore this email.</p>';
    $plain = "Your FurniCart verification code is: {$otpCode}\n\nIf you did not create an account, ignore this email.";

    return client_send_phpmailer($to, 'Verify your FurniCart account', $html, $plain);
}

/**
 * Password reset link email (client /login flow).
 *
 * @return true|string
 */
function client_send_client_reset_link_email(string $to, string $resetUrl)
{
    $safeUrl = htmlspecialchars($resetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $html = '<p><b>Hello</b></p>'
        . '<p>We received a request to reset your FurniCart account password.</p>'
        . '<p>Click the link below (valid for one hour):</p>'
        . '<p><a href="' . $safeUrl . '">Reset your password</a></p>'
        . '<p>If you did not request this, you can ignore this email.</p>';
    $plain = "Reset your FurniCart password:\n{$resetUrl}\n\nThis link expires in one hour.";

    return client_send_phpmailer($to, 'Reset your FurniCart password', $html, $plain);
}
