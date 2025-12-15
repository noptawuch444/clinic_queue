<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/logger.php';

allow(['admin','staff']);

$msg = '';

/* =====================
   DELETE (Hard Delete)
===================== */
if (isset($_POST['delete_id'])) {
  $id = (int)$_POST['delete_id'];

  try {
    $pdo->beginTransaction();

    // 1) ลบคิวที่ผูกกับผู้ป่วย (กัน FK error)
    $pdo->prepare("DELETE FROM queues WHERE patient_id = ?")->execute([$id]);

    // 2) ลบผู้ป่วย
    $pdo->prepare("DELETE FROM patients WHERE id = ?")->execute([$id]);

    write_audit($pdo, $_SESSION['user']['id'], 'patient_delete_hard', 'patients', $id);

    $pdo->commit();
    $msg = 'ลบข้อมูลผู้ป่วยเรียบร้อยแล้ว';

  } catch (Exception $e) {
    $pdo->rollBack();
    $msg = 'เกิดข้อผิดพลาดในการลบข้อมูล';
  }
}

/* =====================
   UPDATE
===================== */
if (isset($_POST['edit_id'])) {
  $id    = (int)$_POST['edit_id'];
  $first = trim($_POST['first_name'] ?? '');
  $last  = trim($_POST['last_name'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $cid   = trim($_POST['citizen_id'] ?? '');

  $stmt = $pdo->prepare("
    UPDATE patients
    SET first_name = ?,
        last_name  = ?,
        phone      = ?,
        citizen_id = ?,
        updated_at = NOW()
    WHERE id = ?
  ");
  $stmt->execute([$first, $last, $phone, $cid, $id]);

  write_audit($pdo, $_SESSION['user']['id'], 'patient_update', 'patients', $id);
  $msg = 'อัปเดตข้อมูลเรียบร้อยแล้ว';
}

/* =====================
   SEARCH
===================== */
$q = trim($_GET['q'] ?? '');
$like = "%$q%";

$stmt = $pdo->prepare("
  SELECT *
  FROM patients
  WHERE first_name LIKE ?
     OR last_name LIKE ?
     OR phone LIKE ?
     OR citizen_id LIKE ?
  ORDER BY id DESC
  LIMIT 50
");
$stmt->execute([$like, $like, $like, $like]);
$rows = $stmt->fetchAll();

/* =====================
   VIEW
===================== */
layout_start("จัดการข้อมูลผู้ป่วย", "manage_patients");
?>

<!-- Message Alert -->
<?php if ($msg): ?>
<div class="mb-6 rounded-lg bg-green-50 px-6 py-4 text-sm text-green-700 border-l-4 border-green-500 shadow-sm flex items-center animate-fade-in-down" role="alert">
  <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
  <span class="font-medium"><?=h($msg)?></span>
</div>
<?php endif; ?>

<!-- Search Card -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
  <form class="flex flex-col md:flex-row gap-4 items-center">
    <div class="relative flex-1 w-full">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <input name="q" value="<?=h($q)?>" 
               class="block w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-lg leading-5 bg-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#009be0] focus:border-transparent sm:text-sm transition duration-150 ease-in-out font-prompt" 
               placeholder="ค้นหาด้วยชื่อ, นามสกุล, เบอร์โทร หรือเลขบัตรประชาชน...">
    </div>
    <button class="w-full md:w-auto bg-[#0e4b6c] hover:bg-[#0b3c5d] text-white font-medium py-2.5 px-6 rounded-lg shadow-sm transition duration-150 ease-in-out flex items-center justify-center gap-2">
        <span>ค้นหา</span>
    </button>
  </form>
</div>

<!-- Data Table Card -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full whitespace-nowrap text-sm">
      <thead>
        <tr class="bg-slate-50 border-b border-slate-200 text-left font-semibold text-slate-500 uppercase tracking-wider">
          <th class="px-6 py-4">ชื่อ-นามสกุล</th>
          <th class="px-6 py-4">เบอร์โทรศัพท์</th>
          <th class="px-6 py-4">เลขบัตรประชาชน</th>
          <th class="px-6 py-4 text-right w-32">จัดการ</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php foreach ($rows as $p): ?>
        <!-- Main Row -->
        <tr class="hover:bg-slate-50/80 transition-colors duration-150 group">
          <td class="px-6 py-4">
            <div class="flex items-center">
                <div class="h-9 w-9 rounded-full bg-blue-50 text-[#009be0] flex items-center justify-center font-bold text-xs mr-3 border border-blue-100">
                    <?= mb_substr($p['first_name'], 0, 1) ?>
                </div>
                <div class="font-medium text-slate-900">
                    <?=h($p['first_name'].' '.$p['last_name'])?>
                </div>
            </div>
          </td>
          <td class="px-6 py-4 text-slate-600 font-mono">
            <?=h($p['phone'])?>
          </td>
          <td class="px-6 py-4 text-slate-600 font-mono">
            <?=h($p['citizen_id'])?>
          </td>
          <td class="px-6 py-4 text-right">
            <div class="flex justify-end items-center gap-1">
                <button type="button" 
                        onclick="document.getElementById('edit-row-<?= $p['id'] ?>').classList.toggle('hidden');" 
                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200" 
                        title="แก้ไขข้อมูล">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </button>
                
                <form method="post" onsubmit="return confirm('⚠️ คุณต้องการลบข้อมูลผู้ป่วยรายนี้ใช่หรือไม่?\n\nข้อมูลที่เกี่ยวข้องทั้งหมดรวมถึงประวัติคิวจะถูกลบถาวร')" class="inline-block">
                    <input type="hidden" name="delete_id" value="<?=h($p['id'])?>">
                    <button class="p-2 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200" title="ลบข้อมูล">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            </div>
          </td>
        </tr>

        <!-- Edit Form Row (Hidden by default) -->
        <tr id="edit-row-<?= $p['id'] ?>" class="hidden bg-blue-50/40 shadow-inner">
            <td colspan="4" class="px-6 py-4 border-b border-blue-100">
                <form method="post" class="rounded-lg">
                    <input type="hidden" name="edit_id" value="<?=h($p['id'])?>">
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-2 text-blue-800 text-xs font-bold uppercase tracking-wide mb-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            แก้ไขข้อมูล
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">ชื่อจริง</label>
                                <input name="first_name" value="<?=h($p['first_name'])?>" required
                                       class="w-full px-3 py-2 text-sm bg-white border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">นามสกุล</label>
                                <input name="last_name" value="<?=h($p['last_name'])?>" required
                                       class="w-full px-3 py-2 text-sm bg-white border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">เบอร์โทรศัพท์</label>
                                <input name="phone" value="<?=h($p['phone'])?>" 
                                       class="w-full px-3 py-2 text-sm bg-white border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm font-mono">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-500 mb-1">เลขบัตรประชาชน</label>
                                <input name="citizen_id" value="<?=h($p['citizen_id'])?>" 
                                       class="w-full px-3 py-2 text-sm bg-white border border-slate-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm font-mono">
                            </div>
                        </div>
                        <div class="flex justify-end gap-3 pt-2">
                             <button type="button" onclick="document.getElementById('edit-row-<?= $p['id'] ?>').classList.add('hidden')" 
                                     class="px-4 py-2 bg-white text-slate-700 text-sm font-medium rounded-lg border border-slate-300 hover:bg-slate-50 transition shadow-sm">
                                ยกเลิก
                            </button>
                            <button type="submit" 
                                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition shadow-sm flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                บันทึกการเปลี่ยนแปลง
                            </button>
                        </div>
                    </div>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php if (count($rows) === 0): ?>
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <h3 class="mt-2 text-sm font-medium text-slate-900">ไม่พบข้อมูลผู้ป่วย</h3>
            <p class="mt-1 text-sm text-slate-500">ลองค้นหาด้วยคำค้นอื่น หรือเพิ่มผู้ป่วยใหม่</p>
        </div>
    <?php endif; ?>
  </div>
</div>

<?php layout_end(); ?>