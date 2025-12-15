<?php
// api/queue_action.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/logger.php';
require_once __DIR__ . '/../sms/send_sms.php';

allow(['admin','doctor','staff']);
header('Content-Type: application/json; charset=utf-8');

$action  = $_POST['action'] ?? '';
$queueId = (int)($_POST['queue_id'] ?? 0);

if ($action === '' || $queueId <= 0) {
    http_response_code(400);
    echo json_encode(['ok'=>false,'error'=>'bad_request']);
    exit;
}

$pdo->beginTransaction();

try {
    /* =============================
       LOCK QUEUE
    ============================= */
    $stmt = $pdo->prepare("SELECT * FROM queues WHERE id=? FOR UPDATE");
    $stmt->execute([$queueId]);
    $queue = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$queue) {
        throw new Exception('queue_not_found');
    }

    $from   = $queue['status'];
    $to     = $from;
    $roomId = $queue['room_id'];
    $qDate  = $queue['queue_date'];

    /* =============================
       ACTIONS
    ============================= */

    /* ---------- CALL ---------- */
    if ($action === 'call') {

        // reset calling เฉพาะห้องเดียวกัน
        $pdo->prepare("
            UPDATE queues
            SET status='waiting'
            WHERE queue_date = ?
              AND status='calling'
              AND room_id = ?
        ")->execute([$qDate, $roomId]);

        $pdo->prepare("
            UPDATE queues
            SET status='calling',
                called_at=NOW()
            WHERE id=?
        ")->execute([$queueId]);

        $to = 'calling';
    }

    /* ---------- START ---------- */
    elseif ($action === 'start') {

        if ($from !== 'calling') {
            throw new Exception('invalid_start_state');
        }

        $pdo->prepare("
            UPDATE queues
            SET status='serving',
                served_at=NOW()
            WHERE id=?
        ")->execute([$queueId]);

        $to = 'serving';
    }

    /* ---------- DONE ---------- */
    elseif ($action === 'done') {

        if ($from !== 'serving') {
            throw new Exception('invalid_done_state');
        }

        $pdo->prepare("
            UPDATE queues
            SET status='done',
                done_at=NOW()
            WHERE id=?
        ")->execute([$queueId]);

        $to = 'done';
    }

    /* ---------- SKIP ---------- */
    elseif ($action === 'skip') {

        if (in_array($from, ['done','cancelled'], true)) {
            throw new Exception('cannot_skip_closed_queue');
        }

        $pdo->prepare("
            UPDATE queues
            SET status='skipped',
                skipped_at=NOW()
            WHERE id=?
        ")->execute([$queueId]);

        $to = 'skipped';
    }

    /* ---------- RECALL (แก้ไขเพื่อให้ไปต่อท้ายคิว) ---------- */
    elseif ($action === 'recall') {

        if ($from !== 'skipped') {
            throw new Exception('recall_only_skipped');
        }

        // อัปเดต created_at เป็น NOW() เพื่อให้เมื่อเรียงตามเวลา คิวนี้จะไปอยู่ท้ายสุด
        $pdo->prepare("
            UPDATE queues
            SET status='waiting',
                skipped_at=NULL,
                created_at=NOW() 
            WHERE id=?
        ")->execute([$queueId]);

        $to = 'waiting';
    }

    /* ---------- CANCEL ---------- */
    elseif ($action === 'cancel') {

        if (in_array($from, ['done','cancelled'], true)) {
            throw new Exception('queue_already_closed');
        }

        $reason = trim($_POST['reason'] ?? '');

        $pdo->prepare("
            UPDATE queues
            SET status='cancelled',
                cancel_reason=?
            WHERE id=?
        ")->execute([$reason, $queueId]);

        $to = 'cancelled';
    }

    else {
        throw new Exception('unknown_action');
    }

    /* =============================
       QUEUE EVENT LOG
    ============================= */
    $pdo->prepare("
        INSERT INTO queue_events
        (queue_id, action, from_status, to_status, by_user_id)
        VALUES (?,?,?,?,?)
    ")->execute([
        $queueId,
        $action,
        $from,
        $to,
        $_SESSION['user']['id']
    ]);

    $pdo->commit();

    /* =============================
       AUDIT LOG
    ============================= */
    write_audit(
        $pdo,
        $_SESSION['user']['id'],
        'queue_'.$action,
        'queues',
        $queueId,
        ['from'=>$from,'to'=>$to]
    );

} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['ok'=>false,'error'=>$e->getMessage()]);
    exit;
}

/* =============================
   SMS (CALL เท่านั้น)
============================= */
if ($action === 'call') {
    $smsEnabled = (int)get_setting($pdo,'sms_enabled','0');
    $smsOnCall  = (int)get_setting($pdo,'sms_on_calling','1');

    if ($smsEnabled && $smsOnCall) {
        $stmt = $pdo->prepare("
            SELECT q.queue_number,p.first_name,p.last_name,p.phone,r.room_name
            FROM queues q
            JOIN patients p ON p.id=q.patient_id
            JOIN rooms r ON r.id=q.room_id
            WHERE q.id=?
        ");
        $stmt->execute([$queueId]);
        if ($info = $stmt->fetch(PDO::FETCH_ASSOC)) {
            send_sms_queue_calling($pdo, $info);
        }
    }
}

echo json_encode([
    'ok'       => true,
    'action'   => $action,
    'queue_id' => $queueId
]);
exit;