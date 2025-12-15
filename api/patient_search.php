<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

allow(['admin','staff','doctor']);

$q = trim($_GET['q'] ?? '');
$sql = "SELECT id, first_name, last_name, phone, citizen_id
        FROM patients
        WHERE first_name LIKE ? OR last_name LIKE ? OR phone LIKE ? OR citizen_id LIKE ?
        ORDER BY id DESC LIMIT 20";
$like = "%$q%";
$stmt = $pdo->prepare($sql);
$stmt->execute([$like,$like,$like,$like]);

header('Content-Type: application/json; charset=utf-8');
echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);
