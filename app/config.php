<?php
/**
 * Application configuration.
 *
 * The SQLite file is stored OUTSIDE the folder Apache serves. On the teaching
 * host that is /data/home/<SID>/db/capstone.sqlite3; locally it is
 * <project>/data/capstone.sqlite3. Nothing in the public folder points at a
 * database file, which is why .htaccess rules are not needed for protection.
 */

declare(strict_types=1);

if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'Nazimi');
    define('SITE_TAGLINE', 'Japanese kitchen and sushi bar, Sydney CBD');
    define('DELIVERY_FEE_CENTS', 500);

    $hostUserDb = '/data/home/s243190835/db/capstone.sqlite3';
    if (is_dir('/data/home/s243190835/db')) {
        define('DB_PATH', $hostUserDb);
    } else {
        define('DB_PATH', dirname(__DIR__) . '/data/capstone.sqlite3');
    }

    // Timezone matters for "placed at" times and the kitchen LATE flag.
    date_default_timezone_set('Australia/Sydney');

    // Mail settings live outside the project: on the host that file sits in
    // /data/home/<SID>/ so it is never inside public_html and never in the ZIP.
    foreach (['/data/home/s243190835/config.local.php', __DIR__ . '/config.local.php'] as $localSettings) {
        if (is_file($localSettings)) {
            require_once $localSettings;
            break;
        }
    }
}
