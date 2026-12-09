<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$user = require_role('doctor');

$stmt = $pdo->prepare(
    'SELECT a.appointment_id, a.start_at, a.end_at, a.status, a.patient_notes,
            p.full_name AS patient_name, p.phone AS patient_phone,
            s.service_name, s.service_name_ar
     FROM appointments a
     JOIN doctors d ON d.doctor_id = a.doctor_id
     JOIN users p ON p.user_id = a.patient_id
     JOIN services s ON s.service_id = a.service_id
     WHERE d.user_id = ?
     ORDER BY a.start_at'
);
$stmt->execute([$user['user_id']]);
json_response(['success' => true, 'appointments' => $stmt->fetchAll()]);
