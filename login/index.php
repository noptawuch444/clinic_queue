<?php
require_once __DIR__ . '/../includes/functions.php';
page_header("Login - Clinic Portal");
?>

<div class="min-h-screen flex items-center justify-center bg-slate-50 py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-teal-50 blur-3xl opacity-50"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-blue-50 blur-3xl opacity-50"></div>
    </div>

    <div class="max-w-md w-full space-y-8 relative z-10">
        <!-- Card Container -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-100">
            
            <!-- Header Section -->
            <div class="px-8 pt-8 pb-4 text-center">
                <div class="mx-auto h-16 w-16 bg-teal-100 rounded-full flex items-center justify-center mb-4 text-teal-600">
                    <!-- Medical Icon (SVG) -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Clinic Portal</h2>
                <p class="mt-2 text-sm text-slate-500">ลงชื่อเข้าใช้เพื่อจัดการระบบคลินิก</p>
            </div>

            <!-- Form Section -->
            <form class="px-8 pb-8 pt-2" method="post" action="login_check.php">
                
                <!-- Error Alert -->
                <?php if(!empty($_GET['err'])): ?>
                <div class="mb-5 bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-lg text-sm flex items-center gap-2 animate-pulse" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    <span>ชื่อผู้ใช้งานหรือรหัสผ่านไม่ถูกต้อง</span>
                </div>
                <?php endif; ?>

                <!-- Success Alert (New) -->
                <?php if(!empty($_GET['success'])): ?>
                <div class="mb-5 bg-teal-50 border border-teal-100 text-teal-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM13.707 9.293a1 1 0 00-1.414-1.414L9 11.172 7.707 9.879a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>เข้าสู่ระบบสำเร็จ กำลังพาคุณไป...</span>
                </div>
                <?php endif; ?>

                <div class="space-y-5">
                    <!-- Username Field -->
                    <div>
                        <label for="username" class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input id="username" name="username" type="text" required 
                                class="appearance-none block w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-all duration-200" 
                                placeholder="กรอกชื่อผู้ใช้งาน">
                        </div>
                    </div>

                    <!-- Password Field (Updated) -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                        <div class="relative">
                            <!-- Left Icon (Lock) -->
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            
                            <!-- Input Field -->
                            <input id="password" name="password" type="password" required 
                                class="appearance-none block w-full pl-10 pr-10 py-2.5 border border-slate-300 rounded-lg placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-all duration-200" 
                                placeholder="กรอกรหัสผ่าน">

                            <!-- Right Icon (Toggle Button) -->
                            <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-teal-600 focus:outline-none cursor-pointer transition-colors">
                                <!-- Eye Open (Default hidden) -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" id="eyeOpen" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                </svg>
                                <!-- Eye Slash (Default shown) -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" id="eyeSlash" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 10 3a9.958 9.958 0 00-4.512 1.074l-1.78-1.781zm4.261 4.26l1.514 1.515a2.003 2.003 0 012.45 2.45l1.514 1.514a4 4 0 00-5.478-5.478z" clip-rule="evenodd" />
                                    <path d="M12.454 16.697L9.75 13.992a4 4 0 01-3.742-3.742L2.335 6.578A9.98 9.98 0 00.458 10c1.274 4.057 5.064 7 9.542 7 .847 0 1.669-.105 2.454-.303z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <button type="submit" 
                        class="group relative w-full flex justify-center py-2.5 px-4 border border-transparent text-sm font-semibold rounded-lg text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors duration-200 shadow-sm">
                        เข้าสู่ระบบ
                    </button>
                </div>
                
            </form>
        </div>
        
        <p class="text-center text-xs text-slate-400">
            &copy; <?php echo date("Y"); ?> Clinic Management System
        </p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeSlash = document.getElementById('eyeSlash');

    togglePassword.addEventListener('click', function() {
        // Toggle the type attribute
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        // Toggle the eye icon
        if (type === 'text') {
            eyeOpen.classList.remove('hidden');
            eyeSlash.classList.add('hidden');
        } else {
            eyeOpen.classList.add('hidden');
            eyeSlash.classList.remove('hidden');
        }
    });
});
</script>

<?php page_footer(); ?>

กกก