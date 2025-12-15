<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

allow(['admin','staff']);

$queue_id = (int)($_GET['queue_id'] ?? 0);
$stmt = $pdo->prepare("
  SELECT q.id,q.queue_number,q.queue_date,
         p.first_name,p.last_name,p.phone,p.citizen_id,
         r.room_name
  FROM queues q
  JOIN patients p ON p.id=q.patient_id
  JOIN rooms r ON r.id=q.room_id
  WHERE q.id=?
");
$stmt->execute([$queue_id]);
$info = $stmt->fetch();
if(!$info){ exit("not found"); }

page_header("Print Ticket");
?>
<style>
@media print { .no-print{display:none;} body{background:white;} }
.ticket { width: 80mm; margin: 0 auto; }
</style>

<div class="no-print p-4">
  <button onclick="doPrint()" class="bg-slate-900 text-white px-4 py-2 rounded-lg">พิมพ์บัตรคิว</button>
  <a href="/clinic_queue/staff/register_patient.php" class="ml-2 underline">กลับ</a>
</div>

<div class="ticket bg-white p-4">
  <div class="text-center font-bold text-lg"><?=h(get_setting($pdo,'clinic_name','Clinic'))?></div>
  <div class="text-center text-sm text-slate-600">Queue Ticket</div>
  <div class="my-4 text-center">
    <div class="text-5xl font-extrabold">Q<?=h($info['queue_number'])?></div>
    <div class="text-base mt-2"><?=h($info['room_name'])?></div>
  </div>
  <div class="text-sm">
    <div>ชื่อ: <?=h($info['first_name'].' '.$info['last_name'])?></div>
    <div>วันที่: <?=h($info['queue_date'])?></div>
  </div>
  <div class="text-center text-xs text-slate-500 mt-4">กรุณารอเรียกคิว</div>
</div>

<script>
function doPrint(){
  window.print();
  setTimeout(()=>{ window.location.href='/clinic_queue/staff/register_patient.php'; }, 600);
}
</script>

<?php page_footer(); ?>
