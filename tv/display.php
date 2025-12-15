<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Prompt -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { 
        font-family: 'Prompt', sans-serif; 
    }
    /* Smooth fade in */
    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
  </style>
  <title>TV Display - Clinic Queue</title>
</head>
<body class="bg-slate-50 h-screen flex flex-col overflow-hidden">

  <!-- Header -->
  <header class="bg-[#0e4b6c] text-white shadow-lg z-10 shrink-0">
    <div class="px-8 py-5 flex items-center justify-between">
      <div class="flex items-center gap-4">
        <div class="bg-white/10 p-3 rounded-xl backdrop-blur-sm">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <h1 class="text-3xl font-bold tracking-tight">ลำดับคิวผู้รับบริการ</h1>
            <p class="text-blue-200 text-sm font-medium">Clinic Queue Display System</p>
        </div>
      </div>
      <div class="text-right">
        <div id="clock" class="text-4xl font-bold font-mono tracking-widest">00:00</div>
        <div id="date" class="text-blue-200 text-lg">Loading date...</div>
      </div>
    </div>
  </header>

  <!-- Main Content Grid -->
  <div class="flex-1 p-6 grid grid-cols-12 gap-6 h-full min-h-0">
    
    <!-- COLUMN 1: กำลังเรียก (Calling) - ใหญ่ที่สุด -->
    <div class="col-span-5 flex flex-col bg-white rounded-3xl shadow-md border border-slate-200 overflow-hidden">
        <div class="bg-amber-500 text-white px-6 py-4 flex items-center justify-center gap-3 shadow-sm">
            <svg class="w-8 h-8 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
            <h2 class="text-3xl font-bold">กำลังเรียก (Calling)</h2>
        </div>
        <div class="flex-1 p-4 overflow-y-auto bg-amber-50/30">
            <div id="calling" class="space-y-4"></div>
        </div>
    </div>

    <!-- COLUMN 2: กำลังตรวจ (Serving) -->
    <div class="col-span-4 flex flex-col bg-white rounded-3xl shadow-md border border-slate-200 overflow-hidden">
        <div class="bg-[#009be0] text-white px-6 py-4 flex items-center justify-center gap-3 shadow-sm">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
            <h2 class="text-2xl font-bold">กำลังตรวจ (Serving)</h2>
        </div>
        <div class="flex-1 p-4 overflow-y-auto bg-sky-50/30">
            <div id="serving" class="space-y-3"></div>
        </div>
    </div>

    <!-- COLUMN 3: เสร็จสิ้น (Done/History) -->
    <div class="col-span-3 flex flex-col bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden opacity-90">
        <div class="bg-slate-500 text-white px-6 py-4 flex items-center justify-center gap-3 shadow-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h2 class="text-xl font-bold">เสร็จสิ้น (Done)</h2>
        </div>
        <div class="flex-1 p-4 overflow-y-auto bg-slate-50/50">
            <div id="done" class="space-y-3"></div>
        </div>
    </div>

  </div>

<script>
let lastCallingTop = null;

// Function to generate Queue Card HTML
function row(item, type) {
  let cardClass = "";
  let textClass = "";
  let badgeClass = "";
  
  if (type === 'calling') {
      cardClass = "bg-white border-l-8 border-amber-500 shadow-lg scale-100 transform transition-all duration-300";
      textClass = "text-slate-800";
      badgeClass = "bg-amber-100 text-amber-700";
  } else if (type === 'serving') {
      cardClass = "bg-white border-l-8 border-[#009be0] shadow";
      textClass = "text-slate-700";
      badgeClass = "bg-sky-100 text-sky-700";
  } else {
      cardClass = "bg-slate-50 border-l-4 border-slate-400";
      textClass = "text-slate-500";
      badgeClass = "bg-slate-200 text-slate-600";
  }

  return `
    <div class="${cardClass} rounded-r-xl p-5 mb-3 flex items-center justify-between fade-in relative overflow-hidden group">
      <div class="flex flex-col">
        <span class="text-5xl font-extrabold ${type === 'calling' ? 'text-amber-600' : (type === 'serving' ? 'text-[#009be0]' : 'text-slate-600')}">
            Q${item.queue_number}
        </span>
        <span class="text-sm text-slate-400 mt-1 font-medium">หมายเลขคิว</span>
      </div>
      <div class="text-right">
        <div class="text-xl font-bold text-slate-700 mb-1">${item.room_name}</div>
        <span class="px-3 py-1 rounded-full text-xs font-bold ${badgeClass}">
            ${type.toUpperCase()}
        </span>
      </div>
    </div>
  `;
}

function speak(text){
  if(!('speechSynthesis' in window)) return;
  const u = new SpeechSynthesisUtterance(text);
  u.lang = 'th-TH';
  u.rate = 0.9; // พูดช้าลงนิดนึงเพื่อให้ฟังชัด
  speechSynthesis.cancel();
  speechSynthesis.speak(u);
}

function updateClock() {
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    document.getElementById('clock').textContent = `${hours}:${minutes}`;
}

async function tick(){
  try {
      const res = await fetch('/clinic_queue/api/tv_status.php', {cache:'no-store'});
      const data = await res.json();

      // Update Date Header
      if(data.date) {
          // Format date if needed, currently using API string
          document.getElementById('date').textContent = data.date;
      }

      // Render Columns
      document.getElementById('calling').innerHTML = data.calling.length ? data.calling.map(i => row(i, 'calling')).join('') : 
        '<div class="text-center text-slate-400 py-10 text-xl">ไม่มีคิวที่กำลังเรียก</div>';
      
      document.getElementById('serving').innerHTML = data.serving.length ? data.serving.map(i => row(i, 'serving')).join('') : 
        '<div class="text-center text-slate-400 py-10 text-lg">ไม่มีคิวที่กำลังตรวจ</div>';
      
      document.getElementById('done').innerHTML = data.done.length ? data.done.map(i => row(i, 'done')).join('') : 
        '<div class="text-center text-slate-400 py-10">ว่าง</div>';

      // Check for new call to speak
      const top = data.calling?.[0];
      if(top && top.id !== lastCallingTop){
        lastCallingTop = top.id;
        // Play notification sound (Optional)
        // const audio = new Audio('/path/to/ding.mp3'); audio.play();
        
        speak(`ขอเชิญคิว ${top.queue_number} ที่ ${top.room_name} ครับ`);
      }
  } catch(e) {
      console.error("Connection error", e);
  }
}

// Init
setInterval(updateClock, 1000);
updateClock();
tick();
setInterval(tick, 2000);
</script>
</body>
</html>