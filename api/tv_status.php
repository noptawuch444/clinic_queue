<?php
// api/tv_status.php

require_once __DIR__ . '/../config/db.php';

/* =========================
   CALLING
========================= */
$calling = $pdo->query("
  SELECT 
    q.id,
    q.queue_number,
    r.room_name,
    q.called_at
  FROM queues q
  JOIN rooms r ON r.id = q.room_id
  WHERE DATE(q.queue_date) = CURDATE()
    AND q.status = 'calling'
  ORDER BY q.called_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   SERVING
========================= */
$serving = $pdo->query("
  SELECT 
    q.id,
    q.queue_number,
    r.room_name,
    q.served_at
  FROM queues q
  JOIN rooms r ON r.id = q.room_id
  WHERE DATE(q.queue_date) = CURDATE()
    AND q.status = 'serving'
  ORDER BY q.served_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   DONE
========================= */
$done = $pdo->query("
  SELECT 
    q.id,
    q.queue_number,
    r.room_name,
    q.done_at
  FROM queues q
  JOIN rooms r ON r.id = q.room_id
  WHERE DATE(q.queue_date) = CURDATE()
    AND q.status = 'done'
  ORDER BY q.done_at DESC
  LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
  'date'    => date('Y-m-d'),
  'calling' => $calling,
  'serving' => $serving,
  'done'    => $done
], JSON_UNESCAPED_UNICODE);
exit;
