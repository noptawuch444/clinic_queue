<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/logger.php';

// อนุญาตให้เฉพาะผู้ดูแลระบบและเจ้าหน้าที่เข้าถึง
allow(['admin','staff']);

$success = '';
$error = '';

// การจัดการการส่งฟอร์มลงทะเบียนผู้ป่วยใหม่
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $first = trim($_POST['first_name'] ?? '');
  $last  = trim($_POST['last_name'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $cid   = trim($_POST['citizen_id'] ?? '');

  if ($first==='' || $last==='' || $phone==='' || $cid==='') {
    $error = "กรุณากรอกข้อมูลให้ครบถ้วนก่อนบันทึก";
  } else {
    try {
      // บันทึกข้อมูลผู้ป่วยลงฐานข้อมูล
      $stmt=$pdo->prepare("INSERT INTO patients(first_name,last_name,phone,citizen_id) VALUES(?,?,?,?)");
      $stmt->execute([$first,$last,$phone,$cid]);
      
      // บันทึก ID ของผู้ป่วยที่เพิ่งสร้าง
      $pid = (int)$pdo->lastInsertId();
      
      // บันทึก Audit Log
      write_audit($pdo, $_SESSION['user']['id'], 'patient_create', 'patients', $pid);
      
      $success = "บันทึกข้อมูลเรียบร้อยแล้ว (รหัส: {$pid})";
    } catch(Exception $e) {
      // หากเกิดข้อผิดพลาด เช่น citizen_id ซ้ำ
      $error = "บันทึกไม่สำเร็จ ข้อมูลเลขบัตรประชาชนอาจซ้ำในระบบ";
    }
  }
}

// ดึงข้อมูลห้องตรวจที่เปิดใช้งานอยู่
$rooms = $pdo->query("SELECT id, room_name FROM rooms WHERE is_active=1 ORDER BY id")->fetchAll();

// เริ่มต้น Layout
layout_start("จุดลงทะเบียน / ออกบัตรคิว", "register_patient");
?>

<div class="max-w-5xl mx-auto">
    
    <!-- Header Message (Success/Error) -->
    <?php if($success): ?>
        <div class="mb-6 rounded-lg bg-green-50 px-6 py-4 text-sm text-green-700 border border-green-200 shadow-sm flex items-center animate-fade-in-down" role="alert">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="font-medium"><?=h($success)?></span>
        </div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="mb-6 rounded-lg bg-red-50 px-6 py-4 text-sm text-red-700 border border-red-200 shadow-sm flex items-center animate-fade-in-down" role="alert">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="font-medium"><?=h($error)?></span>
        </div>
    <?php endif; ?>

    <!-- Tabs Navigation -->
    <div class="mb-6 border-b border-gray-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button id="tab-register" data-target="register-content" 
                    class="tab-btn group inline-flex items-center py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200 border-[#009be0] text-[#009be0]">
                <svg class="text-[#009be0] -ml-0.5 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <span>ลงทะเบียนผู้ป่วยใหม่</span>
            </button>

            <button id="tab-search" data-target="search-content" 
                    class="tab-btn group inline-flex items-center py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 transition-colors duration-200">
                <svg class="text-gray-400 group-hover:text-gray-500 -ml-0.5 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span>ค้นหาและออกบัตรคิว</span>
            </button>
        </nav>
    </div>

    <!-- TAB 1: Register Content -->
    <div id="register-content" class="tab-content">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold text-slate-800">ข้อมูลผู้ป่วย</h3>
                    <p class="text-sm text-slate-500 mt-0.5">กรอกข้อมูลให้ครบถ้วนเพื่อสร้างเวชระเบียนใหม่</p>
                </div>
            </div>
            
            <div class="p-6 md:p-8">
                <form method="post" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- ชื่อ -->
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-slate-700 mb-1">ชื่อจริง <span class="text-red-500">*</span></label>
                            <input type="text" id="first_name" name="first_name" required
                                   class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#009be0] focus:ring-[#009be0] sm:text-sm px-4 py-2.5 border transition-colors">
                        </div>
                        
                        <!-- นามสกุล -->
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-slate-700 mb-1">นามสกุล <span class="text-red-500">*</span></label>
                            <input type="text" id="last_name" name="last_name" required
                                   class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#009be0] focus:ring-[#009be0] sm:text-sm px-4 py-2.5 border transition-colors">
                        </div>

                        <!-- เลขบัตรประชาชน -->
                        <div>
                            <label for="citizen_id" class="block text-sm font-medium text-slate-700 mb-1">เลขบัตรประชาชน (13 หลัก) <span class="text-red-500">*</span></label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0c0 .884-.5 2-2 2h4c-1.5 0-2-1.116-2-2z" />
                                    </svg>
                                </div>
                                <input type="text" id="citizen_id" name="citizen_id" maxlength="13" required
                                       class="block w-full rounded-lg border-gray-300 pl-10 focus:border-[#009be0] focus:ring-[#009be0] sm:text-sm px-4 py-2.5 border transition-colors font-mono placeholder-gray-300" 
                                       placeholder="xxxxxxxxxxxxx">
                            </div>
                        </div>

                        <!-- เบอร์โทร -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">เบอร์โทรศัพท์ <span class="text-red-500">*</span></label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <input type="tel" id="phone" name="phone" required
                                       class="block w-full rounded-lg border-gray-300 pl-10 focus:border-[#009be0] focus:ring-[#009be0] sm:text-sm px-4 py-2.5 border transition-colors font-mono placeholder-gray-300"
                                       placeholder="0xx-xxx-xxxx">
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 flex items-center justify-end border-t border-slate-100 mt-6">
                        <button type="reset" class="mr-3 px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#009be0] transition-colors">
                            ล้างข้อมูล
                        </button>
                        <button type="submit" class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-[#0e4b6c] hover:bg-[#0b3c5d] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#009be0] transition-colors">
                            <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            บันทึกข้อมูล
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- TAB 2: Search & Queue Content -->
    <div id="search-content" class="tab-content hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Search Panel -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                        <h3 class="text-lg font-semibold text-slate-800">ค้นหาผู้ป่วยเก่า</h3>
                        <p class="text-sm text-slate-500 mt-0.5">ระบุคำค้นหาเพื่อออกบัตรคิว</p>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <!-- Keyword Input -->
                            <div>
                                <label for="q" class="block text-sm font-medium text-slate-700 mb-1">คำค้นหา</label>
                                <div class="relative">
                                    <input type="text" id="q" 
                                           class="block w-full rounded-lg border-gray-300 pl-4 pr-10 py-2.5 focus:border-[#009be0] focus:ring-[#009be0] sm:text-sm border transition-colors" 
                                           placeholder="ชื่อ, นามสกุล, เบอร์ หรือเลขบัตร...">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Room Select -->
                            <div>
                                <label for="room_id" class="block text-sm font-medium text-slate-700 mb-1">เลือกห้องตรวจ / บริการ</label>
                                <select id="room_id" class="block w-full rounded-lg border-gray-300 py-2.5 pl-3 pr-10 text-base focus:border-[#009be0] focus:outline-none focus:ring-[#009be0] sm:text-sm border">
                                    <?php foreach($rooms as $r): ?>
                                        <option value="<?=h($r['id'])?>"><?=h($r['room_name'])?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <button id="btnSearch" class="w-full mt-2 inline-flex justify-center py-2.5 px-4 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-[#009be0] hover:bg-[#008ac7] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#009be0] transition-colors">
                                ค้นหาผู้ป่วย
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Helper Text -->
                <div class="bg-blue-50 rounded-xl p-4 border border-blue-100 flex items-start">
                    <svg class="w-5 h-5 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="text-sm text-blue-700">
                        <p class="font-semibold mb-1">คำแนะนำ</p>
                        <p class="opacity-90">พิมพ์คำค้นหาอย่างน้อย 1 ตัวอักษร แล้วกดปุ่มค้นหา ระบบจะแสดงรายชื่อผู้ป่วยที่ตรงกันทางด้านขวา</p>
                    </div>
                </div>
            </div>

            <!-- Results Panel -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 h-full min-h-[400px] flex flex-col">
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-slate-800">ผลการค้นหา</h3>
                        <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-slate-200 text-slate-600 hidden" id="result-count">0 รายการ</span>
                    </div>
                    
                    <div id="result" class="p-4 flex-1 overflow-y-auto max-h-[600px] custom-scrollbar">
                        <!-- Empty State (Default) -->
                        <div class="h-full flex flex-col items-center justify-center text-center py-12 text-slate-400">
                            <svg class="w-16 h-16 mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <p class="text-base font-medium text-slate-500">ยังไม่มีข้อมูล</p>
                            <p class="text-sm">กรุณาค้นหาผู้ป่วยเพื่อดำเนินการต่อ</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
// Utility: Escape HTML
function h(str) {
    if (typeof str !== 'string') return str;
    return str.replace(/&/g, '&amp;')
              .replace(/</g, '&lt;')
              .replace(/>/g, '&gt;')
              .replace(/"/g, '&quot;')
              .replace(/'/g, '&#039;');
}

async function search(){
  const q = document.getElementById('q').value.trim();
  const box = document.getElementById('result');
  const countBadge = document.getElementById('result-count');
  
  if (q === '') {
      // Show Empty State
      box.innerHTML = `
        <div class="h-full flex flex-col items-center justify-center text-center py-12 text-slate-400">
            <svg class="w-12 h-12 mb-3 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <p class="text-sm font-medium text-slate-600">กรุณากรอกคำค้นหา</p>
        </div>`;
      countBadge.classList.add('hidden');
      return;
  }
  
  // Loading State
  box.innerHTML = `
    <div class="flex flex-col items-center justify-center py-12">
      <svg class="animate-spin h-8 w-8 text-[#009be0] mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
      </svg>
      <span class="text-sm text-slate-500 font-medium">กำลังค้นหา...</span>
    </div>
  `;

  try {
      const res = await fetch('/clinic_queue/api/patient_search.php?q='+encodeURIComponent(q), {cache:'no-store'});
      const data = await res.json();
      const roomId = document.getElementById('room_id').value;

      if(!data.length){ 
        box.innerHTML = `
          <div class="h-full flex flex-col items-center justify-center text-center py-12 text-slate-400">
             <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
             <p class="text-sm font-medium text-slate-600">ไม่พบข้อมูลที่ตรงกับ "${h(q)}"</p>
          </div>`; 
        countBadge.classList.add('hidden');
        return; 
      }

      // Update Count
      countBadge.textContent = `${data.length} รายการ`;
      countBadge.classList.remove('hidden');

      // Render Results
      box.innerHTML = `
        <div class="space-y-3">
            ${data.map(p => `
                <div class="bg-white border border-slate-200 rounded-xl p-4 hover:border-blue-300 hover:shadow-md transition-all duration-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4 group">
                  <div class="flex items-start gap-3">
                    <div class="h-10 w-10 rounded-full bg-blue-50 text-[#009be0] flex items-center justify-center font-bold text-sm shrink-0 mt-1">
                        ${p.first_name.charAt(0)}
                    </div>
                    <div>
                        <div class="text-base font-bold text-slate-800 group-hover:text-blue-700 transition-colors">${h(p.first_name)} ${h(p.last_name)}</div>
                        <div class="text-sm text-slate-500 mt-1 space-y-0.5">
                           <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span class="font-mono">${h(p.phone)}</span>
                           </div>
                           <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0c0 .884-.5 2-2 2h4c-1.5 0-2-1.116-2-2z"/></svg>
                                <span class="font-mono">${h(p.citizen_id)}</span>
                           </div>
                        </div>
                    </div>
                  </div>
                  
                  <form method="post" action="/clinic_queue/staff/create_queue.php" class="shrink-0">
                    <input type="hidden" name="patient_id" value="${h(p.id)}">
                    <input type="hidden" name="room_id" value="${roomId}">
                    <button class="w-full sm:w-auto bg-[#e0f2fe] text-[#0c4a6e] hover:bg-[#009be0] hover:text-white font-medium px-4 py-2.5 rounded-lg transition-all duration-200 text-sm flex items-center justify-center gap-2">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                      ออกบัตรคิว
                    </button>
                  </form>
                </div>
            `).join('')}
        </div>
      `;
  } catch(e) {
      console.error("Search failed:", e);
      box.innerHTML = `
        <div class="rounded-lg bg-red-50 p-4 text-center text-sm text-red-600">
           เกิดข้อผิดพลาดในการเชื่อมต่อ: ${e.message}
        </div>`;
      countBadge.classList.add('hidden');
  }
}

function setupTabs() {
    const tabs = document.querySelectorAll('.tab-btn');
    const registerContent = document.getElementById('register-content');
    const searchContent = document.getElementById('search-content');
    const searchInput = document.getElementById('q');
    
    // Classes for Active State
    const ACTIVE_CLASSES = ['border-[#009be0]', 'text-[#009be0]'];
    const ACTIVE_ICON_CLASS = 'text-[#009be0]';
    
    // Classes for Inactive State
    const INACTIVE_CLASSES = ['border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300'];
    const INACTIVE_ICON_CLASS = 'text-gray-400';

    function switchTab(e) {
        // Reset all tabs
        tabs.forEach(tab => {
            // Text & Border
            tab.classList.remove(...ACTIVE_CLASSES);
            tab.classList.add(...INACTIVE_CLASSES);
            
            // Icon
            const icon = tab.querySelector('svg');
            if(icon) {
                icon.classList.remove(ACTIVE_ICON_CLASS);
                icon.classList.add('text-gray-400', 'group-hover:text-gray-500');
            }
        });

        // Set Active Tab
        const clickedTab = e.currentTarget;
        clickedTab.classList.remove(...INACTIVE_CLASSES);
        clickedTab.classList.add(...ACTIVE_CLASSES);
        
        const activeIcon = clickedTab.querySelector('svg');
        if(activeIcon) {
             activeIcon.classList.remove('text-gray-400', 'group-hover:text-gray-500');
             activeIcon.classList.add(ACTIVE_ICON_CLASS);
        }

        // Toggle Content
        const targetId = clickedTab.getAttribute('data-target');
        registerContent.classList.toggle('hidden', targetId !== 'register-content');
        searchContent.classList.toggle('hidden', targetId !== 'search-content');

        if (targetId === 'search-content' && searchInput) {
            setTimeout(() => searchInput.focus(), 50); // Small delay for rendering
        }
    }

    tabs.forEach(tab => tab.addEventListener('click', switchTab));

    document.getElementById('btnSearch').addEventListener('click', search);
    document.getElementById('q').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault(); 
            search();
        }
    });

    const tabRegister = document.getElementById('tab-register');
    const tabSearch = document.getElementById('tab-search');
    
    // Default logic based on PHP state
    <?php if($success || $error): ?>
        switchTab({ currentTarget: tabRegister });
    <?php else: ?>
        switchTab({ currentTarget: tabRegister }); 
    <?php endif; ?>
}

setupTabs();
</script>

<?php layout_end(); ?>