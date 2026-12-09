<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_post();
require_role('admin');
verify_csrf();

$data = request_json();
$id = (int)($data['user_id'] ?? 0);
if (!$id) {
    fail('msg_invalid_details');
}

// Enable / disable a patient account (staff accounts cannot be changed here).
$stmt = $pdo->prepare("UPDATE users SET is_active = 1 - is_active WHERE user_id = ? AND role = 'patient'");
$stmt->execute([$id]);
json_response(['success' => true, 'message' => tr('msg_saved')]);
