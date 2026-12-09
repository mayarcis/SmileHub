<?php
declare(strict_types=1);

/*
 * SmileHub configuration.
 * Values can be overridden with environment variables (useful for cloud hosting),
 * e.g. SMILEHUB_DB_HOST, SMILEHUB_DB_NAME, SMILEHUB_DB_USER, SMILEHUB_DB_PASS.
 */
if (!defined('APP_NAME')) { define('APP_NAME', 'SmileHub'); }
if (!defined('DB_HOST'))  { define('DB_HOST', getenv('SMILEHUB_DB_HOST') ?: '127.0.0.1'); }
if (!defined('DB_PORT'))  { define('DB_PORT', getenv('SMILEHUB_DB_PORT') ?: '3306'); }
if (!defined('DB_NAME'))  { define('DB_NAME', getenv('SMILEHUB_DB_NAME') ?: 'smilehub'); }
if (!defined('DB_USER'))  { define('DB_USER', getenv('SMILEHUB_DB_USER') ?: 'root'); }
if (!defined('DB_PASS'))  { define('DB_PASS', (string)(getenv('SMILEHUB_DB_PASS') ?: '')); }

// Set to true only while debugging on your own computer. Keep false on a public server.
if (!defined('APP_DEBUG')) { define('APP_DEBUG', false); }

// Allow install.php to run from a non-local address (cloud deployment). Keep false normally.
if (!defined('ALLOW_REMOTE_INSTALL')) { define('ALLOW_REMOTE_INSTALL', false); }

// Polyfills so the project also runs on PHP 7.4 (these functions are built in from PHP 8.0).
if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool { return $needle === '' || strpos($haystack, $needle) !== false; }
}
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool { return $needle === '' || strpos($haystack, $needle) === 0; }
}

return [
    'google_client_id' => 'YOUR_GOOGLE_WEB_CLIENT_ID.apps.googleusercontent.com',
    'timezone' => 'Asia/Amman',
];
