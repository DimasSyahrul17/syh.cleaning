<?= view('layouts/header') ?>

<div class="flex h-screen bg-gray-50">
    <!-- Sidebar -->
    <?= view('admin/partials/sidebar', ['active' => 'booking']) ?>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Header -->
        <header class="bg-white shadow-sm z-10">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Kelola Booking</h2>
                        <p class="text-gray-600 text-sm">Lihat dan kelola semua pesanan</p>
                    </div>
                    <div class="flex space-x-3">
                        <select id="filterStatus" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                            <option value="">Semua Status</option>
                            <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                            <option value="Proses">Proses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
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
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kontak</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Layanan</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Foto</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jumlah</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200" id="bookingTable">
                            <?php foreach($bookings as $booking): ?>
                            <tr class="hover:bg-gray-50 transition booking-row" data-status="<?= $booking['status'] ?>">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-semibold text-gray-800"><?= $booking['id'] ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-semibold text-gray-800"><?= esc($booking['customer']) ?></p>
                                        <p class="text-xs text-gray-500"><?= esc($booking['email']) ?></p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="https://wa.me/<?= $booking['whatsapp'] ?>" target="_blank" class="text-green-600 hover:text-green-700">
                                        <i class="fab fa-whatsapp mr-1"></i><?= $booking['whatsapp'] ?>
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="text-gray-800"><?= esc($booking['layanan']) ?></p>
                                        <?php if($booking['catatan']): ?>
                                        <p class="text-xs text-gray-500">
                                            <i class="fas fa-sticky-note mr-1"></i><?= esc($booking['catatan']) ?>
                                        </p>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if(!empty($booking['foto_sepatu'])): ?>
                                    <img src="<?= base_url('uploads/sepatu/' . $booking['foto_sepatu']) ?>" 
                                         alt="Foto Sepatu" 
                                         class="w-16 h-16 object-cover rounded-lg cursor-pointer hover:scale-110 transition"
                                         onclick="viewImage('<?= base_url('uploads/sepatu/' . $booking['foto_sepatu']) ?>')">
                                    <?php else: ?>
                                    <span class="text-gray-400 text-sm">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    <?= $booking['tanggal_masuk'] ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                    <?= $booking['jumlah'] ?> Pasang
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-800">
                                    Rp <?= number_format($booking['total'], 0, ',', '.') ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <select 
                                        class="status-select px-3 py-1 rounded-lg text-sm font-semibold border-2 cursor-pointer transition
                                            <?php if($booking['status'] == 'Selesai'): ?>
                                                bg-green-100 text-green-800 border-green-300
                                            <?php elseif($booking['status'] == 'Proses'): ?>
                                                bg-purple-100 text-purple-800 border-purple-300
                                            <?php else: ?>
                                                bg-yellow-100 text-yellow-800 border-yellow-300
                                            <?php endif; ?>"
                                        onchange="updateStatus(this, <?= $booking['booking_id'] ?>)"
                                        <?= $booking['status'] == 'Selesai' ? 'disabled' : '' ?>
                                    >
                                        <?php if($booking['status'] == 'Menunggu Konfirmasi'): ?>
                                            <option value="Menunggu Konfirmasi" selected>Menunggu</option>
                                            <option value="Proses">Proses</option>
                                        <?php elseif($booking['status'] == 'Proses'): ?>
                                            <option value="Proses" selected>Proses</option>
                                            <option value="Selesai">Selesai</option>
                                        <?php else: ?>
                                            <option value="Selesai" selected>Selesai</option>
                                        <?php endif; ?>
                                    </select>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex space-x-2">
                                        <?php if($booking['status'] == 'Menunggu Konfirmasi'): ?>
                                        <button onclick="approveBooking(<?= $booking['booking_id'] ?>, '<?= esc($booking['customer']) ?>')" 
                                                class="text-green-600 hover:text-green-700" title="Approve & Proses">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                        <?php endif; ?>
                                        <button onclick="openBiayaTambahanModal(<?= $booking['booking_id'] ?>, '<?= esc($booking['customer']) ?>', '<?= $booking['whatsapp'] ?>', <?= $booking['total'] ?>)" 
                                                class="text-orange-600 hover:text-orange-700" title="Biaya Tambahan">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </button>
                                        <button onclick="deleteBooking(<?= $booking['booking_id'] ?>, '<?= esc($booking['customer']) ?>')" 
                                                class="text-red-600 hover:text-red-700" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="px-6 py-4 border-t flex items-center justify-between">
                    <p class="text-sm text-gray-600">Total: <span id="totalBookings"><?= count($bookings) ?></span> booking</p>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
