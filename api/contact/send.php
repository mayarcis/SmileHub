<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_post();
verify_csrf();

$data = request_json();
$name = clean_text($data['name'] ?? '', 120);
$email = strtolower(clean_text($data['email'] ?? '', 190));
$subject = clean_text($data['subject'] ?? '', 190);
$message = clean_text($data['message'] ?? '', 4000);

if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($subject) < 2 || mb_strlen($message) < 5) {
    fail('msg_invalid_details');
}

// Light spam protection: at most 3 messages per session per hour.
$now = time();
$sent = array_filter($_SESSION['contact_sent'] ?? [], fn($ts) => $ts > $now - 3600);
if (count($sent) >= 3) {
    fail('msg_too_many_messages', 429);
}
$sent[] = $now;
$_SESSION['contact_sent'] = array_values($sent);

$pdo->prepare('INSERT INTO contact_messages (full_name, email, subject, message) VALUES (?, ?, ?, ?)')->execute([$name, $email, $subject, $message]);
json_response(['success' => true, 'message' => tr('msg_message_sent')]);
