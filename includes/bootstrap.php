<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

$__script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
if (!defined('IS_API')) {
    define('IS_API', str_contains($__script, '/api/'));
}

ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    if (IS_API) {
        header('Cache-Control: no-store');
    }
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    ini_set('session.use_strict_mode', '1');
    session_name('SMILEHUBSESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';

set_exception_handler(function (Throwable $e): void {
    error_log('[SmileHub] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
    }
    if (IS_API) {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode(['success' => false, 'message' => tr('msg_server_error')], JSON_UNESCAPED_UNICODE);
    } else {
        echo '<!doctype html><meta charset="utf-8"><body style="font-family:sans-serif;max-width:560px;margin:15vh auto;padding:0 20px">'
           . '<h2>' . e(tr('msg_server_error')) . '</h2>'
           . (APP_DEBUG ? '<pre>' . e($e->getMessage() . "\n" . $e->getFile() . ':' . $e->getLine()) . '</pre>' : '')
           . '</body>';
    }
    exit;
});

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