const base_url = '<?= base_url() ?>';

// Filter by status
document.getElementById('filterStatus').addEventListener('change', function() {
    const selectedStatus = this.value;
    const rows = document.querySelectorAll('.booking-row');
    let visibleCount = 0;
    
    console.log('=== FILTER STATUS ===');
    console.log('Selected Status:', selectedStatus);
    
    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        console.log('Row Status:', rowStatus, '| Match:', rowStatus === selectedStatus);
        
        if (selectedStatus === '' || rowStatus === selectedStatus) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    console.log('Visible Count:', visibleCount);
    document.getElementById('totalBookings').textContent = visibleCount;
});

function updateStatus(selectElement, bookingId) {
    const newStatus = selectElement.value;
    const oldStatus = selectElement.dataset.oldStatus || selectElement.value;
    
    if (!confirm(`Ubah status booking menjadi "${newStatus}"?`)) {
        selectElement.value = oldStatus;
        return;
    }
    
    selectElement.disabled = true;
    
    fetch(base_url + '/api/admin/bookings/' + bookingId + '/status', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            status: newStatus
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            selectElement.className = 'status-select px-3 py-1 rounded-lg text-sm font-semibold border-2 cursor-pointer transition';
            
            if (newStatus === 'Selesai') {
                selectElement.classList.add('bg-green-100', 'text-green-800', 'border-green-300');
            } else if (newStatus === 'Proses') {
                selectElement.classList.add('bg-purple-100', 'text-purple-800', 'border-purple-300');
            } else {
                selectElement.classList.add('bg-yellow-100', 'text-yellow-800', 'border-yellow-300');
            }
            
            selectElement.dataset.oldStatus = newStatus;
            selectElement.closest('tr').setAttribute('data-status', newStatus);
            
            alert('✓ ' + data.message);
        } else {
            alert('✗ ' + data.message);
            selectElement.value = oldStatus;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('✗ Terjadi kesalahan');
        selectElement.value = oldStatus;
    })
    .finally(() => {
        selectElement.disabled = false;
    });
}

