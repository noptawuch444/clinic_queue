<?php
// includes/functions.php

// เริ่มต้น Session อย่างปลอดภัย ถ้ายังไม่มีการ start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function get_setting(PDO $pdo, string $k, string $default=''): string {
  $stmt=$pdo->prepare("SELECT v FROM system_settings WHERE k=?");
  $stmt->execute([$k]);
  $row=$stmt->fetch();
  return $row ? (string)$row['v'] : $default;
}

function set_setting(PDO $pdo, string $k, string $v): void {
  $stmt=$pdo->prepare("INSERT INTO system_settings(k,v) VALUES(?,?)
    ON DUPLICATE KEY UPDATE v=VALUES(v)");
  $stmt->execute([$k,$v]);
}

// ตรวจสอบก่อนว่ามีฟังก์ชัน require_login หรือยัง เพื่อป้องกัน Error Cannot redeclare
if (!function_exists('require_login')) {
    function require_login(): void {
        if (!isset($_SESSION['user'])) {
            header('Location: /clinic_queue/login/login.php'); 
            exit;
        }
    }
}

function page_header(string $title): void { ?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- เปลี่ยน Font เป็น Prompt เพื่อความทันสมัย -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { 
        font-family: 'Prompt', sans-serif; 
        -webkit-font-smoothing: antialiased;
    }
    /* Custom Scrollbar */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.05); }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.2); border-radius: 2px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.3); }
  </style>
  <title><?=h($title)?></title>
</head>
<body class="bg-gray-50 text-slate-800">
<?php }

function page_footer(): void { ?>
</body>
</html>
<?php }

function render_menu_item(string $href, string $label, string $activeKey, string $currentActive, string $iconSvg): void {
    $isActive = $currentActive === $activeKey;
    // ปรับ Padding และ Font size เล็กน้อยให้เข้ากับ Prompt
    $baseClass = "group flex items-center px-4 py-3 text-[15px] font-medium rounded-lg transition-all duration-200 mb-1.5";
    $activeClass = "bg-[#009be0] text-white shadow-lg ring-1 ring-white/10"; 
    $inactiveClass = "text-blue-100 hover:bg-[#165a80] hover:text-white"; 

    $finalClass = $isActive ? "$baseClass $activeClass" : "$baseClass $inactiveClass";
    ?>
    <a href="<?= $href ?>" class="<?= $finalClass ?>">
        <span class="<?= $isActive ? 'text-white' : 'text-blue-300 group-hover:text-white' ?> mr-3.5 flex-shrink-0 transition-colors duration-200">
            <?= $iconSvg ?>
        </span>
        <?= h($label) ?>
    </a>
    <?php
}

