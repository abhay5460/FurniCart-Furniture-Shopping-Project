<?php

declare(strict_types=1);

/**
 * @return true|string True on success, or an error message string on failure
 */
function send_password_reset_email(string $to, string $resetUrl)
{
    $cfg = require __DIR__ . '/config/mail_config.php';
    if (($cfg['smtp_user'] ?? '') === '' || ($cfg['smtp_pass'] ?? '') === '') {
        return 'Mail is not configured. Copy admin-login/config/mail_config.local.example.php to mail_config.local.php and set SMTP credentials (or set ADMIN_SMTP_USER / ADMIN_SMTP_PASS).';
    }

    require __DIR__ . '/Mail/phpmailer/PHPMailerAutoload.php';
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
    $fromName = $cfg['from_name'] ?? 'Password Reset';
    $mail->setFrom($fromEmail, $fromName);
    $mail->addAddress($to);

    $mail->isHTML(true);
    $mail->Subject = 'Recover your password';
    $mail->Body = '<p><b>Hello</b></p>'
        . '<p>We received a request to reset your password.</p>'
        . '<p>Click the link below (valid for one hour):</p>'
        . '<p><a href="' . htmlspecialchars($resetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">Reset your password</a></p>'
        . '<p>If you did not request this, you can ignore this email.</p>';

    $mail->AltBody = "Reset your password:\n" . $resetUrl . "\n\nThis link expires in one hour.";

    if (!$mail->send()) {
        return $mail->ErrorInfo;
    }

    return true;
}
