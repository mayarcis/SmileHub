<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_role('admin');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $doctors = $pdo->query(
        'SELECT d.doctor_id, d.full_name, d.full_name_ar, d.specialty, d.specialty_ar, d.bio, d.bio_ar, d.photo_url, d.is_active, u.email AS account_email
         FROM doctors d LEFT JOIN users u ON u.user_id = d.user_id ORDER BY d.doctor_id'
    )->fetchAll();

    $schedules = $pdo->query('SELECT doctor_id, day_of_week, start_time, end_time FROM doctor_schedules WHERE is_active = 1 ORDER BY doctor_id, day_of_week')->fetchAll();
    $byDoctor = [];
    foreach ($schedules as $row) {
        $byDoctor[$row['doctor_id']]['days'][] = (int)$row['day_of_week'];
        $byDoctor[$row['doctor_id']]['start'] = substr($row['start_time'], 0, 5);
        $byDoctor[$row['doctor_id']]['end'] = substr($row['end_time'], 0, 5);
    }
    foreach ($doctors as &$doc) {
        $doc['days'] = $byDoctor[$doc['doctor_id']]['days'] ?? [];
        $doc['start_time'] = $byDoctor[$doc['doctor_id']]['start'] ?? '09:00';
        $doc['end_time'] = $byDoctor[$doc['doctor_id']]['end'] ?? '17:00';
    }
    unset($doc);
    json_response(['success' => true, 'doctors' => $doctors]);
}

require_post();
verify_csrf();
$data = request_json();
$action = (string)($data['action'] ?? 'save');
$id = (int)($data['doctor_id'] ?? 0);

if ($action === 'toggle') {
    if (!$id) {
        fail('msg_invalid_details');
    }
    $pdo->prepare('UPDATE doctors SET is_active = 1 - is_active WHERE doctor_id = ?')->execute([$id]);
    json_response(['success' => true, 'message' => tr('msg_saved')]);
}

$name = clean_text($data['full_name'] ?? '', 120);
$nameAr = clean_text($data['full_name_ar'] ?? '', 120);
$specialty = clean_text($data['specialty'] ?? '', 120);
$specialtyAr = clean_text($data['specialty_ar'] ?? '', 120);
$bio = clean_text($data['bio'] ?? '', 1000);
$bioAr = clean_text($data['bio_ar'] ?? '', 1000);
$photo = clean_text($data['photo_url'] ?? '', 500);
$active = !empty($data['is_active']) ? 1 : 0;
$start = clean_text($data['start_time'] ?? '09:00', 8);
$end = clean_text($data['end_time'] ?? '17:00', 8);
$days = array_values(array_unique(array_filter(array_map('intval', (array)($data['days'] ?? [])), fn($d) => $d >= 1 && $d <= 7)));
$accountEmail = strtolower(clean_text($data['account_email'] ?? '', 190));
$accountPassword = (string)($data['account_password'] ?? '');

if (mb_strlen($name) < 2 || mb_strlen($specialty) < 2 || !valid_time($start) || !valid_time($end) || substr($start, 0, 5) >= substr($end, 0, 5)) {
    fail('msg_invalid_details');
}
if ($photo !== '' && !preg_match('#^(https?://|assets/)#i', $photo)) {
    fail('msg_invalid_details');
}
if ($accountEmail !== '' && !filter_var($accountEmail, FILTER_VALIDATE_EMAIL)) {
    fail('msg_invalid_details');
}
if ($accountPassword !== '' && strlen($accountPassword) < 8) {
    fail('msg_password_short');
}

try {
    $pdo->beginTransaction();

    if ($id) {
        $stmt = $pdo->prepare('UPDATE doctors SET full_name = ?, full_name_ar = ?, specialty = ?, specialty_ar = ?, bio = ?, bio_ar = ?, photo_url = ?, is_active = ? WHERE doctor_id = ?');
        $stmt->execute([$name, $nameAr ?: null, $specialty, $specialtyAr ?: null, $bio ?: null, $bioAr ?: null, $photo ?: null, $active, $id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO doctors (full_name, full_name_ar, specialty, specialty_ar, bio, bio_ar, photo_url, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$name, $nameAr ?: null, $specialty, $specialtyAr ?: null, $bio ?: null, $bioAr ?: null, $photo ?: null, $active]);
        $id = (int)$pdo->lastInsertId();
    }

    // Replace the weekly schedule (one working window per selected day).
    $pdo->prepare('DELETE FROM doctor_schedules WHERE doctor_id = ?')->execute([$id]);
    $ins = $pdo->prepare('INSERT INTO doctor_schedules (doctor_id, day_of_week, start_time, end_time) VALUES (?, ?, ?, ?)');
    foreach ($days as $day) {
        $ins->execute([$id, $day, substr($start, 0, 5) . ':00', substr($end, 0, 5) . ':00']);
    }

    // Optional login account for the doctor (role = doctor), linked to this profile.
    if ($accountEmail !== '' || $accountPassword !== '') {
        $linked = $pdo->prepare('SELECT user_id FROM doctors WHERE doctor_id = ?');
        $linked->execute([$id]);
        $userId = $linked->fetchColumn();

        if ($userId) {
            if ($accountPassword !== '') {
                $pdo->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?')->execute([password_hash($accountPassword, PASSWORD_DEFAULT), $userId]);
            }
        } else {
            if ($accountEmail === '' || $accountPassword === '') {
                $pdo->rollBack();
                fail('msg_doctor_account_needed');
            }
            $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'doctor')")
                ->execute([$name, $accountEmail, password_hash($accountPassword, PASSWORD_DEFAULT)]);
            $newUserId = (int)$pdo->lastInsertId();
            $pdo->prepare('UPDATE doctors SET user_id = ? WHERE doctor_id = ?')->execute([$newUserId, $id]);
        }
    }

    $pdo->commit();
    json_response(['success' => true, 'message' => tr('msg_saved')]);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if ($e->getCode() === '23000') {
        fail('msg_email_exists', 409);
    }
    throw $e;
}
