<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_post();
$user = require_login();
verify_csrf();

$data = request_json();
$current = (string)($data['current_password'] ?? '');
$new = (string)($data['new_password'] ?? '');

if (strlen($new) < 8) {
    fail('msg_password_short');
}
if ((string)($data['confirm_password'] ?? '') !== $new) {
    fail('msg_password_mismatch');
}

$stmt = $pdo->prepare('SELECT password_hash FROM users WHERE user_id = ?');
$stmt->execute([$user['user_id']]);
$hash = $stmt->fetchColumn();

// Accounts created with Google have no password yet, so they may set one without a current password.
if ($hash && !password_verify($current, (string)$hash)) {
    fail('msg_wrong_current_password', 403);
}

$pdo->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $user['user_id']]);
json_response(['success' => true, 'message' => tr('msg_password_updated')]);
