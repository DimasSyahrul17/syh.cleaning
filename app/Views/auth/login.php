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
                <h2 class="text-3xl font-bold text-gray-800">Login</h2>
                <p class="text-gray-600 mt-2">Masuk untuk melanjutkan</p>
            </div>

            <!-- Form -->
            <form id="loginForm" action="#" method="POST" class="space-y-5">

                <!-- Email -->
                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            required 
                            class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                            placeholder="Masukkan email"
                        >
                    </div>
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
                            class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                            placeholder="Masukkan password"
                        >
                        <button 
                            type="button" 
                            onclick="togglePassword()"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600"
                        >
                            <i class="fas fa-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember & Forgot -->
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center">
                        <input type="checkbox" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                        <span class="ml-2 text-gray-700">Ingat saya</span>
                    </label>
                    <a href="<?= base_url('forgot-password') ?>" class="text-purple-600 hover:text-purple-700 font-semibold">
                        Lupa password?
                    </a>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full bg-purple-600 text-white py-3 rounded-lg font-semibold hover:bg-purple-700 transition transform hover:scale-[1.02] active:scale-[0.98]"
                >
                    <i class="fas fa-sign-in-alt mr-2"></i> Login
                </button>

                <!-- Register Link -->
                <div class="text-center text-sm text-gray-600 mt-4">
                    Belum punya akun? 
                    <a href="<?= base_url('register') ?>" class="text-purple-600 hover:text-purple-700 font-semibold">
                        Daftar di sini
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Toggle password visibility
    function togglePassword() {
        const field = document.getElementById('password');
        const icon = document.getElementById('togglePasswordIcon');
        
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

    // Form submission - CONNECT TO BACKEND API
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;
        const submitBtn = this.querySelector('button[type="submit"]');
        
        // Disable button
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Loading...';
        
        try {
            // Call Backend API
            const response = await fetch('<?= base_url('api/auth/login') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    identifier: username,
                    password: password
                })
            });
            
            const data = await response.json();
            
            if (response.ok && data.status === 'success') {
                // Success - Redirect based on role
                const userRole = data.data.role;
                
                alert(`Login berhasil sebagai ${userRole}!`);
                
                if (userRole === 'admin') {
                    window.location.href = '<?= base_url('admin/dashboard') ?>';
                } else {
                    window.location.href = '<?= base_url('customer/dashboard') ?>';
                }
            } else {
                // Error
                alert(data.message || 'Login gagal! Periksa email/no HP dan password Anda.');
                
                // Re-enable button
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-sign-in-alt mr-2"></i> Login';
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan! Pastikan server berjalan dan database sudah di-import.');
            
            // Re-enable button
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-sign-in-alt mr-2"></i> Login';
        }
    });
</script>

<?= view('layouts/footer') ?>
