<?= view('layouts/header') ?>

<div class="flex h-screen bg-gray-50">
    <!-- Sidebar -->
    <?= view('admin/partials/sidebar', ['active' => 'dashboard']) ?>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Header -->
        <header class="bg-white shadow-sm z-10">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Dashboard Admin</h2>
                        <p class="text-gray-600 text-sm">Kelola semua booking dan layanan</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <button id="notifButton" onclick="toggleNotification()" class="relative p-2 text-gray-600 hover:text-purple-600 transition focus:outline-none">
                                <i class="fas fa-bell text-xl"></i>
                                <?php 
                                $newBookings = count(array_filter($bookings, fn($b) => $b['status'] === 'Menunggu Konfirmasi'));
                                if($newBookings > 0):
                                ?>
                                <span id="notifBadge" class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"><?= $newBookings ?></span>
                                <?php endif; ?>
                            </button>
                            
                            <!-- Dropdown Notifikasi -->
                            <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-96 bg-white rounded-lg shadow-xl z-50 border border-gray-200">
                                <div class="p-4 border-b">
                                    <h3 class="font-bold text-gray-800">Notifikasi</h3>
                                </div>
                                <div class="max-h-96 overflow-y-auto">
                                    <?php 
                                    $notifBookings = array_filter($bookings, fn($b) => $b['status'] === 'Menunggu Konfirmasi');
                                    if(empty($notifBookings)):
                                    ?>
                                    <div class="p-8 text-center text-gray-500">
                                        <i class="fas fa-check-circle text-4xl mb-2 text-green-500"></i>
                                        <p>Tidak ada booking baru</p>
                                    </div>
                                    <?php else: ?>
                                    <?php foreach($notifBookings as $notif): ?>
                                    <div class="p-4 hover:bg-gray-50 border-b transition cursor-pointer" onclick="scrollToBooking('<?= $notif['booking_id'] ?>')">
                                        <div class="flex items-start">
                                            <div class="bg-purple-100 rounded-full p-2 mr-3">
                                                <i class="fas fa-shoe-prints text-purple-600"></i>
                                            </div>
                                            <div class="flex-1">
                                                <p class="font-semibold text-gray-800">Booking Baru #<?= $notif['booking_id'] ?></p>
                                                <p class="text-sm text-gray-600"><?= $notif['customer'] ?> - <?= $notif['layanan'] ?></p>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    <i class="fas fa-clock mr-1"></i><?= date('d M Y H:i', strtotime($notif['tanggal_masuk'])) ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <main class="flex-1 overflow-y-auto p-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Total Booking</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-1"><?= $stats['total'] ?></h3>
                        </div>
                        <div class="bg-purple-100 w-14 h-14 rounded-full flex items-center justify-center">
                            <i class="fas fa-shopping-bag text-purple-600 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">Total semua pesanan</p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Dalam Proses</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-1"><?= $stats['proses'] ?></h3>
                        </div>
                        <div class="bg-yellow-100 w-14 h-14 rounded-full flex items-center justify-center">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">Sedang dikerjakan</p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Selesai</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-1"><?= $stats['selesai'] ?></h3>
                        </div>
                        <div class="bg-green-100 w-14 h-14 rounded-full flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">Siap diambil</p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Total Pendapatan</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-1">Rp <?= number_format($stats['pendapatan'], 0, ',', '.') ?></h3>
                        </div>
                        <div class="bg-purple-100 w-14 h-14 rounded-full flex items-center justify-center">
                            <i class="fas fa-wallet text-purple-600 text-xl"></i>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">Dari pesanan selesai</p>
                </div>
            </div>

            <!-- Bookings Table -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="p-6 border-b flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Data Booking</h3>
                        <p class="text-sm text-gray-600 mt-1">Kelola status pesanan customer</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <input 
                            type="text" 
                            placeholder="Cari booking..."
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                        >
                        <button class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kontak</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Layanan</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jumlah</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach($bookings as $booking): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-semibold text-gray-800"><?= $booking['id'] ?></span>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-semibold text-gray-800"><?= $booking['customer'] ?></p>
                                        <p class="text-xs text-gray-500"><?= $booking['tanggal_masuk'] ?></p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="https://wa.me/<?= $booking['whatsapp'] ?>" target="_blank" 
                                       class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg shadow-md transition duration-200 transform hover:scale-105">
                                        <i class="fab fa-whatsapp text-lg mr-2"></i>
                                        <span><?= $booking['whatsapp'] ?></span>
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="text-gray-800"><?= $booking['layanan'] ?></p>
                                        <?php if($booking['catatan']): ?>
                                        <p class="text-xs text-gray-500">
                                            <i class="fas fa-sticky-note mr-1"></i><?= $booking['catatan'] ?>
                                        </p>
                                        <?php endif; ?>
                                    </div>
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
                                    <button class="text-purple-600 hover:text-purple-700 mr-3" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <?php if($booking['status'] == 'Menunggu Konfirmasi'): ?>
                                        <button onclick="openRejectModal(<?= $booking['booking_id'] ?>, '<?= esc($booking['customer']) ?>')" class="text-red-600 hover:text-red-700 mr-3" title="Tolak Booking">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    <?php endif; ?>
                                    <button onclick="deleteBooking(<?= $booking['booking_id'] ?>, '<?= esc($booking['customer']) ?>')" class="text-gray-600 hover:text-gray-700" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t flex items-center justify-between">
                    <p class="text-sm text-gray-600">Menampilkan <?= count($bookings) ?> data</p>
                    <div class="flex space-x-2">
                        <button class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50 transition">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="px-3 py-1 bg-purple-600 text-white rounded">1</button>
                        <button class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50 transition">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Modal Reject Booking (BARU) -->
