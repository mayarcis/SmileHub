<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_post();
$user = require_role('patient');
verify_csrf();

$data = request_json();
$id = (int)($data['appointment_id'] ?? 0);

$stmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE appointment_id = ? AND patient_id = ? AND status IN ('pending','confirmed') AND start_at > NOW()");
$stmt->execute([$id, $user['user_id']]);
if (!$stmt->rowCount()) {
    fail('msg_cannot_cancel', 409);
}
json_response(['success' => true, 'message' => tr('msg_appointment_cancelled')]);
