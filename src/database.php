<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) return $pdo;
    $local = dirname(__DIR__) . '/config.local.php';
    $config = is_file($local) ? require $local : [];
    $dsn = getenv('DB_DSN') ?: ($config['dsn'] ?? 'mysql:host=127.0.0.1;dbname=chamados;charset=utf8mb4');
    $user = getenv('DB_USER') ?: ($config['user'] ?? 'chamados');
    $password = getenv('DB_PASSWORD');
    if ($password === false) $password = $config['password'] ?? '';
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("SET time_zone = '+00:00'");
    return $pdo;
}
