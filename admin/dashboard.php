<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

allow(['admin']);

$today = date('Y-m-d');

$kpiStatus = $pdo->prepare("SELECT status, COUNT(*) total FROM queues WHERE queue_date=? GROUP BY status");
$kpiStatus->execute([$today]);
$stats = $kpiStatus->fetchAll();

$avg = $pdo->prepare("
  SELECT
    AVG(TIMESTAMPDIFF(MINUTE, created_at, called_at)) AS avg_wait,
    AVG(TIMESTAMPDIFF(MINUTE, served_at, done_at)) AS avg_serv
  FROM queues
  WHERE queue_date=? AND called_at IS NOT NULL AND served_at IS NOT NULL AND done_at IS NOT NULL
");
$avg->execute([$today]);
$avgRow = $avg->fetch();

$sms = $pdo->query("SELECT status, COUNT(*) total FROM sms_logs WHERE DATE(created_at)=CURDATE() GROUP BY status")->fetchAll();

layout_start("Dashboard","dashboard");
?>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
  <div class="bg-white rounded-xl shadow p-4">
    <div class="text-sm text-slate-600">Average Wait (min)</div>
    <div class="text-3xl font-bold"><?=h((int)($avgRow['avg_wait'] ?? 0))?></div>
  </div>
  <div class="bg-white rounded-xl shadow p-4">
    <div class="text-sm text-slate-600">Average Serving (min)</div>
    <div class="text-3xl font-bold"><?=h((int)($avgRow['avg_serv'] ?? 0))?></div>
  </div>
  <div class="bg-white rounded-xl shadow p-4">
    <div class="text-sm text-slate-600">SMS Today</div>
    <div class="text-sm mt-2">
      <?php foreach($sms as $s): ?>
        <div><?=h($s['status'])?>: <b><?=h($s['total'])?></b></div>
      <?php endforeach; ?>
      <?php if(!$sms): ?><div class="text-slate-500">-</div><?php endif; ?>
    </div>
  </div>
</div>

<div class="bg-white rounded-xl shadow p-4 mt-4">
  <div class="font-semibold mb-2">Queue Status Today</div>
  <div class="grid grid-cols-2 md:grid-cols-6 gap-2 text-sm">
    <?php foreach($stats as $st): ?>
      <div class="border rounded-lg p-3 bg-slate-50">
        <div class="text-slate-600"><?=h($st['status'])?></div>
        <div class="text-xl font-bold"><?=h($st['total'])?></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php layout_end(); ?>
