<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_post();
$user = require_login();
verify_csrf();

$data = request_json();
$name = clean_text($data['full_name'] ?? '', 120);
$phone = clean_text($data['phone'] ?? '', 30);

if (mb_strlen($name) < 2) {
    fail('msg_invalid_name');
}
if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{7,30}$/', $phone)) {
    fail('msg_invalid_details');
}

$pdo->prepare('UPDATE users SET full_name = ?, phone = ? WHERE user_id = ?')->execute([$name, $phone === '' ? null : $phone, $user['user_id']]);
$_SESSION['user']['full_name'] = $name;
json_response(['success' => true, 'message' => tr('msg_profile_updated')]);
