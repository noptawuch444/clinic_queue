<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

allow(['admin']);

// 1. รับค่าวันที่จาก URL (ถ้าไม่มีให้เป็นวันนี้)
$filterDate = $_GET['date'] ?? date('Y-m-d');

// ตรวจสอบ format วันที่เบื้องต้น
$d = DateTime::createFromFormat('Y-m-d', $filterDate);
if (!$d || $d->format('Y-m-d') !== $filterDate) {
    $filterDate = date('Y-m-d'); // fallback
}

/* =========================================
   1. Overview Counts (สรุปยอดรวมของวันที่เลือก)
   ========================================= */
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'waiting' THEN 1 ELSE 0 END) as waiting,
        SUM(CASE WHEN status = 'calling' THEN 1 ELSE 0 END) as calling,
        SUM(CASE WHEN status = 'serving' THEN 1 ELSE 0 END) as serving,
        SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) as done,
        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
        SUM(CASE WHEN status = 'skipped' THEN 1 ELSE 0 END) as skipped
    FROM queues 
    WHERE queue_date = ?
");
$stmt->execute([$filterDate]);
$overview = $stmt->fetch(PDO::FETCH_ASSOC);

/* =========================================
   2. Average Times (เวลาเฉลี่ยของวันที่เลือก)
   ========================================= */
