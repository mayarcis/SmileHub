<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');

$status = (string)($_GET['status'] ?? '');
$search = clean_text($_GET['q'] ?? '', 100);

$sql = 'SELECT a.appointment_id, a.start_at, a.end_at, a.status, a.patient_notes,
               p.full_name AS patient_name, p.email AS patient_email, p.phone AS patient_phone,
               s.service_name, s.service_name_ar,
               d.full_name AS doctor_name, d.full_name_ar AS doctor_name_ar
        FROM appointments a
        JOIN users p ON p.user_id = a.patient_id
        JOIN services s ON s.service_id = a.service_id
        JOIN doctors d ON d.doctor_id = a.doctor_id';
$where = [];
$params = [];

if (in_array($status, ['pending', 'confirmed', 'cancelled', 'completed'], true)) {
    $where[] = 'a.status = ?';
    $params[] = $status;
}
if ($search !== '') {
    $where[] = '(p.full_name LIKE ? OR p.email LIKE ? OR d.full_name LIKE ?)';
    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like);
}
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY a.start_at DESC LIMIT 500';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
json_response(['success' => true, 'appointments' => $stmt->fetchAll()]);
