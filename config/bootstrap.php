<?php
declare(strict_types=1);

function loadEnv(string $path): void
{
    if (!is_file($path)) {
        return;
    }
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        $_ENV[$key] = trim($value, "\"'");
    }
}

loadEnv(dirname(__DIR__) . '/.env');

function db(): ?PDO
{
    static $connection = false;
    if ($connection !== false) {
        return $connection;
    }
    if (!extension_loaded('pdo_mysql')) {
        return $connection = null;
    }
    try {
        $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
        $port = $_ENV['DB_PORT'] ?? '3306';
        $name = $_ENV['DB_NAME'] ?? 'tt_smart_choice';
        $user = $_ENV['DB_USER'] ?? 'root';
        $pass = $_ENV['DB_PASS'] ?? '';
        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
        return $connection = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException) {
        return $connection = null;
    }
}

function offers(): array
{
    $pdo = db();
    if ($pdo) {
        try {
            $rows = $pdo->query('SELECT * FROM offres WHERE active = 1 ORDER BY prix')->fetchAll();
            foreach ($rows as &$row) {
                $row['avantages'] = json_decode($row['avantages'] ?? '[]', true) ?: [];
            }
            if ($rows) {
                return $rows;
            }
        } catch (PDOException) {
            // Les données locales permettent à la démo de rester disponible.
        }
    }
    return require dirname(__DIR__) . '/data/offers.php';
}

function jsonResponse(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

