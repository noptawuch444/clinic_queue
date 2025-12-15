<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

allow(['doctor','admin']);

$room_id = (int)($_GET['room_id'] ?? 1);

function one(PDO $pdo, string $sql, array $params = []) {
    $st = $pdo->prepare($sql);
    $st->execute($params);
    return $st->fetch(PDO::FETCH_ASSOC);
}

$calling = one($pdo, "
    SELECT id, queue_number
    FROM queues
    WHERE queue_date = CURDATE()
      AND status='calling'
      AND room_id=?
    ORDER BY called_at DESC
    LIMIT 1
", [$room_id]);

$serving = one($pdo, "
    SELECT id, queue_number
    FROM queues
    WHERE queue_date = CURDATE()
      AND status='serving'
      AND room_id=?
    ORDER BY served_at DESC
    LIMIT 1
", [$room_id]);

$next = one($pdo, "
    SELECT id, queue_number
    FROM queues
    WHERE queue_date = CURDATE()
      AND status='waiting'
      AND room_id=?
    ORDER BY queue_number ASC, created_at ASC
    LIMIT 1
", [$room_id]);

echo json_encode([
    'ok' => true,
    'calling' => $calling,
    'serving' => $serving,
    'next' => $next
], JSON_UNESCAPED_UNICODE);
