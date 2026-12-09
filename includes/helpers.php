<?php
declare(strict_types=1);

/* ---------- Output / language ---------- */

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function current_lang(): string {
    return (($_COOKIE['smilehub_lang'] ?? 'en') === 'ar') ? 'ar' : 'en';
}

function dictionary(): array {
    static $dict = null;
    if ($dict === null) {
        $dict = require __DIR__ . '/lang.php';
    }
    return $dict;
}

/** Raw translation (may contain trusted HTML). Supports {placeholders}. */
function tr(string $key, array $vars = []): string {
    $dict = dictionary();
    $text = $dict[current_lang()][$key] ?? $dict['en'][$key] ?? $key;
    foreach ($vars as $name => $value) {
        $text = str_replace('{' . $name . '}', (string)$value, $text);
    }
    return $text;
}

/** Escaped translation for normal text and attributes. */
function t(string $key, array $vars = []): string {
    return e(tr($key, $vars));
}

/** Translation containing trusted HTML (e.g. <em>, <br>). */
function th(string $key): string {
    return tr($key);
}

/** Dictionary subset sent to JavaScript (keys starting with js_). */
function js_dictionary(): array {
    $out = [];
    $dict = dictionary();
    $lang = current_lang();
    foreach ($dict['en'] as $key => $value) {
        if (str_starts_with($key, 'js_')) {
            $out[$key] = $dict[$lang][$key] ?? $value;
        }
    }
    return $out;
}

/* ---------- JSON / request helpers ---------- */

function json_response(array $data, int $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function fail(string $messageKey, int $status = 422) {
    json_response(['success' => false, 'message' => tr($messageKey)], $status);
}

function request_json(): array {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '{}', true);
    return is_array($data) ? $data : [];
}

function require_post(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        fail('msg_method_not_allowed', 405);
    }
}

function clean_text($value, int $max = 255): string {
    $text = trim((string)($value ?? ''));
    return mb_substr($text, 0, $max);
}

function client_ip(): string {
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
}

function db(): PDO {
    return $GLOBALS['pdo'];
}

/* ---------- Auth ---------- */

function current_user(PDO $pdo): ?array {
    if (empty($_SESSION['user']['user_id'])) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT user_id, full_name, email, phone, role, preferred_language FROM users WHERE user_id = ? AND is_active = 1');
    $stmt->execute([$_SESSION['user']['user_id']]);
    $user = $stmt->fetch();
    if (!$user) {
        unset($_SESSION['user']);
        return null;
    }
    return $user;
}

function require_login(): array {
    $user = current_user(db());
    if (!$user) {
        fail('msg_login_first', 401);
    }
    return $user;
}

function require_role($roles): array {
    $user = require_login();
    $roles = (array)$roles;
    if (!in_array($user['role'], $roles, true)) {
        fail('msg_access_denied', 403);
    }
    return $user;
}

function verify_csrf(): void {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        fail('msg_csrf', 419);
    }
}

function start_user_session(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'user_id' => (int)$user['user_id'],
        'full_name' => $user['full_name'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
}

function dashboard_url(string $role): string {
    if ($role === 'admin') { return 'admin.php'; }
    if ($role === 'doctor') { return 'doctor.php'; }
    return 'patient.php';
}

/** For HTML pages: redirect when not allowed. Returns the current user. */
function page_guard(array $roles): array {
    $user = current_user(db());
    if (!$user) {
        header('Location: login.php');
        exit;
    }
    if (!in_array($user['role'], $roles, true)) {
        header('Location: ' . dashboard_url($user['role']));
        exit;
    }
    return $user;
}

/** For login/register pages: send logged-in users to their dashboard. */
function redirect_if_logged_in(): void {
    $user = current_user(db());
    if ($user) {
        header('Location: ' . dashboard_url($user['role']));
        exit;
    }
}

/* ---------- Misc ---------- */

function working_days_default(): array {
    // ISO day numbers: 1=Monday ... 7=Sunday. Jordan work week: Sunday-Thursday.
    return [7, 1, 2, 3, 4];
}

function valid_time(string $time): bool {
    return (bool)preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $time);
}

/** Pick the Arabic column (field_ar) when the site is in Arabic and it is filled in. */
function loc(array $row, string $field): string {
    if (current_lang() === 'ar' && !empty($row[$field . '_ar'])) {
        return (string)$row[$field . '_ar'];
    }
    return (string)($row[$field] ?? '');
}

function money($amount): string {
    return number_format((float)$amount, 2) . ' ' . tr('jod');
}
