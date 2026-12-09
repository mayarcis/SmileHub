<?php
declare(strict_types=1);
/*
 * SmileHub one-click installer.
 * Open http://localhost/SmileHub/install.php once: it creates the database, the tables,
 * the sample clinic data and three demo accounts (admin, doctor, patient).
 * It is available from localhost only and locks itself after a successful install.
 */
$config = require __DIR__ . '/config/config.php';
date_default_timezone_set($config['timezone']);
session_name('SMILEHUBINSTALL');
session_start();

$remote = $_SERVER['REMOTE_ADDR'] ?? '';
$allowed = in_array($remote, ['127.0.0.1', '::1'], true) || ALLOW_REMOTE_INSTALL;
if (!$allowed) {
    http_response_code(403);
    exit('The installer can only be used from localhost.');
}

if (empty($_SESSION['install_token'])) {
    $_SESSION['install_token'] = bin2hex(random_bytes(16));
}

$lockFile = __DIR__ . '/config/installed.lock';
$installed = is_file($lockFile);
$error = null;
$done = false;

const DEMO_ACCOUNTS = [
    ['role' => 'admin',   'name' => 'Clinic Admin',  'email' => 'admin@smilehub.example',   'password' => 'Admin@12345',   'phone' => null],
    ['role' => 'doctor',  'name' => 'Dr. Adam Khalil', 'email' => 'doctor@smilehub.example',  'password' => 'Doctor@12345',  'phone' => null],
    ['role' => 'patient', 'name' => 'Demo Patient',  'email' => 'patient@smilehub.example', 'password' => 'Patient@12345', 'phone' => '+962 79 000 0001'],
];

function check_items(): array {
    $items = [
        ['PHP 7.4 or newer (found ' . PHP_VERSION . ')', version_compare(PHP_VERSION, '7.4.0', '>='), true],
        ['PDO MySQL extension', extension_loaded('pdo_mysql'), true],
        ['mbstring extension', extension_loaded('mbstring'), true],
        ['cURL extension (needed only for Google sign-in)', extension_loaded('curl'), false],
    ];
    try {
        new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $items[] = ['MySQL server reachable at ' . DB_HOST . ':' . DB_PORT, true, true];
    } catch (Throwable $e) {
        $items[] = ['MySQL server reachable at ' . DB_HOST . ':' . DB_PORT . ' – start MySQL in XAMPP and check config/config.php', false, true];
    }
    $items[] = ['config/ folder is writable (to store the install lock)', is_writable(__DIR__ . '/config'), true];
    return $items;
}

