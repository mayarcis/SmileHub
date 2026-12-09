<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();
    $data = request_json();
    $id = (int)($data['message_id'] ?? 0);
    if (!$id) {
        fail('msg_invalid_details');
    }
    $pdo->prepare('UPDATE contact_messages SET is_read = 1 WHERE message_id = ?')->execute([$id]);
    json_response(['success' => true, 'message' => tr('msg_saved')]);
}

$stmt = $pdo->query('SELECT message_id, full_name, email, subject, message, is_read, created_at FROM contact_messages ORDER BY is_read ASC, created_at DESC LIMIT 200');
json_response(['success' => true, 'messages' => $stmt->fetchAll()]);
