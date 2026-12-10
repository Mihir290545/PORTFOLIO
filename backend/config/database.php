<?php
declare(strict_types=1);

require_once __DIR__ . '/env.php';

/**
 * Returns a configured PDO instance for MySQL (default) or optional SQLite local storage.
 */
function getDatabaseConnection(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $rootDir = dirname(__DIR__, 2);
    loadEnv($rootDir . '/.env');

    $driver = strtolower((string) env('DB_DRIVER', 'mysql'));

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    if ($driver === 'sqlite') {
        $relativePath = (string) env('DB_SQLITE_PATH', 'backend/storage/portfolio.sqlite');
        $fullPath = str_starts_with($relativePath, DIRECTORY_SEPARATOR) || preg_match('/^[A-Za-z]:[\\\\\/]/', $relativePath)
            ? $relativePath
            : $rootDir . '/' . ltrim($relativePath, '/');

        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $pdo = new PDO('sqlite:' . $fullPath, null, null, $options);
        initializeSqliteSchema($pdo);
        return $pdo;
    }

    $host = (string) env('DB_HOST', '127.0.0.1');
    $port = (string) env('DB_PORT', '3306');
    $dbName = (string) env('DB_NAME', 'mihir_portfolio');
    $username = (string) env('DB_USER', 'root');
    $password = (string) env('DB_PASS', '');
    $charset = (string) env('DB_CHARSET', 'utf8mb4');

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $host,
        $port,
        $dbName,
        $charset
    );

    $pdo = new PDO($dsn, $username, $password, $options);
    return $pdo;
}

function initializeSqliteSchema(PDO $pdo): void
{
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS contact_messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            subject TEXT NOT NULL,
            message TEXT NOT NULL,
            ip_hash TEXT NOT NULL,
            user_agent TEXT,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS contact_rate_limits (
            ip_hash TEXT PRIMARY KEY,
            request_count INTEGER NOT NULL DEFAULT 1,
            window_started_at INTEGER NOT NULL
        )'
    );
}
