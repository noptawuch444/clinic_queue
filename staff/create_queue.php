<?php
// staff/create_queue.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/logger.php';
require_once __DIR__ . '/../sms/send_sms.php';

allow(['admin','staff']);

/* =====================================================
   รับค่าจาก POST เป็นหลัก + GET เป็น fallback
===================================================== */
$patient_id = (int)($_POST['patient_id'] ?? $_GET['patient_id'] ?? 0);
$room_id    = (int)($_POST['room_id'] ?? $_GET['room_id'] ?? 0);

if ($patient_id <= 0 || $room_id <= 0) {
    http_response_code(400);
    exit('bad_request');
}

$pdo->beginTransaction();

try {
    /* ======================
       ตรวจผู้ป่วย
    ====================== */
    $st = $pdo->prepare("SELECT id FROM patients WHERE id=?");
    $st->execute([$patient_id]);
    if (!$st->fetch()) {
        throw new Exception("patient_not_found");
    }

    /* ======================
       ตรวจห้องตรวจ
    ====================== */
    $st = $pdo->prepare("SELECT id FROM rooms WHERE id=? AND is_active=1");
    $st->execute([$room_id]);
    if (!$st->fetch()) {
        throw new Exception("room_not_found");
    }

    /* ======================
       เช็คคิวซ้ำวันนี้
    ====================== */
    $st = $pdo->prepare("
        SELECT id
        FROM queues
        WHERE patient_id=?
          AND room_id=?
          AND queue_date=CURDATE()
          AND status IN ('waiting','calling','serving','skipped')
        LIMIT 1
        FOR UPDATE
    ");
    $st->execute([$patient_id, $room_id]);

    if ($row = $st->fetch(PDO::FETCH_ASSOC)) {
        $pdo->commit();
        header("Location: /clinic_queue/staff/print_ticket.php?queue_id=".$row['id']);
        exit;
    }

    /* ======================
       หาเลขคิวถัดไป
    ====================== */
    $st = $pdo->prepare("
        SELECT COALESCE(MAX(queue_number),0)
        FROM queues
        WHERE room_id=? AND queue_date=CURDATE()
        FOR UPDATE
    ");
    $st->execute([$room_id]);
    $nextNo = (int)$st->fetchColumn() + 1;

    /* ======================
       INSERT คิวใหม่
       ❌ ไม่ใช้ waiting_pos
    ====================== */
    $st = $pdo->prepare("
        INSERT INTO queues
        (queue_date, queue_number, patient_id, room_id, status, created_at)
        VALUES (CURDATE(), ?, ?, ?, 'waiting', NOW())
    ");
    $st->execute([
        $nextNo,
        $patient_id,
        $room_id
    ]);

    $queueId = (int)$pdo->lastInsertId();

    /* ======================
       Log (กัน FK พัง)
    ====================== */
    $byUserId = $_SESSION['user']['id'] ?? null;

    $pdo->prepare("
        INSERT INTO queue_events
        (queue_id, action, from_status, to_status, by_user_id)
        VALUES (?,?,?,?,?)
    ")->execute([
        $queueId,
        'create',
        null,
        'waiting',
        $byUserId
    ]);

    write_audit(
        $pdo,
        $byUserId,
        'queue_create',
        'queues',
        $queueId
    );

    $pdo->commit();

    /* ======================
       Redirect
    ====================== */
    header("Location: /clinic_queue/staff/print_ticket.php?queue_id=".$queueId);
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo "error: ".$e->getMessage();
}
