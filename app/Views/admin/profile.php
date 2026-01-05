<?= view('layouts/header') ?>

<div class="flex h-screen bg-gray-50">
    <!-- Sidebar -->
    <?= view('admin/partials/sidebar', ['active' => 'profile']) ?>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Header -->
        <header class="bg-white shadow-sm z-10">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Profil Admin</h2>
                        <p class="text-gray-600 text-sm">Kelola informasi akun admin</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <main class="flex-1 overflow-y-auto p-6">
            <div class="max-w-4xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Sidebar Info -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                            <div class="bg-purple-600 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-user-shield text-white text-4xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-1"><?= esc($admin['nama']) ?></h3>
                            <p class="text-gray-600 text-sm mb-4">Administrator</p>
                            <div class="border-t pt-4">
                                <p class="text-gray-600 text-sm">Akses Level</p>
                                <p class="font-semibold text-gray-800 uppercase">Admin</p>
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
                                        <input type="text" id="nama" name="nama" value="<?= esc($admin['nama']) ?>" 
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500" disabled>
                                    </div>

                                    <!-- Email -->
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                        <input type="email" id="email" name="email" value="<?= esc($admin['email']) ?>" 
                                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500" disabled>
                                    </div>

                                    <!-- WhatsApp -->
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">No. HP / WhatsApp</label>
                                        <input type="text" id="no_hp" name="no_hp" value="<?= esc($admin['no_hp']) ?>" 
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
        </main>
    </div>
</div>

<script>
    const base_url = '<?= base_url() ?>';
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
        const no_hp = document.getElementById('no_hp').value;

        if (!nama || !email || !no_hp) {
            alert('Semua field harus diisi!');
            return;
        }

        try {
            const response = await fetch(base_url + '/api/admin/profile', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ nama, email, no_hp })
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
            const response = await fetch(base_url + '/api/admin/change-password', {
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
