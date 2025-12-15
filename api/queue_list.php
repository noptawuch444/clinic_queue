<?php
require_once __DIR__ . '/../config/db.php';

$today = date('Y-m-d');

/* ==========================
   WAITING
========================== */
$waiting = $pdo->prepare("
  SELECT 
    q.id,
    q.queue_number,
    q.status,
    CONCAT(p.first_name,' ',p.last_name) AS fullname,
    r.room_name
  FROM queues q
  JOIN patients p ON p.id = q.patient_id
  JOIN rooms r ON r.id = q.room_id
  WHERE q.queue_date = ?
    AND q.status = 'waiting'
  ORDER BY q.queue_number ASC, q.created_at ASC
");
$waiting->execute([$today]);

/* ==========================
   CURRENT (calling + serving)
========================== */
$current = $pdo->prepare("
  SELECT 
    q.id,
    q.queue_number,
    q.status,
    CONCAT(p.first_name,' ',p.last_name) AS fullname,
    r.room_name
  FROM queues q
  JOIN patients p ON p.id = q.patient_id
  JOIN rooms r ON r.id = q.room_id
  WHERE q.queue_date = ?
    AND q.status IN ('calling','serving')
  ORDER BY 
    CASE q.status 
      WHEN 'calling' THEN 1
      WHEN 'serving' THEN 2
    END,
    q.called_at DESC,
    q.served_at DESC
");
$current->execute([$today]);

/* ==========================
   SKIPPED
========================== */
$skipped = $pdo->prepare("
  SELECT 
    q.id,
    q.queue_number,
    q.status,
    CONCAT(p.first_name,' ',p.last_name) AS fullname,
    r.room_name
  FROM queues q
  JOIN patients p ON p.id = q.patient_id
  JOIN rooms r ON r.id = q.room_id
  WHERE q.queue_date = ?
    AND q.status = 'skipped'
  ORDER BY q.skipped_at DESC
");
$skipped->execute([$today]);

/* ==========================
   CANCELLED
========================== */
$cancelled = $pdo->prepare("
  SELECT 
    q.id,
    q.queue_number,
    q.status,
    CONCAT(p.first_name,' ',p.last_name) AS fullname,
    r.room_name
  FROM queues q
  JOIN patients p ON p.id = q.patient_id
  JOIN rooms r ON r.id = q.room_id
  WHERE q.queue_date = ?
    AND q.status = 'cancelled'
  ORDER BY q.created_at DESC
");
$cancelled->execute([$today]);

/* ==========================
   DONE
========================== */
$done = $pdo->prepare("
  SELECT 
    q.id,
    q.queue_number,
    q.status,
    CONCAT(p.first_name,' ',p.last_name) AS fullname,
    r.room_name
  FROM queues q
  JOIN patients p ON p.id = q.patient_id
  JOIN rooms r ON r.id = q.room_id
  WHERE q.queue_date = ?
    AND q.status = 'done'
  ORDER BY q.done_at DESC
");
$done->execute([$today]);

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
  'waiting'   => $waiting->fetchAll(PDO::FETCH_ASSOC),
  'current'   => $current->fetchAll(PDO::FETCH_ASSOC),
  'skipped'   => $skipped->fetchAll(PDO::FETCH_ASSOC),
  'cancelled' => $cancelled->fetchAll(PDO::FETCH_ASSOC),
  'history'   => $done->fetchAll(PDO::FETCH_ASSOC),
], JSON_UNESCAPED_UNICODE);
