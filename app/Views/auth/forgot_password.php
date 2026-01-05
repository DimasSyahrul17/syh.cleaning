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
                    <i class="fas fa-key text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-800">Lupa Password?</h2>
                <p class="text-gray-600 mt-2">Masukkan email Anda untuk reset password</p>
            </div>

            <!-- Alert Container -->
            <div id="alertContainer"></div>

            <!-- Form -->
            <form id="forgotPasswordForm" action="#" method="POST" class="space-y-5">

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
                            placeholder="Masukkan email Anda"
                        >
                    </div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button 
                        type="submit" 
                        id="submitBtn"
                        class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105"
                    >
                        <i class="fas fa-paper-plane mr-2"></i>
                        Kirim Link Reset Password
                    </button>
                </div>

            </form>

            <!-- Additional Links -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    Sudah ingat password? 
                    <a href="<?= base_url('login') ?>" class="text-purple-600 hover:text-purple-700 font-semibold">
                        Login di sini
                    </a>
                </p>
            </div>

        </div>

        <!-- Info -->
        <div class="mt-6 text-center text-sm text-gray-600">
            <i class="fas fa-info-circle mr-1"></i>
            Link reset password akan dikirim ke email Anda dan berlaku selama 1 jam
        </div>
    </div>
</div>

<script>
document.getElementById('forgotPasswordForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const originalBtnText = submitBtn.innerHTML;
    const email = document.getElementById('email').value;
    
    // Disable button dan tampilkan loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Mengirim...';
    
    try {
        const response = await fetch('<?= base_url('api/auth/forgot-password') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                email: email
            })
        });
        
        const data = await response.json();
        
        if (response.ok && data.status === 'success') {
            showAlert('success', data.message);
            
            // Jika ada reset_link (untuk development), tampilkan
            if (data.reset_link) {
                setTimeout(() => {
                    showAlert('info', '<strong>Development Mode:</strong><br><a href="' + data.reset_link + '" class="underline text-purple-600">Klik di sini untuk reset password</a>');
                }, 1000);
            }
            
            // Clear form
            document.getElementById('forgotPasswordForm').reset();
        } else {
            showAlert('error', data.message || 'Terjadi kesalahan. Silakan coba lagi.');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Terjadi kesalahan koneksi. Silakan coba lagi.');
    } finally {
        // Enable button kembali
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
    
    // Auto hide after 10 seconds (kecuali ada reset_link)
    if (!message.includes('reset_link')) {
        setTimeout(() => {
            alertContainer.innerHTML = '';
        }, 10000);
    }
}
</script>

<?= view('layouts/footer') ?>
