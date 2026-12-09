<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_post();
$user = require_role('doctor');
verify_csrf();

$data = request_json();
$id = (int)($data['appointment_id'] ?? 0);

// A doctor can mark only their own confirmed appointments as completed.
$stmt = $pdo->prepare("UPDATE appointments SET status = 'completed' WHERE appointment_id = ? AND status = 'confirmed' AND doctor_id IN (SELECT doctor_id FROM doctors WHERE user_id = ?)");
$stmt->execute([$id, $user['user_id']]);
if (!$stmt->rowCount()) {
    fail('msg_invalid_update', 409);
}
json_response(['success' => true, 'message' => tr('msg_status_updated')]);