$stmtAvg = $pdo->prepare("
    SELECT 
        AVG(TIMESTAMPDIFF(MINUTE, created_at, called_at)) as avg_wait,
        AVG(TIMESTAMPDIFF(MINUTE, served_at, done_at)) as avg_service
    FROM queues 
    WHERE queue_date = ? 
      AND called_at IS NOT NULL 
      AND served_at IS NOT NULL 
      AND done_at IS NOT NULL
");
$stmtAvg->execute([$filterDate]);
$avgs = $stmtAvg->fetch(PDO::FETCH_ASSOC);

/* =========================================
   3. Room Statistics (สถิติรายห้องของวันที่เลือก)
   ========================================= */
$stmtRooms = $pdo->prepare("
    SELECT r.room_name, COUNT(q.id) as count,
           SUM(CASE WHEN q.status = 'done' THEN 1 ELSE 0 END) as done_count
    FROM rooms r
    LEFT JOIN queues q ON q.room_id = r.id AND q.queue_date = ?
    WHERE r.is_active = 1
    GROUP BY r.id, r.room_name
    ORDER BY r.id ASC
");
$stmtRooms->execute([$filterDate]);
$roomStats = $stmtRooms->fetchAll(PDO::FETCH_ASSOC);

/* =========================================
   4. SMS Logs (สถานะ SMS ของวันที่เลือก)
   ========================================= */
$stmtSMS = $pdo->prepare("
    SELECT status, COUNT(*) as total 
    FROM sms_logs 
    WHERE DATE(created_at) = ? 
    GROUP BY status
");
$stmtSMS->execute([$filterDate]);
$smsStats = $stmtSMS->fetchAll(PDO::FETCH_ASSOC);

/* =========================================
   5. Recent Activity (ความเคลื่อนไหวล่าสุดของวันที่เลือก)
   ========================================= */
$stmtRecent = $pdo->prepare("
    SELECT q.queue_number, q.status, r.room_name, p.first_name, p.last_name, q.created_at
    FROM queues q
    LEFT JOIN patients p ON q.patient_id = p.id
    LEFT JOIN rooms r ON q.room_id = r.id
    WHERE q.queue_date = ?
    ORDER BY q.id DESC
    LIMIT 5
");
$stmtRecent->execute([$filterDate]);
$recentActivities = $stmtRecent->fetchAll(PDO::FETCH_ASSOC);

/* =========================================
   6. Daily Summary (ย้อนหลัง 7 วัน จากวันที่เลือก)
   ========================================= */
$stmtHistory = $pdo->prepare("
    SELECT 
        queue_date,
        COUNT(*) as total,
        SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) as done_count,
        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count
    FROM queues
    WHERE queue_date >= DATE_SUB(?, INTERVAL 6 DAY)
      AND queue_date <= ?
    GROUP BY queue_date
    ORDER BY queue_date DESC
");
$stmtHistory->execute([$filterDate, $filterDate]);
$history = $stmtHistory->fetchAll(PDO::FETCH_ASSOC);

// หาค่าสูงสุดเพื่อทำกราฟแท่ง
$maxTotal = 0;
foreach ($history as $h) {
    if ($h['total'] > $maxTotal) $maxTotal = $h['total'];
}
if ($maxTotal == 0) $maxTotal = 1;

layout_start("Dashboard (ภาพรวมระบบ)", "dashboard");
?>

<div class="max-w-7xl mx-auto space-y-8 font-prompt pb-10">

    <!-- Header & Date Filter -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">ภาพรวมระบบคิว</h2>
            <!-- Form เลือกวันที่ -->
            <form id="filterForm" method="get" class="flex items-center gap-2 mt-2">
                <span class="inline-block w-2.5 h-2.5 rounded-full <?= $filterDate == date('Y-m-d') ? 'bg-green-500 animate-pulse' : 'bg-slate-400' ?> mr-1"></span>
                <label for="date" class="text-slate-600 text-sm font-medium">ข้อมูลประจำวันที่:</label>
                <input type="date" id="date" name="date" value="<?= h($filterDate) ?>" 
                       class="bg-white border border-slate-300 text-slate-700 text-sm rounded-lg focus:ring-[#009be0] focus:border-[#009be0] block p-1.5 px-3 shadow-sm transition-colors cursor-pointer hover:border-[#009be0]"
                       onchange="document.getElementById('filterForm').submit()">
            </form>
        </div>
        
        <div class="flex items-center gap-2">
            <!-- ปุ่มกลับสู่วันนี้ (แสดงเฉพาะเมื่อไม่ได้เลือกวันนี้) -->
            <?php if($filterDate !== date('Y-m-d')): ?>
            <a href="dashboard.php" class="group flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-50 border border-blue-200 rounded-xl text-blue-600 hover:bg-blue-100 transition-all shadow-sm font-medium text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                กลับสู่วันนี้
            </a>
            <?php endif; ?>

            <button onclick="location.reload()" class="group flex items-center justify-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-600 hover:border-[#009be0] hover:text-[#009be0] transition-all shadow-sm font-medium text-sm">
                <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                อัปเดตข้อมูล
            </button>
        </div>
    </div>

    <!-- 1. Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total -->
        <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl p-6 text-white shadow-lg shadow-blue-200 relative overflow-hidden">
            <div class="absolute right-0 top-0 opacity-10 transform translate-x-2 -translate-y-2">
                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20"><path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/></svg>
            </div>
            <p class="text-blue-100 text-sm font-medium mb-1">คิวทั้งหมด (<?= date('d/m', strtotime($filterDate)) ?>)</p>
            <h3 class="text-4xl font-bold"><?= number_format($overview['total']) ?></h3>
            <div class="mt-4 flex items-center text-xs text-blue-200 bg-white/10 w-fit px-2 py-1 rounded-lg backdrop-blur-sm">
                <span class="mr-1">●</span> <?= number_format($overview['skipped']) ?> ข้าม / <?= number_format($overview['cancelled']) ?> ยกเลิก
            </div>
        </div>

        <!-- Waiting -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex flex-col justify-between relative group hover:shadow-md transition-shadow">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <p class="text-slate-500 text-sm font-medium">รอเรียกคิว</p>
                    <span class="bg-amber-100 text-amber-600 p-2 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span>
                </div>
                <h3 class="text-3xl font-bold text-amber-500"><?= number_format($overview['waiting']) ?></h3>
            </div>
            <div class="mt-2 w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                <div class="bg-amber-500 h-1.5 rounded-full" style="width: <?= $overview['total'] > 0 ? ($overview['waiting']/$overview['total'])*100 : 0 ?>%"></div>
            </div>
        </div>

        <!-- In Process -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex flex-col justify-between relative group hover:shadow-md transition-shadow">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <p class="text-slate-500 text-sm font-medium">กำลังดำเนินการ</p>
                    <span class="bg-sky-100 text-sky-600 p-2 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg></span>
                </div>
                <div class="flex items-end gap-2">
                    <h3 class="text-3xl font-bold text-[#009be0]"><?= number_format($overview['calling'] + $overview['serving']) ?></h3>
                    <span class="text-xs text-slate-400 mb-1">คิว</span>
                </div>
                <p class="text-xs text-slate-400 mt-1">เรียกอยู่ <?= $overview['calling'] ?> / ตรวจอยู่ <?= $overview['serving'] ?></p>
            </div>
        </div>

        <!-- Completed -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex flex-col justify-between relative group hover:shadow-md transition-shadow">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <p class="text-slate-500 text-sm font-medium">เสร็จสิ้นแล้ว</p>
                    <span class="bg-emerald-100 text-emerald-600 p-2 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span>
                </div>
                <h3 class="text-3xl font-bold text-emerald-500"><?= number_format($overview['done']) ?></h3>
            </div>
            <div class="mt-2 w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                <div class="bg-emerald-500 h-1.5 rounded-full" style="width: <?= $overview['total'] > 0 ? ($overview['done']/$overview['total'])*100 : 0 ?>%"></div>
            </div>
        </div>
    </div>

    <!-- 2. Main Stats Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: Daily History & Room Stats -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Daily History (Last 7 Days from Selected Date) -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <h3 class="text-lg font-bold text-slate-800">สถิติ</h3>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-xs text-slate-500 uppercase bg-slate-50 font-semibold">
                            <tr>
                                <th class="px-6 py-3">วันที่</th>
                                <th class="px-6 py-3 w-1/3">ปริมาณคิว</th>
                                <th class="px-6 py-3 text-right">ทั้งหมด</th>
                                <th class="px-6 py-3 text-right text-emerald-600">เสร็จสิ้น</th>
                                <th class="px-6 py-3 text-right text-red-500">ยกเลิก</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach($history as $h): ?>
                            <?php 
                                // คำนวณความยาวกราฟแท่ง
                                $width = ($h['total'] / $maxTotal) * 100;
                                $isSelected = ($h['queue_date'] == $filterDate);
                                $isRealToday = ($h['queue_date'] == date('Y-m-d'));
                            ?>
                            <tr class="hover:bg-slate-50 transition-colors <?= $isSelected ? 'bg-blue-50/50' : '' ?>">
                                <td class="px-6 py-4 font-medium text-slate-700 whitespace-nowrap">
                                    <?= date('d/m/Y', strtotime($h['queue_date'])) ?>
                                    <?php if($isRealToday): ?><span class="ml-2 text-[10px] bg-green-100 text-green-600 px-1.5 py-0.5 rounded">วันนี้</span><?php endif; ?>
                                    <?php if($isSelected && !$isRealToday): ?><span class="ml-2 text-[10px] bg-blue-100 text-blue-600 px-1.5 py-0.5 rounded">เลือกอยู่</span><?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="h-2 rounded-full bg-indigo-100 w-full overflow-hidden">
                                            <div class="h-full bg-indigo-500 rounded-full" style="width: <?= $width ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-slate-700"><?= number_format($h['total']) ?></td>
                                <td class="px-6 py-4 text-right text-emerald-600 font-medium"><?= number_format($h['done_count']) ?></td>
                                <td class="px-6 py-4 text-right text-red-500"><?= number_format($h['cancelled_count']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($history)): ?>
                                <tr><td colspan="5" class="p-6 text-center text-slate-400">ไม่พบข้อมูลประวัติในช่วงนี้</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Room Stats & Time Metrics -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Room Stats -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="text-base font-bold text-slate-800">แยกตามห้องตรวจ</h3>
                    </div>
                    <div class="p-2">
                        <table class="w-full text-sm">
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach($roomStats as $rs): ?>
                                <tr class="group">
                                    <td class="px-4 py-3 font-medium text-slate-700"><?= h($rs['room_name']) ?></td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="text-slate-800 font-bold"><?= h($rs['count']) ?> <span class="text-xs text-slate-400 font-normal">คิว</span></div>
                                        <div class="text-[10px] text-emerald-600">เสร็จ <?= h($rs['done_count']) ?></div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($roomStats)): ?>
                                    <tr><td colspan="2" class="p-4 text-center text-slate-400 text-sm">ไม่มีข้อมูล</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Time Metrics -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                    <h3 class="text-base font-bold text-slate-800 mb-4">เวลาเฉลี่ย</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-orange-50 border border-orange-100">
                            <div class="flex items-center gap-3">
                                <div class="bg-orange-100 p-2 rounded-lg text-orange-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <span class="text-sm font-medium text-orange-800">รอเรียก</span>
                            </div>
                            <div class="text-right">
                                <span class="text-xl font-bold text-orange-600"><?= number_format((float)($avgs['avg_wait'] ?? 0), 0) ?></span>
                                <span class="text-xs text-orange-500">นาที</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-blue-50 border border-blue-100">
                            <div class="flex items-center gap-3">
                                <div class="bg-blue-100 p-2 rounded-lg text-blue-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                </div>
                                <span class="text-sm font-medium text-blue-800">เวลาตรวจ</span>
                            </div>
                            <div class="text-right">
                                <span class="text-xl font-bold text-blue-600"><?= number_format((float)($avgs['avg_service'] ?? 0), 0) ?></span>
                                <span class="text-xs text-blue-500">นาที</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: Recent Activity & SMS -->
        <div class="space-y-6">
            
            <!-- Recent Activity -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/50">
                    <h3 class="text-base font-bold text-slate-800">ความเคลื่อนไหวล่าสุด</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    <?php foreach($recentActivities as $act): ?>
                    <div class="p-4 hover:bg-slate-50 transition-colors">
                        <div class="flex justify-between items-start mb-1">
                            <span class="font-bold text-[#009be0] text-sm bg-blue-50 px-2 py-0.5 rounded text-center min-w-[3rem]">Q<?= h($act['queue_number']) ?></span>
                            <span class="text-[10px] text-slate-400"><?= date('H:i', strtotime($act['created_at'])) ?></span>
                        </div>
                        <p class="text-xs text-slate-600 truncate mt-1"><?= h($act['first_name'].' '.$act['last_name']) ?></p>
                        <div class="flex justify-between items-center mt-2">
                            <span class="text-[10px] text-slate-500"><?= h($act['room_name']) ?></span>
                            <?php 
                                $statusColor = match($act['status']) {
                                    'done' => 'text-emerald-600',
                                    'cancelled' => 'text-red-600',
                                    'serving' => 'text-indigo-600',
                                    'calling' => 'text-sky-600',
                                    'waiting' => 'text-amber-600',
                                    default => 'text-slate-500'
                                };
                            ?>
                            <span class="text-xs font-bold capitalize <?= $statusColor ?>"><?= h($act['status']) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if(empty($recentActivities)): ?>
                        <div class="p-6 text-center text-slate-400 text-sm">ไม่มีข้อมูลล่าสุด</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- SMS Status -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                <h3 class="text-base font-bold text-slate-800 mb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    สถานะ SMS 
                </h3>
                <?php if(!empty($smsStats)): ?>
                    <div class="space-y-2">
                        <?php foreach($smsStats as $sms): ?>
                        <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-100">
                            <span class="text-slate-600 text-xs font-medium capitalize"><?= h($sms['status']) ?></span>
                            <span class="text-slate-800 font-bold text-xs"><?= h($sms['total']) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-xs text-slate-400 border border-dashed border-slate-200 rounded-lg">
                        ไม่มีรายการส่ง
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

</div>

<?php layout_end(); ?>