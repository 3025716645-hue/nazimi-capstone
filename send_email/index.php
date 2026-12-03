<?php
/**
 * Support form, served from its own folder as the brief requires:
 *   /513/capstone/send_email/index.php
 * The validation, database write and SMTP sending all live in app/models/SupportModel.php
 * so this file only wires the request.
 */

declare(strict_types=1);

require __DIR__ . '/../app/config.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
]);
session_start();

header('X-Content-Type-Options: nosniff');

require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/view.php';
require __DIR__ . '/../app/models/MenuModel.php';
require __DIR__ . '/../app/models/SupportModel.php';
require __DIR__ . '/../app/controllers/SupportController.php';

// Views inside this folder need paths that still resolve css/, images and the
// public pages, because this file sits one level above public/.
if (!defined('ASSET_BASE')) {
    define('ASSET_BASE', '../public/');
}
if (!defined('BASE_URL')) {
    define('BASE_URL', '../public/index.php');
}
if (!defined('FORM_ACTION')) {
    define('FORM_ACTION', '');   // post back to this same file
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    SupportController::submit();
    exit;
}

$old = [];
$errors = [];
SupportController::show($old, $errors);
