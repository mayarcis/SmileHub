<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = require_role('patient');

$stmt = $pdo->prepare(
    'SELECT a.appointment_id, a.start_at, a.end_at, a.status, a.patient_notes,
            s.service_name, s.service_name_ar, s.price,
            d.full_name AS doctor_name, d.full_name_ar AS doctor_name_ar
     FROM appointments a
     JOIN services s ON s.service_id = a.service_id
     JOIN doctors d ON d.doctor_id = a.doctor_id
     WHERE a.patient_id = ?
     ORDER BY a.start_at DESC'
);
$stmt->execute([$user['user_id']]);
json_response(['success' => true, 'appointments' => $stmt->fetchAll()]);
