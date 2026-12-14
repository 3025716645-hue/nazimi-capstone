<?php
/**
 * Copy this file to config.local.php and fill in your own SMTP details.
 *
 * config.local.php must NOT be inside public_html on a live host, and it must
 * never be committed. On the teaching host it lives at
 * /data/home/<SID>/config.local.php; locally it sits next to this file.
 *
 * app/config.php looks for the host path first, then this folder, and the
 * support form degrades to a clear message when neither file exists.
 */

define('SMTP_HOST', 'smtp.example.com');
define('SMTP_PORT', 465);
define('SMTP_SECURE', 'ssl');            // 'ssl' for 465, 'tls' for 587
define('SMTP_USER', 'orders@example.com');
define('SMTP_PASS', 'YOUR_AUTHORISATION_CODE');
define('SMTP_FROM', 'orders@example.com');
define('ADMIN_EMAIL', 'manager@example.com');
