<?php
declare(strict_types=1);

$config = require __DIR__ . '/config.php';
date_default_timezone_set($config['timezone']);

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        $options
    );
} catch (PDOException $e) {
    error_log('[SmileHub] DB connection failed: ' . $e->getMessage());
    http_response_code(500);
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    if (str_contains($script, '/api/')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
        exit;
    }
    $base = rtrim(dirname(dirname($script)), '/');
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><meta charset="utf-8"><body style="font-family:sans-serif;max-width:560px;margin:15vh auto;padding:0 20px">'
       . '<h2>SmileHub: database is not ready</h2>'
       . '<p>1) Make sure <strong>MySQL</strong> is running in XAMPP.<br>'
       . '2) Open the installer once: <a href="' . htmlspecialchars($base . '/install.php') . '">' . htmlspecialchars($base . '/install.php') . '</a></p>'
       . (APP_DEBUG ? '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>' : '')
       . '</body>';
    exit;
}
