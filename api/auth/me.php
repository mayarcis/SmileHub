<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
json_response(['success' => true, 'user' => current_user($pdo), 'csrf' => $_SESSION['csrf_token']]);
