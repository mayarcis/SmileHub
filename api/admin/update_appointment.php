<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_post();
require_role('admin');
verify_csrf();

$data = request_json();
$id = (int)($data['appointment_id'] ?? 0);
$status = (string)($data['status'] ?? '');

if (!$id || !in_array($status, ['confirmed', 'cancelled', 'completed'], true)) {
    fail('msg_invalid_update');
}

// Allowed transitions: pending -> confirmed/cancelled, confirmed -> completed/cancelled.
// Cancelled and completed are final (a cancelled slot may already have been re-booked).
$allowedFrom = [
    'confirmed' => ['pending'],
    'completed' => ['confirmed'],
    'cancelled' => ['pending', 'confirmed'],
][$status];

$placeholders = implode(',', array_fill(0, count($allowedFrom), '?'));
$stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE appointment_id = ? AND status IN ($placeholders)");
$stmt->execute(array_merge([$status, $id], $allowedFrom));

if (!$stmt->rowCount()) {
    fail('msg_invalid_update', 409);
}
json_response(['success' => true, 'message' => tr('msg_status_updated')]);
