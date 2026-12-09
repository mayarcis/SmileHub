<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$stmt = $pdo->query('SELECT doctor_id, full_name, full_name_ar, specialty, specialty_ar, bio, bio_ar, photo_url FROM doctors WHERE is_active = 1 ORDER BY doctor_id');
json_response(['success' => true, 'doctors' => $stmt->fetchAll()]);