function next_working_day(DateTime $from, int $step): DateTime {
    $d = clone $from;
    while (!in_array((int)$d->format('N'), [7, 1, 2, 3, 4], true)) {
        $d->modify(($step > 0 ? '+' : '-') . '1 day');
    }
    return $d;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$installed) {
    try {
        if (!hash_equals($_SESSION['install_token'], (string)($_POST['token'] ?? ''))) {
            throw new RuntimeException('Invalid form token. Reload the page and try again.');
        }
        if (!preg_match('/^[A-Za-z0-9_]+$/', DB_NAME)) {
            throw new RuntimeException('DB_NAME may contain only letters, numbers and underscores.');
        }

        $pdo = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        $pdo->exec('USE `' . DB_NAME . '`');

        // 1) schema + sample clinic data
        $sql = (string)file_get_contents(__DIR__ . '/database/smilehub.sql');
        $sql = preg_replace('/^\s*--.*$/m', '', $sql);
        foreach (preg_split('/;\s*(?:\r?\n|$)/', $sql) as $statement) {
            $statement = trim($statement);
            if ($statement === '' || preg_match('/^(CREATE DATABASE|USE)\b/i', $statement)) {
                continue;
            }
            $pdo->exec($statement);
        }

        // 2) demo accounts
        $insUser = $pdo->prepare('INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)');
        $ids = [];
        foreach (DEMO_ACCOUNTS as $acc) {
            $insUser->execute([$acc['name'], $acc['email'], $acc['phone'], password_hash($acc['password'], PASSWORD_DEFAULT), $acc['role']]);
            $ids[$acc['role']] = (int)$pdo->lastInsertId();
        }
        $pdo->prepare("UPDATE doctors SET user_id = ? WHERE full_name = 'Dr. Adam Khalil'")->execute([$ids['doctor']]);

        // 3) a few sample appointments and one contact message so the dashboards are not empty
        $doctorId = fn(string $name) => (int)$pdo->query("SELECT doctor_id FROM doctors WHERE full_name = " . $pdo->quote($name))->fetchColumn();
        $service = function (string $name) use ($pdo): array {
            $st = $pdo->prepare('SELECT service_id, duration_minutes FROM services WHERE service_name = ?');
            $st->execute([$name]);
            return $st->fetch();
        };
        $insAppt = $pdo->prepare('INSERT INTO appointments (patient_id, doctor_id, service_id, start_at, end_at, status, patient_notes) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $samples = [
            ['Dr. Adam Khalil', 'Dental Cleaning', next_working_day(new DateTime('-1 day'), -1), '10:00', 'completed', null],
            ['Dr. Omar Haddad', 'Teeth Whitening', next_working_day(new DateTime('+1 day'), 1), '11:00', 'confirmed', null],
            ['Dr. Sarah Nasser', 'Orthodontic Consultation', next_working_day(new DateTime('+3 days'), 1), '09:30', 'pending', 'First visit, please call me before the appointment.'],
        ];
        foreach ($samples as [$doctorName, $serviceName, $day, $time, $status, $notes]) {
            $svc = $service($serviceName);
            $start = new DateTime($day->format('Y-m-d') . ' ' . $time . ':00');
            $end = (clone $start)->modify('+' . (int)$svc['duration_minutes'] . ' minutes');
            $insAppt->execute([$ids['patient'], $doctorId($doctorName), $svc['service_id'], $start->format('Y-m-d H:i:s'), $end->format('Y-m-d H:i:s'), $status, $notes]);
        }
        $pdo->prepare('INSERT INTO contact_messages (full_name, email, subject, message) VALUES (?, ?, ?, ?)')
            ->execute(['Sample Visitor', 'visitor@example.com', 'Question about teeth whitening', 'Hello, how long does a whitening session take and is it suitable for sensitive teeth?']);

        file_put_contents($lockFile, 'Installed on ' . date('c') . "\nDelete this file to run the installer again (this recreates all tables and deletes existing data).\n");
        $installed = true;
        $done = true;
        $_SESSION['install_token'] = bin2hex(random_bytes(16));
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$checks = check_items();
$allOk = true;
foreach ($checks as $c) { if ($c[2] && !$c[1]) { $allOk = false; } }
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>SmileHub installer</title>
<style>
 body{font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#f6f2eb;color:#29333d;margin:0;padding:32px 16px}
 .card{max-width:720px;margin:0 auto;background:#fff;padding:34px 38px;box-shadow:0 18px 55px rgba(33,43,54,.09)}
 h1{margin:0 0 4px;color:#202d3b} h1 span{color:#a88755} p.lead{color:#75808a;margin-top:0}
 ul{list-style:none;padding:0;margin:20px 0} li{padding:9px 0;border-bottom:1px solid #eee;display:flex;gap:10px}
 .ok{color:#39764d;font-weight:700}.bad{color:#a45b53;font-weight:700}.warn{color:#9a7738;font-weight:700}
 table{border-collapse:collapse;width:100%;margin:16px 0}td,th{border:1px solid #e8e4dc;padding:9px 12px;text-align:left;font-size:14px}th{background:#f6f2eb}
 button,.btn{background:#202d3b;color:#fff;border:0;padding:13px 22px;font-size:15px;cursor:pointer;text-decoration:none;display:inline-block;margin:4px 6px 4px 0}
 .btn.gold{background:#c6a878}.alert{padding:12px 16px;margin:16px 0;font-size:14px}.alert.err{background:#f7e9e7;color:#7c3b34}.alert.ok{background:#e7f2eb;color:#245a38}.alert.warn{background:#f7f0df;color:#7a5c1e}
 code{background:#f3f1ec;padding:2px 6px}
</style></head><body><div class="card">
<h1>Smile<span>Hub</span> installer</h1>
<p class="lead">Creates the database, sample data and demo accounts in one click.</p>

<ul>
<?php foreach ($checks as [$label, $ok, $required]): ?>
  <li><span class="<?= $ok ? 'ok' : ($required ? 'bad' : 'warn') ?>"><?= $ok ? '✔' : ($required ? '✘' : '!') ?></span><span><?= $h($label) ?></span></li>
<?php endforeach; ?>
</ul>

<?php if ($error): ?><div class="alert err"><strong>Installation failed:</strong> <?= $h($error) ?></div><?php endif; ?>

<?php if ($done): ?>
  <div class="alert ok"><strong>Installation completed.</strong> Use these demo accounts to test every part of the system:</div>
  <table><tr><th>Role</th><th>Email</th><th>Password</th><th>Opens</th></tr>
  <?php foreach (DEMO_ACCOUNTS as $a): ?>
    <tr><td><?= $h(ucfirst($a['role'])) ?></td><td><code><?= $h($a['email']) ?></code></td><td><code><?= $h($a['password']) ?></code></td><td><?= $a['role'] === 'admin' ? 'Admin dashboard' : ($a['role'] === 'doctor' ? 'Doctor dashboard' : 'Patient dashboard') ?></td></tr>
  <?php endforeach; ?>
  </table>
  <div class="alert warn">These are demo passwords. Change them (Profile → Change password) before any real use.</div>
  <a class="btn gold" href="public/login.php">Open the login page →</a> <a class="btn" href="public/index.php">Open the website</a>
<?php elseif ($installed): ?>
  <div class="alert ok"><strong>SmileHub is already installed.</strong></div>
  <p>To reinstall from scratch, delete <code>config/installed.lock</code> and reload this page (all existing data will be erased).</p>
  <a class="btn gold" href="public/index.php">Open the website</a> <a class="btn" href="public/login.php">Log in</a>
<?php else: ?>
  <div class="alert warn">Installing (re)creates the <code><?= $h(DB_NAME) ?></code> database tables. Existing SmileHub data in that database will be erased.</div>
  <form method="post"><input type="hidden" name="token" value="<?= $h($_SESSION['install_token']) ?>">
    <button type="submit" <?= $allOk ? '' : 'disabled' ?>>Install SmileHub</button>
    <?php if (!$allOk): ?><p class="bad">Fix the items marked ✘ above first, then reload this page.</p><?php endif; ?>
  </form>
<?php endif; ?>
</div></body></html>
