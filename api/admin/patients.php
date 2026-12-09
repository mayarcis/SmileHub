<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');

$stmt = $pdo->query(
    "SELECT u.user_id, u.full_name, u.email, u.phone, u.is_active, u.created_at,
            (u.google_id IS NOT NULL) AS via_google,
            (SELECT COUNT(*) FROM appointments a WHERE a.patient_id = u.user_id) AS appointments_count
     FROM users u WHERE u.role = 'patient' ORDER BY u.created_at DESC LIMIT 500"
);
json_response(['success' => true, 'patients' => $stmt->fetchAll()]);
