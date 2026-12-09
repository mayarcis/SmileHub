<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_post();
verify_csrf();

$data = request_json();
$name = clean_text($data['full_name'] ?? '', 120);
$email = strtolower(clean_text($data['email'] ?? '', 190));
$phone = clean_text($data['phone'] ?? '', 30);
$password = (string)($data['password'] ?? '');

if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || !preg_match('/^[0-9+\-\s()]{7,30}$/', $phone)) {
    fail('msg_invalid_details');
}
if (strlen($password) < 8) {
    fail('msg_password_short');
}
if ((string)($data['confirm_password'] ?? '') !== $password) {
    fail('msg_password_mismatch');
}

try {
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, password_hash, preferred_language, role) VALUES (?, ?, ?, ?, ?, 'patient')");
    $stmt->execute([$name, $email, $phone, password_hash($password, PASSWORD_DEFAULT), current_lang()]);
    $user = ['user_id' => (int)$pdo->lastInsertId(), 'full_name' => $name, 'email' => $email, 'role' => 'patient'];
    start_user_session($user);
    json_response(['success' => true, 'message' => tr('msg_account_created'), 'redirect' => 'patient.php']);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        fail('msg_email_exists', 409);
    }
    throw $e;
}
