<?php
declare(strict_types=1);
// Optional CLI helper: php scripts/create_admin.php "Full Name" "email@example.com" "StrongPassword"
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("CLI only.\n"); }
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

if ($argc !== 4) { exit("Usage: php scripts/create_admin.php \"Full Name\" \"email@example.com\" \"StrongPassword\"\n"); }
$name = trim($argv[1]); $email = strtolower(trim($argv[2])); $password = $argv[3];
if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
    exit("Use a valid name/email and a password of at least 12 characters.\n");
}
try {
    $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'admin')")
        ->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
    echo "Admin account created.\n";
} catch (PDOException $e) {
    exit("Could not create admin. The email may already exist.\n");
}
