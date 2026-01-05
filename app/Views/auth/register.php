<?= view('layouts/header') ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-50 to-purple-100 py-12 px-4">
    <div class="max-w-md w-full">
        <!-- Back to Home -->
        <div class="text-center mb-6">
            <a href="<?= base_url() ?>" class="text-purple-600 hover:text-purple-700 inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Home
            </a>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <!-- Logo & Title -->
            <div class="text-center mb-8">
                <div class="bg-purple-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shoe-prints text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-800">Daftar Akun</h2>
                <p class="text-gray-600 mt-2">Buat akun untuk mulai booking</p>
            </div>

            <!-- Form -->
            <form id="registerForm" action="#" method="POST" class="space-y-5">
                <!-- Nama Lengkap -->
                <div>
                    <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input 
                            type="text" 
                            id="nama" 
                            name="nama" 
                            required 
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                            placeholder="Masukkan nama lengkap"
                        >
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required 
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                            placeholder="email@contoh.com"
                        >
                    </div>
                </div>

                <!-- No WhatsApp -->
                <div>
                    <label for="no_hp" class="block text-sm font-semibold text-gray-700 mb-2">
                        No WhatsApp <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-phone text-gray-400"></i>
                        </div>
                        <input 
                            type="text" 
                            id="no_hp" 
                            name="no_hp" 
                            required 
                            minlength="10"
                            maxlength="15"
                            pattern="[0-9]{10,15}"
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                            placeholder="08123456789"
                        >
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-info-circle mr-1"></i>
                        Nomor WhatsApp yang aktif (minimal 10 digit, hanya angka)
                    </p>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required 
                            minlength="6"
                            class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                            placeholder="Minimal 6 karakter"
                        >
                        <button 
                            type="button" 
                            onclick="togglePassword('password')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                        >
                            <i class="fas fa-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirm" class="block text-sm font-semibold text-gray-700 mb-2">
                        Konfirmasi Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input 
                            type="password" 
                            id="password_confirm" 
                            name="password_confirm" 
                            required 
                            minlength="6"
                            class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                            placeholder="Ulangi password"
                        >
                        <button 
                            type="button" 
                            onclick="togglePassword('password_confirm')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                        >
                            <i class="fas fa-eye" id="togglePasswordConfirmIcon"></i>
                        </button>
                    </div>
                    <p id="passwordError" class="text-xs text-red-500 mt-1 hidden">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        Password tidak sama!
                    </p>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full bg-purple-600 text-white py-3 rounded-lg font-semibold hover:bg-purple-700 transition transform hover:scale-[1.02] active:scale-[0.98]"
                >
                    <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
                </button>

                <!-- Login Link -->
                <div class="text-center text-sm text-gray-600 mt-4">
                    Sudah punya akun? 
                    <a href="<?= base_url('login') ?>" class="text-purple-600 hover:text-purple-700 font-semibold">
                        Login di sini
                    </a>
                </div>
            </form>
        </div>

        <!-- Info -->
        <div class="mt-6 text-center text-sm text-gray-600">
            <i class="fas fa-shield-alt text-purple-600 mr-1"></i>
            Data Anda aman dan terlindungi
        </div>
    </div>
</div>

<script>
    // Toggle password visibility
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById('toggle' + fieldId.charAt(0).toUpperCase() + fieldId.slice(1) + 'Icon');
        
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Form validation and submission - CONNECT TO BACKEND API
    document.getElementById('registerForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const nama = document.getElementById('nama').value.trim();
        const email = document.getElementById('email').value.trim();
        const noHp = document.getElementById('no_hp').value.trim();
        const password = document.getElementById('password').value;
        const passwordConfirm = document.getElementById('password_confirm').value;
        const passwordError = document.getElementById('passwordError');
        const submitBtn = this.querySelector('button[type="submit"]');
        
        // Validate nama length
        if (nama.length < 3) {
            alert('Nama harus minimal 3 karakter!');
            document.getElementById('nama').focus();
            return false;
        }
        
        // Validate phone number
        if (!/^[0-9]{10,15}$/.test(noHp)) {
            alert('Nomor HP tidak valid! Harus 10-15 digit angka.\nContoh: 081234567890');
            document.getElementById('no_hp').focus();
            return false;
        }
        
        // Check password match
        if (password !== passwordConfirm) {
            passwordError.classList.remove('hidden');
            document.getElementById('password_confirm').classList.add('border-red-500');
            return false;
        } else {
            passwordError.classList.add('hidden');
            document.getElementById('password_confirm').classList.remove('border-red-500');
        }
        
        // Check password length
        if (password.length < 6) {
            alert('Password harus minimal 6 karakter!');
            document.getElementById('password').focus();
            return false;
        }
        
        // Disable button
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Mendaftar...';
        
        // Prepare data
        const formData = {
            nama: document.getElementById('nama').value,
            email: document.getElementById('email').value,
            no_hp: document.getElementById('no_hp').value,
            password: password,
            password_confirm: passwordConfirm
        };
        
        try {
            // Call Backend API
            const response = await fetch('<?= base_url('api/auth/register') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            });
            
            const data = await response.json();
            
            if (response.ok && data.status === 'success') {
                // Success
                alert('✅ Pendaftaran berhasil!\n\nSilakan login dengan akun Anda.');
                window.location.href = '<?= base_url('login') ?>';
            } else {
                // Error
                let errorMsg = '❌ ' + (data.message || 'Pendaftaran gagal!');
                
                // Show validation errors if any
                if (data.errors) {
                    errorMsg += '\n\n';
                    for (const [field, error] of Object.entries(data.errors)) {
                        if (field === 'email') {
                            errorMsg += '❌ Email sudah terdaftar! Gunakan email lain atau login.\n';
                        } else if (field === 'no_hp') {
                            errorMsg += '❌ Nomor HP sudah terdaftar! Gunakan nomor lain atau login.\n';
                        } else {
                            errorMsg += `❌ ${error}\n`;
                        }
                    }
                }
                
                alert(errorMsg);
                
                // Re-enable button
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-user-plus mr-2"></i> Daftar Sekarang';
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan! Pastikan server berjalan dan database sudah di-import.');
            
            // Re-enable button
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-user-plus mr-2"></i> Daftar Sekarang';
        }
    });

    // Real-time password match validation
    document.getElementById('password_confirm').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const passwordConfirm = this.value;
        const passwordError = document.getElementById('passwordError');
        
        if (password !== passwordConfirm && passwordConfirm.length > 0) {
            passwordError.classList.remove('hidden');
            this.classList.add('border-red-500');
        } else {
            passwordError.classList.add('hidden');
            this.classList.remove('border-red-500');
        }
    });
    
    // Real-time phone number validation
    document.getElementById('no_hp').addEventListener('input', function() {
        // Remove non-numeric characters
        this.value = this.value.replace(/[^0-9]/g, '');
        
        // Validate length
        const noHp = this.value;
        if (noHp.length > 0 && noHp.length < 10) {
            this.classList.add('border-yellow-500');
            this.classList.remove('border-green-500');
        } else if (noHp.length >= 10) {
            this.classList.remove('border-yellow-500');
            this.classList.add('border-green-500');
        } else {
            this.classList.remove('border-yellow-500', 'border-green-500');
        }
    });
</script>

<?= view('layouts/footer') ?>
