<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/admin-login/password_reset_helpers.php';

/**
 * Allow reset_kind = 'client' in the shared password_resets table (admin helpers create enum without it).
 */
function client_ensure_client_reset_kind_enum(mysqli $con): void
{
    $res = $con->query(
        "SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'password_resets' AND COLUMN_NAME = 'reset_kind'"
    );
    if (!$res) {
        return;
    }
    $row = $res->fetch_assoc();
    if (!$row) {
        return;
    }
    $ctype = (string) ($row['COLUMN_TYPE'] ?? '');
    if (stripos($ctype, 'client') !== false) {
        return;
    }
    $con->query(
        "ALTER TABLE `password_resets` MODIFY `reset_kind` ENUM('admin','user','client') NOT NULL DEFAULT 'user'"
    );
}

function client_login_base_url(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost:3307';
    $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    $scriptDir = str_replace('\\', '/', $scriptDir);
    $scriptDir = rtrim($scriptDir, '/');

    return $scheme . '://' . $host . $scriptDir;
}

/**
 * @return array{email:string,reset_kind:string}|null
 */
function client_fetch_valid_client_token(mysqli $con, string $normalizedToken): ?array
{
    if ($normalizedToken === '') {
        return null;
    }
    ensure_password_resets_table($con);
    client_ensure_client_reset_kind_enum($con);
    $stmt = $con->prepare(
        "SELECT email, reset_kind FROM password_resets WHERE token = ? AND expires_at > NOW() AND reset_kind = 'client'"
    );
    $stmt->bind_param('s', $normalizedToken);
    $stmt->execute();
    $q = $stmt->get_result();
    $row = $q->fetch_assoc();
    return $row ?: null;
}
