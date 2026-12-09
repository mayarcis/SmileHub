<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_post();
$user = require_role('patient');
verify_csrf();

$data = request_json();
$doctorId = (int)($data['doctor_id'] ?? 0);
$serviceId = (int)($data['service_id'] ?? 0);
$date = (string)($data['date'] ?? '');
$time = (string)($data['time'] ?? '');
$notes = clean_text($data['notes'] ?? '', 1000);

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !valid_time($time)) {
    fail('msg_invalid_appointment');
}
if (strlen($time) === 5) {
    $time .= ':00';
}
$dt = DateTime::createFromFormat('Y-m-d H:i:s', $date . ' ' . $time);
if (!$doctorId || !$serviceId || !$dt || $dt->format('Y-m-d H:i:s') !== $date . ' ' . $time || $dt <= new DateTime()) {
    fail('msg_invalid_appointment');
}

try {
    $pdo->beginTransaction();

    $serviceStmt = $pdo->prepare('SELECT duration_minutes FROM services WHERE service_id = ? AND is_active = 1');
    $serviceStmt->execute([$serviceId]);
    $service = $serviceStmt->fetch();

    // Lock the doctor row so concurrent booking requests for this doctor are serialized.
    $doctorStmt = $pdo->prepare('SELECT doctor_id FROM doctors WHERE doctor_id = ? AND is_active = 1 FOR UPDATE');
    $doctorStmt->execute([$doctorId]);
    $doctor = $doctorStmt->fetch();

    if (!$service || !$doctor) {
        $pdo->rollBack();
        fail('msg_service_unavailable');
    }

    $end = (clone $dt)->modify('+' . (int)$service['duration_minutes'] . ' minutes');
    $day = (int)$dt->format('N');

    $schedule = $pdo->prepare('SELECT 1 FROM doctor_schedules WHERE doctor_id = ? AND day_of_week = ? AND is_active = 1 AND start_time <= ? AND end_time >= ? LIMIT 1');
    $schedule->execute([$doctorId, $day, $dt->format('H:i:s'), $end->format('H:i:s')]);
    if (!$schedule->fetchColumn() || $end->format('Y-m-d') !== $dt->format('Y-m-d')) {
        $pdo->rollBack();
        fail('msg_outside_hours', 409);
    }

    $conflict = $pdo->prepare("SELECT appointment_id FROM appointments WHERE doctor_id = ? AND status IN ('pending','confirmed') AND start_at < ? AND end_at > ? LIMIT 1");
    $conflict->execute([$doctorId, $end->format('Y-m-d H:i:s'), $dt->format('Y-m-d H:i:s')]);
    if ($conflict->fetch()) {
        $pdo->rollBack();
        fail('msg_slot_taken', 409);
    }

    // A patient cannot hold two overlapping active appointments.
    $own = $pdo->prepare("SELECT appointment_id FROM appointments WHERE patient_id = ? AND status IN ('pending','confirmed') AND start_at < ? AND end_at > ? LIMIT 1");
    $own->execute([$user['user_id'], $end->format('Y-m-d H:i:s'), $dt->format('Y-m-d H:i:s')]);
    if ($own->fetch()) {
        $pdo->rollBack();
        fail('msg_patient_overlap', 409);
    }

    $insert = $pdo->prepare("INSERT INTO appointments (patient_id, doctor_id, service_id, start_at, end_at, status, patient_notes) VALUES (?, ?, ?, ?, ?, 'pending', ?)");
    $insert->execute([$user['user_id'], $doctorId, $serviceId, $dt->format('Y-m-d H:i:s'), $end->format('Y-m-d H:i:s'), $notes === '' ? null : $notes]);
    $id = (int)$pdo->lastInsertId();
    $pdo->commit();

    json_response(['success' => true, 'message' => tr('msg_appointment_created'), 'appointment_id' => $id]);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $e;
}
