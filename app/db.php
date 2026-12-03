<?php
/**
 * One shared PDO connection.
 * Every query in this project uses prepared statements, so a value from the
 * browser can never change the SQL that runs.
 */

declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    if (!is_file(DB_PATH)) {
        http_response_code(500);
        exit('Database not found. Run: php database/seed.php');
    }
    $pdo = new PDO('sqlite:' . DB_PATH, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}

/** Escape for HTML output. Used in every view. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Format a price held in cents as $12.50 */
function money(int $cents): string
{
    return '$' . number_format($cents / 100, 2);
}

/** Small helper so views can build links without hard-coding the host. */
function url(string $route = '', array $params = []): string
{
    $query = $route === '' ? [] : ['route' => $route];
    foreach ($params as $k => $v) {
        $query[$k] = $v;
    }
    $base = defined('BASE_URL') ? BASE_URL : 'index.php';
    return $base . ($query ? '?' . http_build_query($query) : '');
}
