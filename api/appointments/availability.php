<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_login();

$doctorId = (int)($_GET['doctor_id'] ?? 0);
$serviceId = (int)($_GET['service_id'] ?? 0);
$date = (string)($_GET['date'] ?? '');

$d = DateTime::createFromFormat('Y-m-d', $date);
if (!$doctorId || !$serviceId || !$d || $d->format('Y-m-d') !== $date || $date < date('Y-m-d')) {
    fail('msg_choose_valid');
}
$day = (int)$d->format('N');

$s = $pdo->prepare('SELECT duration_minutes FROM services WHERE service_id = ? AND is_active = 1');
$s->execute([$serviceId]);
$service = $s->fetch();
if (!$service) {
    fail('msg_service_not_found', 404);
}

$doc = $pdo->prepare('SELECT 1 FROM doctors WHERE doctor_id = ? AND is_active = 1');
$doc->execute([$doctorId]);
if (!$doc->fetchColumn()) {
    fail('msg_service_unavailable');
}

$sch = $pdo->prepare('SELECT start_time, end_time FROM doctor_schedules WHERE doctor_id = ? AND day_of_week = ? AND is_active = 1 ORDER BY start_time');
$sch->execute([$doctorId, $day]);
$schedules = $sch->fetchAll();
if (!$schedules) {
    json_response(['success' => true, 'slots' => [], 'message' => tr('msg_not_scheduled')]);
}

$busy = $pdo->prepare("SELECT start_at, end_at FROM appointments WHERE doctor_id = ? AND DATE(start_at) = ? AND status IN ('pending','confirmed')");
$busy->execute([$doctorId, $date]);
$appointments = $busy->fetchAll();

$duration = (int)$service['duration_minutes'];
$now = new DateTime();
$slots = [];

foreach ($schedules as $schedule) {
    $cursor = new DateTime($date . ' ' . $schedule['start_time']);
    $endSchedule = new DateTime($date . ' ' . $schedule['end_time']);
    while (true) {
        $end = (clone $cursor)->modify('+' . $duration . ' minutes');
        if ($end > $endSchedule) {
            break;
        }
        $isBusy = false;
        foreach ($appointments as $a) {
            if ($cursor < new DateTime($a['end_at']) && $end > new DateTime($a['start_at'])) {
                $isBusy = true;
                break;
            }
        }
        if (!$isBusy && $cursor > $now) {
            $slots[] = ['start' => $cursor->format('H:i:s'), 'end' => $end->format('H:i:s')];
        }
        $cursor->modify('+30 minutes');
    }
}

json_response([
    'success' => true,
    'slots' => $slots,
    'message' => count($slots) ? tr('msg_choose_time') : tr('msg_no_slots'),
]);
