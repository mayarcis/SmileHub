<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');

$one = fn(string $sql) => (int)$pdo->query($sql)->fetchColumn();

json_response([
    'success' => true,
    'summary' => [
        'appointments_total' => $one('SELECT COUNT(*) FROM appointments'),
        'appointments_pending' => $one("SELECT COUNT(*) FROM appointments WHERE status = 'pending'"),
        'appointments_today' => $one("SELECT COUNT(*) FROM appointments WHERE DATE(start_at) = CURDATE() AND status IN ('pending','confirmed')"),
        'doctors' => $one('SELECT COUNT(*) FROM doctors WHERE is_active = 1'),
        'services' => $one('SELECT COUNT(*) FROM services WHERE is_active = 1'),
        'patients' => $one("SELECT COUNT(*) FROM users WHERE role = 'patient'"),
        'unread_messages' => $one('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0'),
    ],
]);
