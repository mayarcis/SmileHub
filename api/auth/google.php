<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_post();
verify_csrf();

$data = request_json();
$credential = (string)($data['credential'] ?? '');
$config = require __DIR__ . '/../../config/config.php';

if ($credential === '' || str_contains($config['google_client_id'], 'YOUR_GOOGLE')) {
    fail('msg_google_not_configured', 400);
}
if (!function_exists('curl_init')) {
    fail('msg_google_failed', 500);
}

$ch = curl_init('https://oauth2.googleapis.com/tokeninfo?id_token=' . rawurlencode($credential));
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8]);
$response = curl_exec($ch);
$status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$claims = json_decode($response ?: '', true);
if (
    $status !== 200 || !is_array($claims)
    || !hash_equals($config['google_client_id'], (string)($claims['aud'] ?? ''))
    || (string)($claims['email_verified'] ?? '') !== 'true'
) {
    fail('msg_google_failed', 401);
}

$email = strtolower((string)($claims['email'] ?? ''));
$name = clean_text($claims['name'] ?? 'SmileHub Patient', 120);
$googleId = (string)($claims['sub'] ?? '');
if ($email === '' || $googleId === '') {
    fail('msg_google_failed', 422);
}

$stmt = $pdo->prepare('SELECT user_id, full_name, email, role, is_active FROM users WHERE google_id = ? OR email = ? LIMIT 1');
$stmt->execute([$googleId, $email]);
$user = $stmt->fetch();

if ($user) {
    if (!(int)$user['is_active']) {
        fail('msg_account_disabled', 403);
    }
    $pdo->prepare('UPDATE users SET google_id = COALESCE(google_id, ?) WHERE user_id = ?')->execute([$googleId, $user['user_id']]);
} else {
    $pdo->prepare("INSERT INTO users (full_name, email, google_id, preferred_language, role) VALUES (?, ?, ?, ?, 'patient')")
        ->execute([$name, $email, $googleId, current_lang()]);
    $user = ['user_id' => (int)$pdo->lastInsertId(), 'full_name' => $name, 'email' => $email, 'role' => 'patient'];
}

start_user_session($user);
json_response(['success' => true, 'message' => tr('msg_google_ok'), 'redirect' => dashboard_url($user['role'])]);
