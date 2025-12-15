<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

allow(['admin','staff']);

layout_start("จัดการคิว (แยกห้องตรวจ)", "manage_queue");
?>

<div class="max-w-7xl mx-auto">
  
  <!-- Grid Layout -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- ===== ห้องตรวจ 1 (ซ้าย) ===== -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-full transition-shadow hover:shadow-md duration-300">
      <!-- Card Header -->
      <div class="px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-blue-50 to-white flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="bg-blue-100 p-2 rounded-lg text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-800">ห้องตรวจ 1</h2>
                <p class="text-xs text-slate-500">General Practice</p>
            </div>
        </div>
        <span id="count-room1" class="bg-slate-100 text-slate-600 text-xs font-bold px-2.5 py-1 rounded-full border border-slate-200">0 คิว</span>
      </div>

      <!-- Table Container -->
      <div class="flex-1 overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="text-slate-500 bg-slate-50/50 uppercase text-xs font-semibold">
            <tr>
              <th class="px-6 py-3 w-20">คิว</th>
              <th class="px-6 py-3">ผู้ป่วย</th>
              <th class="px-6 py-3">สถานะ</th>
              <th class="px-6 py-3 text-right">จัดการ</th>
            </tr>
          </thead>
          <tbody id="room1" class="divide-y divide-slate-100">
            <tr><td colspan="4" class="p-8 text-center text-slate-400 flex flex-col items-center justify-center gap-2"><svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>กำลังโหลด...</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ===== ห้องตรวจ 2 (ขวา) ===== -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-full transition-shadow hover:shadow-md duration-300">
      <!-- Card Header -->
      <div class="px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-teal-50 to-white flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div class="bg-teal-100 p-2 rounded-lg text-teal-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-800">ห้องตรวจ 2</h2>
                <p class="text-xs text-slate-500">Specialist</p>
            </div>
        </div>
        <span id="count-room2" class="bg-slate-100 text-slate-600 text-xs font-bold px-2.5 py-1 rounded-full border border-slate-200">0 คิว</span>
      </div>

      <!-- Table Container -->
      <div class="flex-1 overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="text-slate-500 bg-slate-50/50 uppercase text-xs font-semibold">
            <tr>
              <th class="px-6 py-3 w-20">คิว</th>
              <th class="px-6 py-3">ผู้ป่วย</th>
              <th class="px-6 py-3">สถานะ</th>
              <th class="px-6 py-3 text-right">จัดการ</th>
            </tr>
          </thead>
          <tbody id="room2" class="divide-y divide-slate-100">
            <tr><td colspan="4" class="p-8 text-center text-slate-400 flex flex-col items-center justify-center gap-2"><svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>กำลังโหลด...</td></tr>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</div>

<script>
// Escape HTML Function
function h(str) {
    if (typeof str !== 'string') return str;
    return str.replace(/&/g, '&amp;')
              .replace(/</g, '&lt;')
              .replace(/>/g, '&gt;')
              .replace(/"/g, '&quot;')
              .replace(/'/g, '&#039;');
}

/* ===== status badge ===== */
function badge(status){
  const map={
    waiting:   'bg-amber-50 text-amber-600 border border-amber-200',
    calling:   'bg-sky-50 text-sky-600 border border-sky-200 animate-pulse',
    serving:   'bg-indigo-50 text-indigo-600 border border-indigo-200',
    skipped:   'bg-slate-100 text-slate-500 border border-slate-200',
    cancelled: 'bg-red-50 text-red-600 border border-red-200',
    done:      'bg-emerald-50 text-emerald-600 border border-emerald-200'
  };
  
  const labelMap = {
    waiting: 'รอเรียก',
    calling: 'กำลังเรียก',
    serving: 'กำลังตรวจ',
    skipped: 'ข้าม',
    cancelled: 'ยกเลิก',
    done: 'เสร็จสิ้น'
  };

  const label = labelMap[status] || status;
  const classes = map[status] || 'bg-slate-50 text-slate-600 border border-slate-200';
  
  return `<span class="px-2.5 py-1 rounded-full text-xs font-medium ${classes}">${label}</span>`;
}

/* ===== row ===== */
function row(q){
  const canCancel = !['cancelled','done'].includes(q.status);
  
  return `
    <tr class="hover:bg-slate-50 transition-colors duration-150 group">
      <td class="px-6 py-4">
        <span class="font-bold text-[#009be0] text-base bg-blue-50 px-2 py-1 rounded-md border border-blue-100">
            ${h(q.queue_number)}
        </span>
      </td>
      <td class="px-6 py-4">
        <div class="font-medium text-slate-800">${h(q.fullname)}</div>
      </td>
      <td class="px-6 py-4">
        ${badge(q.status)}
      </td>
      <td class="px-6 py-4 text-right">
        ${canCancel
          ? `<button onclick="cancelQueue(${q.id})" 
                     class="text-slate-400 hover:text-red-600 hover:bg-red-50 p-1.5 rounded-lg transition-colors" 
                     title="ยกเลิกคิว">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
             </button>`
          : '<span class="text-slate-300">-</span>'}
      </td>
    </tr>
  `;
}

/* ===== load queues ===== */
async function loadQueues(){
  try {
      const res = await fetch('/clinic_queue/api/queue_list.php',{cache:'no-store'});
      const data = await res.json();

      // รวมทุกสถานะ
      const all = []
        .concat(data.waiting||[])
        .concat(data.current||[])
        .concat(data.skipped||[])
        .concat(data.cancelled||[])
        .concat(data.history||[]);

      // กันซ้ำ (Dedup)
      const seen=new Set(), unique=[];
      for(const q of all){
        if(!seen.has(q.id)){
          seen.add(q.id);
          unique.push(q);
        }
      }

      // แยกตามห้อง (Filter logic based on room name)
      const room1 = unique.filter(q => q.room_name === 'ห้องตรวจ 1');
      const room2 = unique.filter(q => q.room_name === 'ห้องตรวจ 2');

      // Update Counts
      document.getElementById('count-room1').textContent = `${room1.length} คิว`;
      document.getElementById('count-room2').textContent = `${room2.length} คิว`;

      // Render Tables
      renderTable('room1', room1);
      renderTable('room2', room2);
      
  } catch(e) {
      console.error("Failed to load queues:", e);
  }
}

function renderTable(elementId, data) {
    const el = document.getElementById(elementId);
    if(data.length === 0) {
        el.innerHTML = `<tr><td colspan="4" class="p-8 text-center text-slate-400">
            <div class="flex flex-col items-center">
                <svg class="w-10 h-10 mb-2 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span class="text-sm">ไม่มีรายการคิว</span>
            </div>
        </td></tr>`;
    } else {
        el.innerHTML = data.map(row).join('');
    }
}

/* ===== cancel ===== */
async function cancelQueue(id){
  if(!confirm('⚠️ ยืนยันการยกเลิกคิวนี้?')) return;

  const fd=new FormData();
  fd.append('action','cancel');
  fd.append('queue_id',id);

  try {
      const res=await fetch('/clinic_queue/api/queue_action.php',{
        method:'POST',body:fd
      });
      const data=await res.json();

      if(!data.ok){
        alert(data.error||'ยกเลิกไม่สำเร็จ');
        return;
      }
      loadQueues(); // Reload immediately
  } catch(e) {
      alert('เกิดข้อผิดพลาดในการเชื่อมต่อ');
  }
}

/* init */
loadQueues();
setInterval(loadQueues, 3000); // Auto refresh every 3s
</script>

<?php layout_end(); ?>