function sidebar(string $active=''): void {
  $roles = $_SESSION['user']['roles'] ?? [];
  $isAdmin  = in_array('admin',$roles,true);
  $isStaff  = in_array('staff',$roles,true) || $isAdmin;
  $isDoctor = in_array('doctor',$roles,true) || $isAdmin;
?>
<div class="w-72 bg-[#0e4b6c] text-white min-h-screen flex flex-col shadow-xl z-20 relative flex-shrink-0">
  
  <!-- Logo Area -->
  <div class="h-20 flex items-center px-6 bg-[#0b3c5d] border-b border-blue-800/30 shadow-sm relative z-10">
    <div class="p-2 bg-blue-500/20 rounded-lg mr-3">
        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
        </svg>
    </div>
    <div class="flex flex-col">
      <h1 class="text-xl font-bold leading-none tracking-wide text-white">Clinic Staff</h1>
      <span class="text-[11px] text-blue-300 font-medium mt-1">Management System</span>
    </div>
  </div>

  <!-- User Info -->
  <div class="px-6 py-5 border-b border-blue-800/20 bg-[#0c4261]">
      <p class="text-[11px] text-blue-300 mb-1.5 uppercase tracking-wider font-semibold">เข้าสู่ระบบโดย</p>
      <div class="flex items-center">
          <div class="w-2.5 h-2.5 rounded-full bg-green-400 mr-2.5 shadow-[0_0_8px_rgba(74,222,128,0.6)]"></div>
          <p class="text-[15px] font-semibold truncate max-w-[180px] text-white tracking-wide"><?=h($_SESSION['user']['full_name'] ?? 'Guest')?></p>
      </div>
  </div>

  <!-- Menu Items -->
  <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar">
    
    <?php if($isAdmin): ?>
      <div class="text-[11px] font-bold text-blue-400/80 uppercase tracking-widest mb-3 mt-2 px-2">ผู้ดูแลระบบ</div>
      <?php 
        render_menu_item('/clinic_queue/admin/dashboard.php', 'แผงควบคุมหลัก', 'dashboard', $active, 
          '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>');
        
        render_menu_item('/clinic_queue/admin/users.php', 'จัดการผู้ใช้งาน', 'users', $active, 
          '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>');
        
        render_menu_item('/clinic_queue/admin/settings.php', 'ตั้งค่าระบบ', 'settings', $active, 
          '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>');
      ?>
    <?php endif; ?>

    <?php if($isStaff): ?>
      <div class="text-[11px] font-bold text-blue-400/80 uppercase tracking-widest mb-3 mt-8 px-2">บริการผู้ป่วย</div>
      <?php 
        render_menu_item('/clinic_queue/staff/register_patient.php', 'จุดบริการผู้ป่วย / ออกคิว', 'register_patient', $active, 
          '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>');
        
        render_menu_item('/clinic_queue/staff/manage_patients.php', 'จัดการข้อมูลผู้ป่วย', 'manage_patients', $active, 
          '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"/></svg>');
        
        render_menu_item('/clinic_queue/staff/manage_queue.php', 'จัดการคิว', 'manage_queue', $active, 
          '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>');
      ?>
    <?php endif; ?>

    <?php if($isDoctor): ?>
      <div class="text-[11px] font-bold text-blue-400/80 uppercase tracking-widest mb-3 mt-8 px-2">แพทย์</div>
      <?php 
        render_menu_item('/clinic_queue/doctor/call_queue.php', 'เรียกคิวตรวจ', 'call_queue', $active, 
          '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>');
      ?>
    <?php endif; ?>

    <div class="text-[11px] font-bold text-blue-400/80 uppercase tracking-widest mb-3 mt-8 px-2">ระบบแสดงผล</div>
    <?php
      render_menu_item('/clinic_queue/tv/display.php', 'เปิดหน้าจอทีวี', 'tv_display', $active, 
        '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>');
    ?>

  </nav>

  <!-- Logout Button -->
  <div class="p-4 border-t border-blue-800/30 bg-[#0b3c5d] z-10">
    <a href="/clinic_queue/login/logout.php" class="flex items-center px-4 py-3 text-[14px] font-medium text-red-200 bg-red-900/20 rounded-lg hover:bg-red-600 hover:text-white transition-colors duration-200 group">
      <svg class="w-5 h-5 mr-3 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
      ออกจากระบบ
    </a>
  </div>

</div>
<?php }

function layout_start(string $title, string $active=''): void {
  page_header($title);
  require_login(); 
?>
<!-- Main Layout Container -->
<div class="flex h-screen overflow-hidden bg-gray-100 font-sans antialiased">
  
  <?php sidebar($active); ?>
  
  <!-- Content Area -->
  <div class="flex-1 flex flex-col overflow-hidden relative w-0">
    <!-- Header Navbar -->
    <header class="bg-white shadow-sm z-10 h-16 flex-shrink-0 border-b border-gray-200">
        <div class="px-6 h-full flex justify-between items-center">
            <div class="flex items-center">
              <h1 class="text-xl font-bold text-gray-800 tracking-tight"><?=h($title)?></h1>
            </div>
            <!-- ส่วนแสดงเวลาแบบ Real-time -->
            <div class="flex items-center text-sm font-medium text-gray-500 bg-gray-50 px-4 py-2 rounded-full border border-gray-200 shadow-sm">
               <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
               <span id="live-date"><?= date('d/m/Y') ?></span> 
               <span class="mx-3 text-gray-300">|</span> 
               <span id="live-time"><?= date('H:i') ?></span> น.
            </div>
        </div>
    </header>

    <!-- Script สำหรับอัปเดตเวลา -->
    <script>
    (function(){
        function updateClock() {
            const now = new Date();
            const day = String(now.getDate()).padStart(2, '0');
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const year = now.getFullYear();
            
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            // ถ้าต้องการวินาทีด้วย ให้ uncomment บรรทัดนี้และแก้ไขที่แสดงผล
            // const seconds = String(now.getSeconds()).padStart(2, '0'); 

            document.getElementById('live-date').textContent = `${day}/${month}/${year}`;
            document.getElementById('live-time').textContent = `${hours}:${minutes}`;
        }
        // เรียกฟังก์ชันทุก 1 วินาที
        setInterval(updateClock, 1000);
    })();
    </script>
    
    <!-- Main Content Scrollable Area -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 p-6">
      <div class="max-w-7xl mx-auto">
<?php }

function layout_end(): void { ?>
      </div>
    </main>
  </div>
</div>
<?php page_footer(); }