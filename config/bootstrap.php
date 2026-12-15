<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = (getenv('APP_ENV') === 'production')
        || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    session_set_cookie_params([
        'httponly' => true,
        'secure' => $isHttps,
        'samesite' => 'Lax',
        'path' => '/',
    ]);

    session_start();
}

function require_role(string ...$allowedRoles): void
{
    if (!isset($_SESSION['id'], $_SESSION['role'])) {
        header('Location: /login/loginform.php');
        exit;
    }

    if (!in_array($_SESSION['role'], $allowedRoles, true)) {
        http_response_code(403);
        exit('Forbidden');
    }
}

$databaseHost = getenv('DB_HOST');
$databaseName = getenv('DB_NAME');
$databaseUser = getenv('DB_USER');
$databasePassword = getenv('DB_PASSWORD');
$databasePort = getenv('DB_PORT') ?: '6543';
$databaseSsl = getenv('DB_SSL') === 'true';

if (!$databaseHost || !$databaseName || !$databaseUser || $databasePassword === false) {
    throw new RuntimeException('Database configuration is incomplete. Set DB_HOST, DB_NAME, DB_USER, and DB_PASSWORD.');
}

if (!ctype_digit($databasePort) || (int) $databasePort < 1 || (int) $databasePort > 65535) {
    throw new RuntimeException('DB_PORT must be a valid TCP port.');
}

$dsn = sprintf(
    'pgsql:host=%s;port=%d;dbname=%s;sslmode=%s',
    $databaseHost,
    (int) $databasePort,
    $databaseName,
    $databaseSsl ? 'require' : 'prefer'
);

try {
    $conn = new PDO($dsn, $databaseUser, $databasePassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $exception) {
    throw new RuntimeException(
        'Unable to connect to the PostgreSQL database. For Supabase on Render, use the IPv4 pooler host, port 6543, and user postgres.<project-ref>.',
        0,
        $exception
    );
}
