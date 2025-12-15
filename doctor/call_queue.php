<?php
// doctor/call_queue.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php'; // เรียกใช้ functions เพื่อใช้ layout

allow(['doctor','admin']);

/* ======================
   เลือกห้องตรวจ
====================== */
$room_id = (int)($_GET['room_id'] ?? 1);

/* ======================
   helper ดึงข้อมูล 1 แถว
====================== */
function one(PDO $pdo, string $sql, array $params = []) {
    $st = $pdo->prepare($sql);
    $st->execute($params);
    return $st->fetch(PDO::FETCH_ASSOC);
}

/* ======================
   คิวที่กำลังเรียก
====================== */
$calling = one($pdo, "
    SELECT id, queue_number
    FROM queues
    WHERE queue_date = CURDATE()
      AND status = 'calling'
      AND room_id = ?
    ORDER BY called_at DESC
    LIMIT 1
", [$room_id]);

/* ======================
   คิวที่กำลังตรวจ
====================== */
$serving = one($pdo, "
    SELECT id, queue_number
    FROM queues
    WHERE queue_date = CURDATE()
      AND status = 'serving'
      AND room_id = ?
    ORDER BY served_at DESC
    LIMIT 1
", [$room_id]);

/* ======================
   คิวถัดไป (รอเรียก)
   ✅ แก้ไข: เรียงตาม created_at เพื่อให้คิวที่ถูกข้าม (ซึ่งอัปเดตเวลาใหม่) ไปอยู่ท้ายแถว
====================== */
$next = one($pdo, "
    SELECT id, queue_number
    FROM queues
    WHERE queue_date = CURDATE()
      AND status = 'waiting'
      AND room_id = ?
    ORDER BY created_at ASC
    LIMIT 1
", [$room_id]);

// เริ่ม Layout (UI ใหม่ Theme: Clean Blue + Font Prompt)
layout_start("เรียกคิวตรวจ (Doctor)", "call_queue");
?>

<div class="max-w-6xl mx-auto space-y-6 font-prompt">

    <!-- 1. Header & Room Selector -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="bg-[#0e4b6c]/10 p-3 rounded-xl text-[#0e4b6c]">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-slate-800">แผงควบคุมแพทย์</h1>
                <p class="text-sm text-slate-500">จัดการเรียกคิวและสถานะการตรวจ</p>
            </div>
        </div>

        <form method="get" class="w-full md:w-auto">
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400 group-hover:text-[#009be0] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <select name="room_id" onchange="this.form.submit()" 
                        class="appearance-none w-full md:w-64 bg-slate-50 border border-slate-300 text-slate-700 py-3 pl-10 pr-10 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-[#009be0] focus:ring-1 focus:ring-[#009be0] transition-all cursor-pointer font-medium text-base">
                    <option value="1" <?= $room_id==1?'selected':'' ?>>ห้องตรวจ 1 (General)</option>
                    <option value="2" <?= $room_id==2?'selected':'' ?>>ห้องตรวจ 2 (Specialist)</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                </div>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- CARD 1: Calling (กำลังเรียก) -->
        <div class="bg-white rounded-2xl shadow-sm border border-sky-100 overflow-hidden flex flex-col relative transition-all hover:shadow-md h-full">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-sky-500"></div>
            
            <div class="p-6 flex-1 flex flex-col items-center justify-center text-center bg-sky-50/20">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-700 uppercase tracking-wide mb-4">
                    <span class="w-2 h-2 bg-sky-500 rounded-full mr-2 animate-pulse"></span>
                    กำลังเรียก (Calling)
                </span>
                <div class="text-7xl font-bold text-slate-800 tracking-tighter mb-2 scale-110 transform transition-transform">
                    <?= $calling ? '<span class="text-sky-600 drop-shadow-sm">Q'.$calling['queue_number'].'</span>' : '<span class="text-slate-300">--</span>' ?>
                </div>
                <p class="text-slate-500 text-sm">ผู้ป่วยกำลังเดินเข้าห้องตรวจ</p>
            </div>

            <!-- Actions -->
            <div class="bg-slate-50 p-5 border-t border-slate-100 flex flex-col gap-3">
                <!-- ปุ่มเรียกซ้ำ -->
                <button onclick="recallQueue(<?= $calling['id'] ?? 'null' ?>)" <?= !$calling ? 'disabled' : '' ?>
                        class="w-full flex items-center justify-center px-4 py-3 bg-white border-2 border-sky-100 text-sky-600 font-bold rounded-xl hover:bg-sky-50 hover:border-sky-200 hover:text-sky-700 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    เรียกซ้ำ (Recall)
                </button>

                <div class="grid grid-cols-2 gap-3">
                    <button onclick="skipQueue(<?= $calling['id'] ?? 'null' ?>)" <?= !$calling ? 'disabled' : '' ?>
                            class="flex items-center justify-center px-4 py-3 bg-white border border-slate-300 text-slate-600 font-semibold rounded-xl hover:bg-amber-50 hover:text-amber-700 hover:border-amber-300 transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                        ข้ามคิว
                    </button>
                    <button onclick="startServe(<?= $calling['id'] ?? 'null' ?>)" <?= !$calling ? 'disabled' : '' ?>
                            class="flex items-center justify-center px-4 py-3 bg-sky-600 text-white font-bold rounded-xl shadow-lg shadow-sky-200 hover:bg-sky-700 hover:shadow-sky-300 transition-all transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:shadow-none disabled:transform-none">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        เริ่มตรวจ
                    </button>
                </div>
            </div>
        </div>

        <!-- CARD 2: Serving (กำลังตรวจ) -->
        <div class="bg-white rounded-2xl shadow-sm border border-indigo-100 overflow-hidden flex flex-col relative transition-all hover:shadow-md h-full">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-indigo-500"></div>
            
            <div class="p-6 flex-1 flex flex-col items-center justify-center text-center bg-indigo-50/20">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-700 uppercase tracking-wide mb-4">
                    <span class="w-2 h-2 bg-indigo-500 rounded-full mr-2"></span>
                    กำลังตรวจ (Serving)
                </span>
                <div class="text-7xl font-bold text-slate-800 tracking-tighter mb-2">
                    <?= $serving ? '<span class="text-indigo-600 drop-shadow-sm">Q'.$serving['queue_number'].'</span>' : '<span class="text-slate-300">--</span>' ?>
                </div>
                <p class="text-slate-500 text-sm">กำลังทำการรักษา</p>
            </div>

            <!-- Actions -->
            <div class="bg-slate-50 p-5 border-t border-slate-100">
                <button onclick="doneServe(<?= $serving['id'] ?? 'null' ?>)" <?= !$serving ? 'disabled' : '' ?>
                        class="w-full flex items-center justify-center px-4 py-3 bg-slate-800 text-white font-bold rounded-xl shadow-lg shadow-slate-300 hover:bg-slate-900 transition-all transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:shadow-none disabled:transform-none">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    ตรวจเสร็จสิ้น (Done)
                </button>
            </div>
        </div>

    </div>

    <!-- 3. Next Queue Bar -->
    <div class="bg-white rounded-2xl shadow-lg border border-emerald-100 p-6 flex flex-col sm:flex-row items-center justify-between gap-6 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute right-0 top-0 opacity-10 pointer-events-none transform translate-x-1/4 -translate-y-1/4">
            <svg class="w-64 h-64 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
        </div>

        <div class="relative z-10 text-center sm:text-left">
            <h3 class="text-lg font-bold text-emerald-800 flex items-center gap-2 justify-center sm:justify-start">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                คิวถัดไป (Waiting)
            </h3>
            <?php if($next): ?>
                <div class="mt-1 flex items-baseline gap-2 justify-center sm:justify-start">
                    <span class="text-4xl font-extrabold text-emerald-600">Q<?= $next['queue_number'] ?></span>
                    <span class="text-emerald-600/70 text-sm">รอเรียก</span>
                </div>
            <?php else: ?>
                <div class="mt-1 text-2xl font-bold text-slate-300">ไม่มีคิวรอ</div>
            <?php endif; ?>
        </div>

        <button onclick="callNext(<?= $next['id'] ?? 'null' ?>)" <?= !$next ? 'disabled' : '' ?>
                class="relative z-10 w-full sm:w-auto px-8 py-4 bg-emerald-600 text-white font-bold text-lg rounded-2xl shadow-lg shadow-emerald-200 hover:bg-emerald-700 hover:shadow-emerald-300 transition-all transform hover:scale-105 active:scale-95 flex items-center justify-center gap-3 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none disabled:shadow-none">
            <span class="bg-white/20 p-1.5 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
            </span>
            เรียกคิวถัดไป
        </button>
    </div>

</div>

<?php layout_end(); ?>

<script>
async function action(act, id){
  if(!id){
    alert('ไม่มีคิวในสถานะนี้');
    return false;
  }

  // Loading indicator cursor
  document.body.style.cursor = 'wait';

  const fd = new FormData();
  fd.append('action', act);
  fd.append('queue_id', id);

  try {
      const res = await fetch('/clinic_queue/api/queue_action.php', {
        method: 'POST',
        body: fd
      });

      const data = await res.json();
      document.body.style.cursor = 'default';

      if(!data.ok){
        alert(data.error || 'เกิดข้อผิดพลาด');
        return false;
      }
      return true;
  } catch (error) {
      document.body.style.cursor = 'default';
      alert('การเชื่อมต่อขัดข้อง');
      return false;
  }
}

async function callNext(id){
  if(await action('call', id)) location.reload();
}

async function recallQueue(id){
  if(!id) return;
  // เรียก action 'call' ซ้ำ (หรือ 'recall' ก็ได้ แต่ call จะ set status calling)
  if(await action('call', id)) {
      alert('เรียกคิวซ้ำเรียบร้อยแล้ว');
  }
}

async function startServe(id){
  if(await action('start', id)) location.reload();
}

async function doneServe(id){
  if(confirm('ยืนยันการตรวจเสร็จสิ้น?')) {
      if(await action('done', id)) location.reload();
  }
}

/* ข้าม → ไปท้าย (ใช้ recall) */
async function skipQueue(id){
  if(!id){
    alert('ไม่มีคิวที่กำลังเรียก');
    return;
  }
  if(confirm('ต้องการข้ามคิวนี้ และส่งไปต่อท้ายแถว?')) {
      await action('skip', id); 
      await action('recall', id);
      location.reload();
  }
}
</script>

adada