<div id="modalRejectBooking" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4">
        <div class="p-6 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-times-circle text-red-600 mr-2"></i>Tolak Booking
                </h3>
                <button onclick="closeRejectModal()" class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <p class="text-sm text-gray-600 mt-2">Berikan alasan penolakan booking untuk <strong id="reject_customer_name"></strong></p>
        </div>

        <form id="formRejectBooking">
            <div class="p-6">
                <input type="hidden" id="reject_booking_id" name="booking_id">
                
                <!-- Alasan Reject -->
                <div class="mb-4">
                    <label for="alasan_reject" class="block text-sm font-semibold text-gray-700 mb-2">
                        Alasan Penolakan <span class="text-red-500">*</span>
                    </label>
                    <textarea 
                        id="alasan_reject" 
                        name="alasan_reject" 
                        rows="4"
                        required
                        placeholder="Contoh: Maaf, kami sedang penuh pesanan. Silakan coba lagi minggu depan."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent resize-none"
                    ></textarea>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-info-circle mr-1"></i>Alasan akan dilihat oleh customer
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex space-x-3">
                    <button 
                        type="button" 
                        onclick="closeRejectModal()"
                        class="flex-1 bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-300 transition"
                    >
                        <i class="fas fa-arrow-left mr-2"></i>Batal
                    </button>
                    <button 
                        type="submit"
                        class="flex-1 bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition"
                    >
                        <i class="fas fa-times-circle mr-2"></i>Tolak Booking
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Upload Foto Selesai -->
<div id="modalFotoSelesai" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4">
        <div class="p-6 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-camera text-green-600 mr-2"></i>Upload Foto Bukti Selesai
                </h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <p class="text-sm text-gray-600 mt-2">Upload foto sepatu yang sudah selesai dikerjakan</p>
        </div>

        <form id="formFotoSelesai" enctype="multipart/form-data">
            <div class="p-6">
                <input type="hidden" id="modal_booking_id" name="booking_id">
                <input type="hidden" id="modal_status" name="status" value="Selesai">
                
                <!-- Upload Area -->
                <div id="modalDropArea" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-green-500 transition cursor-pointer" onclick="document.getElementById('modal_foto_selesai').click()">
                    <input 
                        type="file" 
                        id="modal_foto_selesai" 
                        name="foto_selesai" 
                        accept="image/jpeg,image/jpg,image/png"
                        required
                        onchange="previewFotoSelesai(this)"
                        class="hidden"
                    >
                    <div id="modal-preview-container" class="hidden">
                        <img id="modal-preview-image" src="" alt="Preview" class="max-w-full h-48 mx-auto rounded-lg shadow-md mb-2">
                        <p class="text-sm text-green-600 font-semibold">
                            <i class="fas fa-check-circle mr-1"></i>Foto berhasil dipilih - Klik untuk ganti
                        </p>
                    </div>
                    <div id="modal-upload-placeholder">
                        <div class="mb-3">
                            <i class="fas fa-cloud-upload-alt text-green-600 text-5xl"></i>
                        </div>
                        <p class="text-gray-800 font-bold text-lg mb-1">Klik atau Seret Foto ke Sini</p>
                        <p class="text-sm text-gray-500 mb-2">JPG, PNG, atau JPEG (Max 5MB)</p>
                        <div class="inline-block bg-green-100 text-green-800 px-4 py-2 rounded-lg text-sm">
                            <i class="fas fa-camera mr-2"></i>Pilih Foto Bukti Selesai
                        </div>
                        <p class="text-xs text-orange-600 mt-3">
                            <i class="fas fa-info-circle mr-1"></i>Foto wajib untuk konfirmasi ke customer
                        </p>
                    </div>
                </div>

                <!-- Info Box -->
                <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 mt-4">
                    <p class="text-sm text-purple-800">
                        <i class="fas fa-lightbulb mr-1"></i>
                        <strong>Tips:</strong> Pastikan foto menampilkan hasil cuci sepatu dengan jelas dan terang.
                    </p>
                </div>
            </div>

            <div class="p-6 border-t flex justify-end space-x-3">
                <button 
                    type="button" 
                    onclick="closeModal()"
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition"
                >
                    Batal
                </button>
                <button 
                    type="submit"
                    id="btnSubmitFoto"
                    class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition"
                >
                    <i class="fas fa-check mr-2"></i>Konfirmasi Selesai
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const base_url = '<?= base_url() ?>';
    
    // Toggle notification dropdown
    function toggleNotification() {
        const dropdown = document.getElementById('notifDropdown');
        dropdown.classList.toggle('hidden');
    }
    
    // Close notification when clicking outside
    document.addEventListener('click', function(event) {
        const notifButton = document.getElementById('notifButton');
        const notifDropdown = document.getElementById('notifDropdown');
        
        if (!notifButton.contains(event.target) && !notifDropdown.contains(event.target)) {
            notifDropdown.classList.add('hidden');
        }
    });
    
    // Scroll to specific booking
    function scrollToBooking(bookingId) {
        // Close dropdown
        document.getElementById('notifDropdown').classList.add('hidden');
        
        // Find the booking row and highlight it
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const idCell = row.querySelector('td:first-child span');
            if (idCell && idCell.textContent === bookingId) {
                row.scrollIntoView({ behavior: 'smooth', block: 'center' });
                row.classList.add('bg-yellow-100');
                setTimeout(() => {
                    row.classList.remove('bg-yellow-100');
                }, 2000);
            }
        });
    }
    
    let currentBookingId = null;
    let currentSelectElement = null;
    let currentOldStatus = null;

    function updateStatus(selectElement, bookingId) {
        const newStatus = selectElement.value;
        const oldStatus = selectElement.dataset.oldStatus || selectElement.value;
        
        // Store current values
        currentBookingId = bookingId;
        currentSelectElement = selectElement;
        currentOldStatus = oldStatus;
        
        // If status is Selesai, show modal for photo upload
        if (newStatus === 'Selesai') {
            showModal(bookingId);
            return;
        }
        
        // For other statuses, proceed with normal update
        proceedUpdateStatus(selectElement, bookingId, newStatus, oldStatus);
    }

    function proceedUpdateStatus(selectElement, bookingId, newStatus, oldStatus) {
        // Konfirmasi perubahan
        if (!confirm(`Ubah status booking menjadi "${newStatus}"?`)) {
            selectElement.value = oldStatus;
            return;
        }
        
        // Disable select sementara
        selectElement.disabled = true;
        
        // Kirim request ke API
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
                // Update styling
                updateSelectStyling(selectElement, newStatus);
                
                // Simpan status baru
                selectElement.dataset.oldStatus = newStatus;
                
                // Tampilkan notifikasi
                alert('✓ ' + data.message);
                
                // Reload halaman untuk update statistik
                location.reload();
            } else {
                alert('✗ Gagal mengubah status: ' + data.message);
                selectElement.value = oldStatus;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('✗ Terjadi kesalahan saat mengubah status');
            selectElement.value = oldStatus;
        })
        .finally(() => {
            selectElement.disabled = false;
        });
    }

    function updateSelectStyling(selectElement, status) {
        selectElement.className = 'status-select px-3 py-1 rounded-lg text-sm font-semibold border-2 cursor-pointer transition';
        
        if (status === 'Selesai') {
            selectElement.classList.add('bg-green-100', 'text-green-800', 'border-green-300');
        } else if (status === 'Proses') {
            selectElement.classList.add('bg-purple-100', 'text-purple-800', 'border-purple-300');
        } else {
            selectElement.classList.add('bg-yellow-100', 'text-yellow-800', 'border-yellow-300');
        }
    }

    // Modal Functions
    function showModal(bookingId) {
        document.getElementById('modal_booking_id').value = bookingId;
        document.getElementById('modalFotoSelesai').classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Prevent scrolling
    }

    function closeModal() {
        document.getElementById('modalFotoSelesai').classList.add('hidden');
        document.body.style.overflow = 'auto';
        
        // Reset form
        document.getElementById('formFotoSelesai').reset();
        document.getElementById('modal-preview-container').classList.add('hidden');
        document.getElementById('modal-upload-placeholder').classList.remove('hidden');
        
        // Reset select to old value
        if (currentSelectElement && currentOldStatus) {
            currentSelectElement.value = currentOldStatus;
        }
        
        // Clear current values
        currentBookingId = null;
        currentSelectElement = null;
        currentOldStatus = null;
    }

    // Preview foto selesai
    function previewFotoSelesai(input) {
        const preview = document.getElementById('modal-preview-image');
        const previewContainer = document.getElementById('modal-preview-container');
        const placeholder = document.getElementById('modal-upload-placeholder');
        
        if (input.files && input.files[0]) {
            // Check file size (max 5MB)
            if (input.files[0].size > 5 * 1024 * 1024) {
                alert('❌ Ukuran file terlalu besar! Maksimal 5MB');
                input.value = '';
                return;
            }
            
            // Check file type
            const fileType = input.files[0].type;
            if (!fileType.match('image.*')) {
                alert('❌ File harus berupa gambar (JPG, PNG, JPEG)');
                input.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Form submission with photo
    document.getElementById('formFotoSelesai').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const bookingId = document.getElementById('modal_booking_id').value;
        const fotoInput = document.getElementById('modal_foto_selesai');
        
        if (!fotoInput.files || !fotoInput.files[0]) {
            alert('❌ Foto bukti selesai wajib diupload!');
            return;
        }
        
        const formData = new FormData();
        formData.append('status', 'Selesai');
        formData.append('foto_selesai', fotoInput.files[0]);
        
        const submitBtn = document.getElementById('btnSubmitFoto');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
        
        try {
            // Gunakan endpoint POST khusus untuk file upload
            const response = await fetch(base_url + '/api/admin/bookings/' + bookingId + '/update-status', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (response.ok && data.status === 'success') {
                alert('✅ ' + data.message);
                closeModal();
                location.reload();
            } else {
                alert('❌ ' + (data.message || 'Gagal mengubah status!'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ Terjadi kesalahan saat mengubah status');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-check mr-2"></i>Konfirmasi Selesai';
        }
    });

    // Drag & Drop support for modal
    const modalDropArea = document.getElementById('modalDropArea');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        modalDropArea.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        modalDropArea.addEventListener(eventName, function() {
            modalDropArea.classList.add('border-green-500', 'bg-green-50');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        modalDropArea.addEventListener(eventName, function() {
            modalDropArea.classList.remove('border-green-500', 'bg-green-50');
        }, false);
    });

    modalDropArea.addEventListener('drop', function(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            const fileInput = document.getElementById('modal_foto_selesai');
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(files[0]);
            fileInput.files = dataTransfer.files;
            
            previewFotoSelesai(fileInput);
        }
    }, false);

    // Close modal when clicking outside
    document.getElementById('modalFotoSelesai').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

    // === REJECT BOOKING FUNCTIONS (BARU) ===
    function openRejectModal(bookingId, customerName) {
        document.getElementById('reject_booking_id').value = bookingId;
        document.getElementById('reject_customer_name').textContent = customerName;
        document.getElementById('alasan_reject').value = '';
        document.getElementById('modalRejectBooking').classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('modalRejectBooking').classList.add('hidden');
        document.getElementById('formRejectBooking').reset();
    }

    // Form submit reject
    document.getElementById('formRejectBooking').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const bookingId = document.getElementById('reject_booking_id').value;
        const alasanReject = document.getElementById('alasan_reject').value.trim();
        
        if (!alasanReject) {
            alert('❌ Alasan penolakan harus diisi!');
            return;
        }
        
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
        
        try {
            const response = await fetch(base_url + '/api/admin/bookings/' + bookingId + '/reject', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    alasan_reject: alasanReject
                })
            });
            
            const data = await response.json();
            
            if (response.ok && data.status === 'success') {
                alert('✅ Booking berhasil ditolak');
                closeRejectModal();
                location.reload();
            } else {
                alert('❌ ' + (data.message || 'Gagal menolak booking'));
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-times-circle mr-2"></i>Tolak Booking';
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ Terjadi kesalahan!');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-times-circle mr-2"></i>Tolak Booking';
        }
    });

    // Close reject modal when clicking outside
    document.getElementById('modalRejectBooking').addEventListener('click', function(e) {
        if (e.target === this) {
            closeRejectModal();
        }
    });

    // === DELETE BOOKING FUNCTION ===
    async function deleteBooking(bookingId, customerName) {
        if (!confirm(`⚠️ Yakin ingin menghapus booking dari ${customerName}?\n\nData ini akan dihapus permanen!`)) {
            return;
        }

        try {
            const response = await fetch(base_url + '/api/admin/bookings/' + bookingId, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            const data = await response.json();

            if (response.ok && data.status === 'success') {
                alert('✅ Booking berhasil dihapus');
                location.reload();
            } else {
                alert('❌ ' + (data.message || 'Gagal menghapus booking'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ Terjadi kesalahan!');
        }
    }
</script>

<?= view('layouts/footer') ?>
