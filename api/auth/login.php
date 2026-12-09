<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_post();
verify_csrf();

$data = request_json();
$email = strtolower(clean_text($data['email'] ?? '', 190));
$password = (string)($data['password'] ?? '');
$ip = client_ip();

if ($email === '' || $password === '') {
    fail('msg_invalid_credentials', 401);
}

// Simple brute-force protection: 5 failed attempts per email+IP in 15 minutes.
$count = $pdo->prepare('SELECT COUNT(*) FROM login_attempts WHERE email = ? AND ip_address = ? AND attempted_at > (NOW() - INTERVAL 15 MINUTE)');
$count->execute([$email, $ip]);
if ((int)$count->fetchColumn() >= 5) {
    fail('msg_too_many_attempts', 429);
}

$stmt = $pdo->prepare('SELECT user_id, full_name, email, password_hash, role FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !$user['password_hash'] || !password_verify($password, $user['password_hash'])) {
    $pdo->prepare('INSERT INTO login_attempts (email, ip_address) VALUES (?, ?)')->execute([$email, $ip]);
    fail('msg_invalid_credentials', 401);
}

$pdo->prepare('DELETE FROM login_attempts WHERE email = ?')->execute([$email]);
start_user_session($user);
json_response(['success' => true, 'message' => tr('msg_welcome_back'), 'redirect' => dashboard_url($user['role'])]);
