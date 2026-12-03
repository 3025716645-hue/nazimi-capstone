<?php
/**
 * Public JSON endpoint: /513/capstone/public/api/menu.php
 * Optional filter: ?category=sushi
 * Prepared statements only; the response is JSON, never HTML.
 */

declare(strict_types=1);

require __DIR__ . '/../../app/config.php';
require __DIR__ . '/../../app/db.php';
require __DIR__ . '/../../app/models/MenuModel.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

$slug = isset($_GET['category']) ? trim((string) $_GET['category']) : '';

try {
    if ($slug !== '' && !preg_match('/^[a-z0-9\-]{1,40}$/', $slug)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid category value.']);
        exit;
    }
    echo MenuModel::jsonFeed($slug === '' ? null : $slug);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'The menu could not be read.']);
}
