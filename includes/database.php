<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_NAME,
        DB_CHARSET
    );

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(503);
        $msg = APP_DEBUG
            ? 'Database connection error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')
            : 'Service temporarily unavailable. Please verify your database credentials in includes/config.php.';
        exit('<div style="font-family:sans-serif;max-width:560px;margin:4rem auto;padding:2rem;border:1px solid #e5e7eb;border-radius:12px;">'
            . '<h2 style="color:#F26522;margin-top:0;">EHome Database Connection</h2><p>' . $msg . '</p></div>');
    }
}