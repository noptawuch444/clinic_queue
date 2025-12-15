<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/logger.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$uid = $_SESSION['user']['id'] ?? null;
if ($uid) write_audit($pdo, (int)$uid, 'logout');

session_destroy();
header("Location: /clinic_queue/login/index.php");
exit;
