<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
$stmt = $pdo->query('SELECT service_id, service_name, service_name_ar, description, description_ar, icon, price, duration_minutes FROM services WHERE is_active = 1 ORDER BY service_id');
json_response(['success' => true, 'services' => $stmt->fetchAll()]);
