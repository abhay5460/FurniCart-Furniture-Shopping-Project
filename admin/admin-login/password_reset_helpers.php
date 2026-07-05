<?php

declare(strict_types=1);

function ensure_password_resets_table(mysqli $connect): void
{
    $connect->query(
        "CREATE TABLE IF NOT EXISTS `password_resets` (
            `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
            `email` varchar(191) NOT NULL,
            `token` char(64) NOT NULL,
            `expires_at` datetime NOT NULL,
            `reset_kind` enum('admin','user') NOT NULL DEFAULT 'user',
            PRIMARY KEY (`id`),
            UNIQUE KEY `uq_token` (`token`),
            KEY `idx_email_kind` (`email`, `reset_kind`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
    );

    $col = $connect->query(
        "SELECT DATA_TYPE FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'password_resets' AND COLUMN_NAME = 'token'"
    );
    if ($col) {
        $ctype = $col->fetch_assoc();
        if ($ctype && strtolower((string) ($ctype['DATA_TYPE'] ?? '')) === 'char') {
            $connect->query("ALTER TABLE `password_resets` MODIFY `token` VARCHAR(64) NOT NULL");
        }
    }
}

/**
 * Recover hex tokens from email links: strip whitespace/newlines and validate length.
 */
function normalize_reset_token(string $raw): string
{
    $raw = preg_replace('/\s+/u', '', $raw) ?? '';
    if ($raw === '' || !preg_match('/^[a-fA-F0-9]{64}$/', $raw)) {
        return '';
    }
    return strtolower($raw);
}

function invalidate_existing_tokens(mysqli $connect, string $email, string $kind): void
{
    $stmt = $connect->prepare('DELETE FROM password_resets WHERE email = ? AND reset_kind = ?');
    $stmt->bind_param('ss', $email, $kind);
    $stmt->execute();
}

function insert_reset_token(mysqli $connect, string $email, string $token, string $kind, int $ttlSeconds = 3600): void
{
    $stmt = $connect->prepare(
        'INSERT INTO password_resets (email, token, expires_at, reset_kind) VALUES (?,?,DATE_ADD(NOW(), INTERVAL ? SECOND),?)'
    );
    $stmt->bind_param('ssis', $email, $token, $ttlSeconds, $kind);
    $stmt->execute();
}

function fetch_valid_token(mysqli $connect, string $token): ?array
{
    ensure_password_resets_table($connect);
    $stmt = $connect->prepare(
        'SELECT email, reset_kind FROM password_resets WHERE token = ? AND expires_at > NOW()'
    );
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    return $row ?: null;
}

function delete_reset_token(mysqli $connect, string $token): void
{
    $stmt = $connect->prepare('DELETE FROM password_resets WHERE token = ?');
    $stmt->bind_param('s', $token);
    $stmt->execute();
}

function admin_login_base_url(): string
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
