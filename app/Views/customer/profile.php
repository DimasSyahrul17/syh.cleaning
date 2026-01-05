<?= view('layouts/header') ?>

<!-- Navbar Customer -->
<nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <div class="flex items-center">
                <a href="<?= base_url('customer/dashboard') ?>" class="text-2xl font-bold text-purple-600">
                    <i class="fas fa-shoe-prints mr-2"></i>SYH Cleaning
                </a>
            </div>

            <div class="flex items-center space-x-6">
                <a href="<?= base_url('customer/dashboard') ?>" class="text-gray-700 hover:text-purple-600 transition">
                    <i class="fas fa-home mr-1"></i> Dashboard
                </a>
                <a href="<?= base_url('customer/booking') ?>" class="text-gray-700 hover:text-purple-600 transition">
                    <i class="fas fa-plus-circle mr-1"></i> Booking Baru
                </a>
                <div class="relative">
                    <button onclick="toggleDropdown()" class="flex items-center space-x-2 text-purple-600 font-semibold focus:outline-none">
                        <i class="fas fa-user-circle text-2xl"></i>
                        <span><?= esc($customer['nama']) ?></span>
                        <i class="fas fa-chevron-down text-sm"></i>
                    </button>
                    <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-50">
                        <a href="<?= base_url('customer/profile') ?>" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-user mr-2"></i> Profil
                        </a>
                        <a href="<?= base_url('logout') ?>" class="block px-4 py-3 text-red-600 hover:bg-red-50 rounded-b-lg">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <a href="<?= base_url('customer/dashboard') ?>" class="text-purple-600 hover:text-purple-700 inline-flex items-center mb-4">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
                </a>
                <h1 class="text-3xl font-bold text-gray-800">Profil Saya</h1>
                <p class="text-gray-600 mt-2">Kelola informasi akun Anda</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Sidebar Info -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                        <div class="bg-purple-600 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-user text-white text-4xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-1"><?= esc($customer['nama']) ?></h3>
                        <p class="text-gray-600 text-sm mb-4">Customer</p>
                        <div class="border-t pt-4">
                            <p class="text-gray-600 text-sm">Member sejak</p>
                            <p class="font-semibold text-gray-800"><?= $customer['member_since'] ?></p>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Info Akun -->
                    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-xl font-bold text-gray-800">Informasi Akun</h2>
                            <button onclick="toggleEditMode()" id="btnEdit" class="text-purple-600 hover:text-purple-700 font-semibold">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </button>
                        </div>

                        <form id="profileForm">
                            <div class="space-y-4">
                                <!-- Nama -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                                    <input type="text" id="nama" name="nama" value="<?= esc($customer['nama']) ?>" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500" disabled>
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                    <input type="email" id="email" name="email" value="<?= esc($customer['email']) ?>" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500" disabled>
                                </div>

                                <!-- WhatsApp -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">WhatsApp</label>
                                    <input type="text" id="whatsapp" name="whatsapp" value="<?= esc($customer['whatsapp']) ?>" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500" disabled>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div id="actionButtons" class="hidden mt-6 flex space-x-3">
                                <button type="button" onclick="saveProfile()" class="flex-1 bg-purple-600 text-white py-3 rounded-lg font-semibold hover:bg-purple-700 transition">
                                    <i class="fas fa-save mr-2"></i> Simpan
                                </button>
                                <button type="button" onclick="cancelEdit()" class="flex-1 bg-gray-300 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-400 transition">
                                    <i class="fas fa-times mr-2"></i> Batal
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Ganti Password -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Ganti Password</h2>
                        <form id="passwordForm">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password Lama</label>
                                    <input type="password" id="old_password" name="old_password" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                                           placeholder="Masukkan password lama">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password Baru</label>
                                    <input type="password" id="new_password" name="new_password" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                                           placeholder="Masukkan password baru">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                                    <input type="password" id="confirm_password" name="confirm_password" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                                           placeholder="Konfirmasi password baru">
                                </div>
                            </div>
                            <button type="button" onclick="changePassword()" class="mt-6 w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                                <i class="fas fa-key mr-2"></i> Ubah Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleDropdown() {
        document.getElementById('userDropdown').classList.toggle('hidden');
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('userDropdown');
        const button = event.target.closest('button');
        if (!button && !dropdown.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });

    let isEditMode = false;

    function toggleEditMode() {
        isEditMode = !isEditMode;
        const inputs = document.querySelectorAll('#profileForm input');
        const actionButtons = document.getElementById('actionButtons');
        const btnEdit = document.getElementById('btnEdit');

        inputs.forEach(input => {
            input.disabled = !isEditMode;
        });

        if (isEditMode) {
            actionButtons.classList.remove('hidden');
            btnEdit.classList.add('hidden');
        } else {
            actionButtons.classList.add('hidden');
            btnEdit.classList.remove('hidden');
        }
    }

    function cancelEdit() {
        location.reload();
    }

    async function saveProfile() {
        const nama = document.getElementById('nama').value;
        const email = document.getElementById('email').value;
        const whatsapp = document.getElementById('whatsapp').value;

        if (!nama || !email || !whatsapp) {
            alert('Semua field harus diisi!');
            return;
        }

        try {
            const response = await fetch('<?= base_url('api/customer/profile') ?>', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ nama, email, no_hp: whatsapp })
            });

            const data = await response.json();

            if (response.ok && data.status === 'success') {
                alert('✓ Profil berhasil diupdate!');
                location.reload();
            } else {
                alert('✗ ' + (data.message || 'Gagal update profil'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('✗ Terjadi kesalahan');
        }
    }

    async function changePassword() {
        const oldPassword = document.getElementById('old_password').value;
        const newPassword = document.getElementById('new_password').value;
        const confirmPassword = document.getElementById('confirm_password').value;

        if (!oldPassword || !newPassword || !confirmPassword) {
            alert('Semua field password harus diisi!');
            return;
        }

        if (newPassword !== confirmPassword) {
            alert('Password baru dan konfirmasi tidak cocok!');
            return;
        }

        if (newPassword.length < 6) {
            alert('Password minimal 6 karakter!');
            return;
        }

        try {
            const response = await fetch('<?= base_url('api/customer/change-password') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    old_password: oldPassword,
                    new_password: newPassword,
                    confirm_password: confirmPassword
                })
            });

            const data = await response.json();

            if (response.ok && data.status === 'success') {
                alert('✓ Password berhasil diubah!');
                document.getElementById('passwordForm').reset();
            } else {
                alert('✗ ' + (data.message || 'Gagal ubah password'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('✗ Terjadi kesalahan');
        }
    }
</script>

<?= view('layouts/footer') ?>
