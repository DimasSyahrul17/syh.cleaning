<?= view('layouts/header') ?>

<div class="flex h-screen bg-gray-50">
    <!-- Sidebar -->
    <?= view('admin/partials/sidebar', ['active' => 'layanan']) ?>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Header -->
        <header class="bg-white shadow-sm z-10">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Kelola Layanan</h2>
                        <p class="text-gray-600 text-sm">Tambah, edit, dan hapus layanan</p>
                    </div>
                    <button onclick="showAddModal()" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition">
                        <i class="fas fa-plus mr-2"></i>Tambah Layanan
                    </button>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <main class="flex-1 overflow-y-auto p-6">
            <!-- Services Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach($services as $service): ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-bold text-gray-800"><?= esc($service['nama_layanan']) ?></h3>
                            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">
                                <?= $service['estimasi_hari'] ?> Hari
                            </span>
                        </div>
                        
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                            <?= esc($service['deskripsi']) ?>
                        </p>
                        
                        <div class="border-t pt-4 mt-4">
                            <div class="flex justify-between items-center mb-4">
                                <span class="text-gray-600">Harga per pasang:</span>
                                <span class="text-2xl font-bold text-purple-600">Rp <?= number_format($service['harga'], 0, ',', '.') ?></span>
                            </div>
                            
                            <div class="flex space-x-2">
                                <button onclick="editService(<?= $service['id'] ?>)" class="flex-1 bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition">
                                    <i class="fas fa-edit mr-2"></i>Edit
                                </button>
                                <button onclick="deleteService(<?= $service['id'] ?>, '<?= esc($service['nama_layanan']) ?>')" class="flex-1 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                                    <i class="fas fa-trash mr-2"></i>Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</div>

<!-- Modal Add/Edit Service -->
<div id="serviceModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6 border-b">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-800">Tambah Layanan Baru</h3>
        </div>
        <div class="p-6">
            <form id="serviceForm">
                <input type="hidden" id="serviceId" value="">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Nama Layanan</label>
                    <input type="text" id="namaLayanan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                    <textarea id="deskripsi" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Harga (Rp)</label>
                    <input type="number" id="harga" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Estimasi Hari</label>
                    <input type="number" id="estimasiHari" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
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
const services = <?= json_encode($services) ?>;

function showAddModal() {
    document.getElementById('modalTitle').textContent = 'Tambah Layanan Baru';
    document.getElementById('serviceId').value = '';
    document.getElementById('serviceForm').reset();
    document.getElementById('serviceModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('serviceModal').classList.add('hidden');
}

function editService(id) {
    const service = services.find(s => s.id == id);
    if (!service) return;
    
    document.getElementById('modalTitle').textContent = 'Edit Layanan';
    document.getElementById('serviceId').value = service.id;
    document.getElementById('namaLayanan').value = service.nama_layanan;
    document.getElementById('deskripsi').value = service.deskripsi;
    document.getElementById('harga').value = service.harga;
    document.getElementById('estimasiHari').value = service.estimasi_hari;
    document.getElementById('serviceModal').classList.remove('hidden');
}

function deleteService(id, nama) {
    if (!confirm(`Hapus layanan "${nama}"?\n\nData booking yang menggunakan layanan ini tidak akan terhapus.`)) {
        return;
    }
    
    fetch(base_url + '/api/admin/services/' + id, {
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
        alert('✗ Terjadi kesalahan saat menghapus layanan');
    });
}

document.getElementById('serviceForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const serviceId = document.getElementById('serviceId').value;
    const isEdit = serviceId !== '';
    
    const data = {
        nama_layanan: document.getElementById('namaLayanan').value,
        deskripsi: document.getElementById('deskripsi').value,
        harga: document.getElementById('harga').value,
        estimasi_hari: document.getElementById('estimasiHari').value
    };
    
    const url = isEdit 
        ? base_url + '/api/admin/services/' + serviceId
        : base_url + '/api/admin/services';
    
    const method = isEdit ? 'PUT' : 'POST';
    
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
            alert('✗ ' + (data.message || 'Gagal menyimpan layanan'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('✗ Terjadi kesalahan');
    });
});

// Close modal when clicking outside
document.getElementById('serviceModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>

<?= view('layouts/footer') ?>