function deleteBooking(id, customer) {
    if (!confirm(`Hapus booking dari ${customer}?`)) {
        return;
    }
    
    fetch(base_url + '/api/admin/bookings/' + id, {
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

function approveBooking(id, customer) {
    if (!confirm(`Approve booking dari ${customer}?\n\nStatus akan diubah menjadi "Proses"`)) {
        return;
    }
    
    fetch(base_url + '/api/admin/bookings/' + id + '/status', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            status: 'Proses'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('✓ Booking berhasil diapprove!');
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
</script>

<!-- Modal untuk View Image -->
<div id="imageModal" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4">
    <div class="relative max-w-4xl max-h-screen">
        <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white bg-red-600 hover:bg-red-700 rounded-full w-10 h-10 flex items-center justify-center">
            <i class="fas fa-times"></i>
        </button>
        <img id="modalImage" src="" alt="Full Image" class="max-w-full max-h-screen rounded-lg">
    </div>
</div>

<!-- Modal untuk Biaya Tambahan -->
<div id="biayaTambahanModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-800">
                <i class="fas fa-money-bill-wave text-orange-600 mr-2"></i>
                Biaya Tambahan
            </h3>
            <button onclick="closeBiayaTambahanModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="biayaTambahanForm">
            <input type="hidden" id="booking_id" name="booking_id">
            <input type="hidden" id="customer_whatsapp" name="customer_whatsapp">
            
            <div class="mb-4">
                <p class="text-sm text-gray-600 mb-2">Customer: <strong id="modal_customer"></strong></p>
                <p class="text-sm text-gray-600">Total Awal: <strong id="modal_total_awal" class="text-purple-600"></strong></p>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Jumlah Biaya Tambahan <span class="text-red-500">*</span>
                </label>
                <select id="biaya_tambahan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                    <option value="0">Tidak ada tambahan</option>
                    <option value="5000">Rp 5.000 (Kotor)</option>
                    <option value="10000">Rp 10.000 (Sangat Kotor)</option>
                    <option value="15000">Rp 15.000 (Ekstrim)</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Keterangan <span class="text-red-500">*</span>
                </label>
                <textarea id="keterangan_biaya" rows="3" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 resize-none"
                    placeholder="Alasan biaya tambahan, contoh: Sepatu sangat kotor, perlu pembersihan ekstra"></textarea>
            </div>
            
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-3 mb-4">
                <p class="text-sm text-orange-800">
                    <i class="fas fa-info-circle mr-1"></i>
                    Notifikasi WhatsApp akan dikirim otomatis ke customer
                </p>
            </div>
            
            <div class="flex space-x-3">
                <button type="button" onclick="closeBiayaTambahanModal()" 
                        class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                    Batal
                </button>
                <button type="submit" 
                        class="flex-1 px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition">
                    <i class="fab fa-whatsapp mr-2"></i>Kirim Notifikasi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// View Image Modal
function viewImage(imageUrl) {
    document.getElementById('modalImage').src = imageUrl;
    document.getElementById('imageModal').classList.remove('hidden');
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
}

// Biaya Tambahan Modal
function openBiayaTambahanModal(bookingId, customerName, whatsapp, totalAwal) {
    document.getElementById('booking_id').value = bookingId;
    document.getElementById('customer_whatsapp').value = whatsapp;
    document.getElementById('modal_customer').textContent = customerName;
    document.getElementById('modal_total_awal').textContent = 'Rp ' + totalAwal.toLocaleString('id-ID');
    document.getElementById('biayaTambahanModal').classList.remove('hidden');
}

function closeBiayaTambahanModal() {
    document.getElementById('biayaTambahanModal').classList.add('hidden');
    document.getElementById('biayaTambahanForm').reset();
}

// Handle Biaya Tambahan Form Submit
document.getElementById('biayaTambahanForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const bookingId = document.getElementById('booking_id').value;
    const biayaTambahan = document.getElementById('biaya_tambahan').value;
    const keterangan = document.getElementById('keterangan_biaya').value;
    const whatsapp = document.getElementById('customer_whatsapp').value;
    
    if (!keterangan.trim()) {
        alert('Keterangan wajib diisi!');
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengirim...';
    
    try {
        const response = await fetch(base_url + '/api/admin/bookings/' + bookingId + '/biaya-tambahan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                biaya_tambahan: biayaTambahan,
                keterangan_biaya: keterangan,
                whatsapp: whatsapp
            })
        });
        
        const data = await response.json();
        
        if (data.status === 'success') {
            alert('✓ Notifikasi biaya tambahan berhasil dikirim!');
            closeBiayaTambahanModal();
            location.reload();
        } else {
            alert('✗ ' + data.message);
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fab fa-whatsapp mr-2"></i>Kirim Notifikasi';
        }
    } catch (error) {
        console.error('Error:', error);
        alert('✗ Terjadi kesalahan');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fab fa-whatsapp mr-2"></i>Kirim Notifikasi';
    }
});

// Close modals on outside click
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeImageModal();
    }
});

document.getElementById('biayaTambahanModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeBiayaTambahanModal();
    }
});
</script>

<?= view('layouts/footer') ?>
