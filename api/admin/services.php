<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');

const SERVICE_ICONS = ['bi-stars', 'bi-shield-check', 'bi-emoji-smile', 'bi-heart-pulse', 'bi-search-heart', 'bi-bandaid', 'bi-gem', 'bi-clipboard2-pulse'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $stmt = $pdo->query('SELECT service_id, service_name, service_name_ar, description, description_ar, icon, price, duration_minutes, is_active FROM services ORDER BY service_id');
    json_response(['success' => true, 'services' => $stmt->fetchAll(), 'icons' => SERVICE_ICONS]);
}

require_post();
verify_csrf();
$data = request_json();
$action = (string)($data['action'] ?? 'save');
$id = (int)($data['service_id'] ?? 0);

if ($action === 'toggle') {
    if (!$id) {
        fail('msg_invalid_details');
    }
    $pdo->prepare('UPDATE services SET is_active = 1 - is_active WHERE service_id = ?')->execute([$id]);
    json_response(['success' => true, 'message' => tr('msg_saved')]);
}

$name = clean_text($data['service_name'] ?? '', 120);
$nameAr = clean_text($data['service_name_ar'] ?? '', 120);
$desc = clean_text($data['description'] ?? '', 1000);
$descAr = clean_text($data['description_ar'] ?? '', 1000);
$icon = in_array($data['icon'] ?? '', SERVICE_ICONS, true) ? $data['icon'] : 'bi-stars';
$price = is_numeric($data['price'] ?? null) ? round((float)$data['price'], 2) : -1;
$duration = (int)($data['duration_minutes'] ?? 0);
$active = !empty($data['is_active']) ? 1 : 0;

if (mb_strlen($name) < 2 || $price < 0 || $price > 100000 || $duration < 10 || $duration > 480) {
    fail('msg_invalid_details');
}

if ($id) {
    $stmt = $pdo->prepare('UPDATE services SET service_name = ?, service_name_ar = ?, description = ?, description_ar = ?, icon = ?, price = ?, duration_minutes = ?, is_active = ? WHERE service_id = ?');
    $stmt->execute([$name, $nameAr ?: null, $desc ?: null, $descAr ?: null, $icon, $price, $duration, $active, $id]);
} else {
    $stmt = $pdo->prepare('INSERT INTO services (service_name, service_name_ar, description, description_ar, icon, price, duration_minutes, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$name, $nameAr ?: null, $desc ?: null, $descAr ?: null, $icon, $price, $duration, $active]);
}
json_response(['success' => true, 'message' => tr('msg_saved')]);
