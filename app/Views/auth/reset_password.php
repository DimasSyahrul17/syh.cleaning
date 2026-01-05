<?= view('layouts/header') ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-50 to-purple-100 py-12 px-4">
    <div class="max-w-md w-full">
        <!-- Back to Login -->
        <div class="text-center mb-6">
            <a href="<?= base_url('login') ?>" class="text-purple-600 hover:text-purple-700 inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Login
            </a>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <!-- Logo & Title -->
            <div class="text-center mb-8">
                <div class="bg-purple-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lock text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-800">Reset Password</h2>
                <p class="text-gray-600 mt-2">Masukkan password baru Anda</p>
                <?php if (isset($email)): ?>
                    <p class="text-sm text-purple-600 mt-2">
                        <i class="fas fa-envelope mr-1"></i> <?= esc($email) ?>
                    </p>
                <?php endif; ?>
            </div>

            <!-- Alert Container -->
            <div id="alertContainer"></div>

            <!-- Form -->
            <form id="resetPasswordForm" action="#" method="POST" class="space-y-5">
                <input type="hidden" id="token" name="token" value="<?= esc($token ?? '') ?>">

                <!-- New Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        Password Baru <span class="text-red-500">*</span>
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
                            placeholder="Masukkan password baru (min 6 karakter)"
                        >
                        <button 
                            type="button" 
                            onclick="togglePassword('password')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center"
                        >
                            <i class="fas fa-eye text-gray-400 hover:text-gray-600" id="password-icon"></i>
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-info-circle mr-1"></i>
                        Minimal 6 karakter
                    </p>
                </div>

                <!-- Confirm Password -->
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
                            placeholder="Konfirmasi password baru"
                        >
                        <button 
                            type="button" 
                            onclick="togglePassword('password_confirm')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center"
                        >
                            <i class="fas fa-eye text-gray-400 hover:text-gray-600" id="password_confirm-icon"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button 
                        type="submit" 
                        id="submitBtn"
                        class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105"
                    >
                        <i class="fas fa-check-circle mr-2"></i>
                        Reset Password
                    </button>
                </div>

            </form>

        </div>

        <!-- Security Info -->
        <div class="mt-6 text-center text-sm text-gray-600">
            <i class="fas fa-shield-alt mr-1"></i>
            Password Anda akan dienkripsi dengan aman
        </div>
    </div>
</div>

<script>
// Toggle password visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '-icon');
    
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

document.getElementById('resetPasswordForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const originalBtnText = submitBtn.innerHTML;
    
    const token = document.getElementById('token').value;
    const password = document.getElementById('password').value;
    const passwordConfirm = document.getElementById('password_confirm').value;
    
    // Validasi password match
    if (password !== passwordConfirm) {
        showAlert('error', 'Password dan konfirmasi password tidak sama!');
        return;
    }
    
    // Validasi panjang password
    if (password.length < 6) {
        showAlert('error', 'Password minimal 6 karakter!');
        return;
    }
    
    // Disable button dan tampilkan loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
    
    try {
        const response = await fetch('<?= base_url('api/auth/reset-password') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                token: token,
                password: password,
                password_confirm: passwordConfirm
            })
        });
        
        const data = await response.json();
        
        if (response.ok && data.status === 'success') {
            showAlert('success', data.message);
            
            // Redirect ke login setelah 2 detik
            setTimeout(() => {
                window.location.href = '<?= base_url('login') ?>';
            }, 2000);
        } else {
            showAlert('error', data.message || 'Terjadi kesalahan. Silakan coba lagi.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Terjadi kesalahan koneksi. Silakan coba lagi.');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
    }
});

function showAlert(type, message) {
    const alertContainer = document.getElementById('alertContainer');
    
    let bgColor, icon, textColor;
    if (type === 'success') {
        bgColor = 'bg-green-50 border-green-200';
        icon = 'fa-check-circle';
        textColor = 'text-green-800';
    } else if (type === 'error') {
        bgColor = 'bg-red-50 border-red-200';
        icon = 'fa-exclamation-circle';
        textColor = 'text-red-800';
    } else {
        bgColor = 'bg-purple-50 border-purple-200';
        icon = 'fa-info-circle';
        textColor = 'text-purple-800';
    }
    
    alertContainer.innerHTML = `
        <div class="mb-4 p-4 rounded-lg border ${bgColor} ${textColor}">
            <div class="flex items-start">
                <i class="fas ${icon} mt-1 mr-3"></i>
                <div class="flex-1">${message}</div>
            </div>
        </div>
    `;
    
    // Auto hide after 8 seconds
    setTimeout(() => {
        alertContainer.innerHTML = '';
    }, 8000);
}
</script>

<?= view('layouts/footer') ?>
