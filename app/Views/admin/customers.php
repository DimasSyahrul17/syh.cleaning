<?= view('layouts/header') ?>

<div class="flex h-screen bg-gray-50">
    <!-- Sidebar -->
    <?= view('admin/partials/sidebar', ['active' => 'customers']) ?>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Header -->
        <header class="bg-white shadow-sm z-10">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Kelola Customers</h2>
                        <p class="text-gray-600 text-sm">Lihat dan kelola data pelanggan</p>
                    </div>
                    <button onclick="openAddCustomerModal()" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-semibold transition shadow-md">
                        <i class="fas fa-user-plus mr-2"></i>Tambah Customer
                    </button>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <main class="flex-1 overflow-y-auto p-6">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No HP</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total Booking</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total Belanja</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Bergabung</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php $no = 1; foreach($customers as $customer): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-semibold text-gray-800"><?= $no++ ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="bg-purple-100 w-10 h-10 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-user text-purple-600"></i>
                                        </div>
                                        <span class="font-semibold text-gray-800"><?= esc($customer['nama']) ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-700">
                                    <?= esc($customer['email']) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="https://wa.me/<?= $customer['no_hp'] ?>" target="_blank" class="text-green-600 hover:text-green-700">
                                        <i class="fab fa-whatsapp mr-1"></i><?= $customer['no_hp'] ?>
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">
                                        <?= $customer['total_bookings'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-800">
                                    Rp <?= number_format($customer['total_spent'], 0, ',', '.') ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    <?= date('d M Y', strtotime($customer['created_at'])) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <button onclick="editCustomer(<?= $customer['id'] ?>)" class="text-yellow-600 hover:text-yellow-700 mr-3" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="deleteCustomer(<?= $customer['id'] ?>, '<?= esc($customer['nama']) ?>', <?= $customer['total_bookings'] ?>)" class="text-red-600 hover:text-red-700" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="px-6 py-4 border-t">
                    <p class="text-sm text-gray-600">Total: <?= count($customers) ?> customers</p>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Modal Add/Edit Customer -->
<div id="customerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6 border-b">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-800">Edit Customer</h3>
        </div>
        <div class="p-6">
            <form id="customerForm">
                <input type="hidden" id="customerId" value="">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                    <input type="text" id="nama" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" id="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">No HP</label>
                    <input type="text" id="noHp" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <span id="passwordLabel">Password Baru (Kosongkan jika tidak ingin ubah)</span>
                    </label>
                    <input type="password" id="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" placeholder="Minimal 6 karakter">
                </div>
                
                <div class="flex space-x-3">
                    <button type="button" onclick="closeModal()" class="flex-1 bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const base_url = '<?= base_url() ?>';
const customers = <?= json_encode($customers) ?>;

function closeModal() {
    document.getElementById('customerModal').classList.add('hidden');
    document.getElementById('customerForm').reset();
}

function openAddCustomerModal() {
    document.getElementById('modalTitle').textContent = 'Tambah Customer Baru';
    document.getElementById('passwordLabel').textContent = 'Password';
    document.getElementById('password').required = true;
    document.getElementById('customerId').value = '';
    document.getElementById('customerForm').reset();
    document.getElementById('customerModal').classList.remove('hidden');
}

function editCustomer(id) {
    const customer = customers.find(c => c.id == id);
    if (!customer) return;
    
    document.getElementById('modalTitle').textContent = 'Edit Customer';
    document.getElementById('passwordLabel').textContent = 'Password Baru (Kosongkan jika tidak ingin ubah)';
    document.getElementById('password').required = false;
    document.getElementById('customerId').value = customer.id;
    document.getElementById('nama').value = customer.nama;
    document.getElementById('email').value = customer.email;
    document.getElementById('noHp').value = customer.no_hp;
    document.getElementById('password').value = '';
    document.getElementById('customerModal').classList.remove('hidden');
}

function deleteCustomer(id, nama, totalBookings) {
    if (totalBookings > 0) {
        alert(`⚠ Tidak dapat menghapus customer "${nama}".\n\nCustomer ini memiliki ${totalBookings} riwayat booking.`);
        return;
    }
    
    if (!confirm(`Hapus customer "${nama}"?`)) {
        return;
    }
    
    fetch(base_url + '/api/admin/customers/' + id, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('✓ ' + data.message);
            location.reload();
        } else {
            alert('✗ ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('✗ Terjadi kesalahan');
    });
}

document.getElementById('customerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const customerId = document.getElementById('customerId').value;
    const password = document.getElementById('password').value;
    
    const data = {
        nama: document.getElementById('nama').value,
        email: document.getElementById('email').value,
        no_hp: document.getElementById('noHp').value
    };
    
    // Validasi password untuk tambah customer baru
    if (!customerId) {
        if (!password || password.length < 6) {
            alert('❌ Password harus diisi minimal 6 karakter');
            return;
        }
        data.password = password;
    } else {
        // Edit customer - password optional
        if (password && password.length >= 6) {
            data.password = password;
        }
    }
    
    // Tentukan URL dan method
    const url = customerId 
        ? base_url + '/api/admin/customers/' + customerId 
        : base_url + '/api/admin/customers';
    const method = customerId ? 'PUT' : 'POST';
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('✓ ' + data.message);
            location.reload();
        } else {
            alert('✗ ' + (data.message || 'Gagal menyimpan customer'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('✗ Terjadi kesalahan');
    });
});

document.getElementById('customerModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>

<?= view('layouts/footer') ?>
