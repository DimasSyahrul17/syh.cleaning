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
                <a href="<?= base_url('customer/booking') ?>" class="text-purple-600 font-semibold">
                    <i class="fas fa-plus-circle mr-1"></i> Booking Baru
                </a>
                <div class="relative">
                    <button onclick="toggleDropdown()" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition focus:outline-none">
                        <i class="fas fa-user-circle text-2xl"></i>
                        <span>Customer</span>
                        <i class="fas fa-chevron-down text-sm"></i>
                    </button>
                    <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-50">
                        <a href="<?= base_url('customer/profile') ?>" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-t-lg">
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
        <!-- Header -->
        <div class="mb-8">
            <a href="<?= base_url('customer/dashboard') ?>" class="text-purple-600 hover:text-purple-700 inline-flex items-center mb-4">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Buat Booking Baru</h1>
            <p class="text-gray-600 mt-2">Isi form di bawah untuk melakukan booking cuci sepatu</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Section -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <form id="bookingForm" action="#" method="POST" enctype="multipart/form-data">
                        <!-- Pilih Layanan -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                Pilih Layanan <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php 
                                $icons = [
                                    'Fast Cleaning' => ['icon' => 'fa-bolt', 'color' => 'text-yellow-600'],
                                    'Deep Cleaning' => ['icon' => 'fa-spray-can', 'color' => 'text-purple-600'],
                                    'White Shoes' => ['icon' => 'fa-shoe-prints', 'color' => 'text-gray-100'],
                                    'Suede Treatment' => ['icon' => 'fa-paint-roller', 'color' => 'text-orange-600'],
                                    'Unyellowing' => ['icon' => 'fa-sun', 'color' => 'text-yellow-500']
                                ];
                                
                                foreach($services as $service): 
                                    $icon = $icons[$service['nama_layanan']] ?? ['icon' => 'fa-shoe-prints', 'color' => 'text-purple-600'];
                                ?>
                                <div class="service-option border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-purple-600 transition" onclick="selectService(<?= $service['id'] ?>, <?= $service['harga'] ?>)">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <div class="flex items-center mb-2">
                                                <input type="radio" name="layanan" value="<?= $service['id'] ?>" class="mr-2">
                                                <h4 class="font-bold text-gray-800"><?= esc($service['nama_layanan']) ?></h4>
                                            </div>
                                            <p class="text-sm text-gray-600 mb-2"><?= esc($service['deskripsi']) ?></p>
                                            <p class="text-purple-600 font-bold">Rp <?= number_format($service['harga'], 0, ',', '.') ?></p>
                                            <p class="text-xs text-gray-500"><?= $service['estimasi_hari'] ?> Hari</p>
                                        </div>
                                        <i class="fas <?= $icon['icon'] ?> <?= $icon['color'] ?> text-2xl"></i>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Jumlah Sepatu -->
                        <div class="mb-6">
                            <label for="jumlah" class="block text-sm font-semibold text-gray-700 mb-2">
                                Jumlah Sepatu <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-center space-x-4">
                                <button type="button" onclick="decreaseQuantity()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded-lg transition">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input 
                                    type="number" 
                                    id="jumlah" 
                                    name="jumlah" 
                                    value="1" 
                                    min="1" 
                                    max="10"
                                    required
                                    oninput="calculateTotal()"
                                    class="w-20 text-center text-xl font-bold border-2 border-gray-300 rounded-lg py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                >
                                <button type="button" onclick="increaseQuantity()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded-lg transition">
                                    <i class="fas fa-plus"></i>
                                </button>
                                <span class="text-gray-600">Pasang</span>
                            </div>
                        </div>

                        <!-- Pilih Deadline (BARU) -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                Waktu Pengerjaan <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- 3 Hari Normal -->
                                <div class="deadline-option border-2 border-purple-600 bg-purple-50 rounded-lg p-4 cursor-pointer hover:shadow-md transition" onclick="selectDeadline(3, 0)">
                                    <input type="radio" name="deadline" value="3" checked class="mr-2">
                                    <div class="text-center">
                                        <div class="text-3xl mb-2">⏱️</div>
                                        <h4 class="font-bold text-gray-800 mb-1">3 Hari</h4>
                                        <p class="text-xs text-gray-600 mb-2">Normal</p>
                                        <p class="text-purple-600 font-bold">Gratis</p>
                                    </div>
                                </div>

                                <!-- 2 Hari Fast -->
                                <div class="deadline-option border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-purple-600 hover:shadow-md transition" onclick="selectDeadline(2, 0)">
                                    <input type="radio" name="deadline" value="2" class="mr-2">
                                    <div class="text-center">
                                        <div class="text-3xl mb-2">🚀</div>
                                        <h4 class="font-bold text-gray-800 mb-1">2 Hari</h4>
                                        <p class="text-xs text-gray-600 mb-2">Fast</p>
                                        <p class="text-purple-600 font-bold">Gratis</p>
                                    </div>
                                </div>

                                <!-- 1 Hari Express +5k -->
                                <div class="deadline-option border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-orange-500 hover:shadow-md transition" onclick="selectDeadline(1, 5000)">
                                    <input type="radio" name="deadline" value="1" class="mr-2">
                                    <div class="text-center">
                                        <div class="text-3xl mb-2">⚡</div>
                                        <h4 class="font-bold text-gray-800 mb-1">1 Hari</h4>
                                        <p class="text-xs text-orange-600 mb-2">Express</p>
                                        <p class="text-orange-600 font-bold">+Rp 5.000</p>
                                        <p class="text-xs text-gray-500 mt-1">Per pasang</p>
                                    </div>
                                </div>
                            </div>
                            <div id="express-notice" class="hidden mt-3 bg-orange-50 border border-orange-200 rounded-lg p-3">
                                <p class="text-sm text-orange-800">
                                    <i class="fas fa-bolt mr-1"></i>
                                    <strong>Express Delivery:</strong> Biaya tambahan Rp 5.000 per pasang akan ditambahkan ke total
                                </p>
                            </div>
                        </div>

                        <!-- Tanggal Masuk -->
                        <div class="mb-6">
                            <label for="tanggal_masuk" class="block text-sm font-semibold text-gray-700 mb-2">
                                Tanggal Masuk <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-calendar text-gray-400"></i>
                                </div>
                                <input 
                                    type="date" 
                                    id="tanggal_masuk" 
                                    name="tanggal_masuk" 
                                    required
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                >
                            </div>
                        </div>

                        <!-- Catatan -->
                        <div class="mb-6">
                            <label for="catatan" class="block text-sm font-semibold text-gray-700 mb-2">
                                Catatan (Opsional)
                            </label>
                            <textarea 
                                id="catatan" 
                                name="catatan" 
                                rows="4"
                                placeholder="Tambahkan catatan khusus, misal: kondisi sepatu, permintaan khusus, dll."
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none"
                            ></textarea>
                        </div>

                        <!-- Upload Foto Sepatu -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Foto Sepatu <span class="text-red-500">* (Wajib)</span>
                            </label>
                            <div id="dropArea" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-purple-500 transition cursor-pointer" onclick="document.getElementById('foto_sepatu').click()">
                                <input 
                                    type="file" 
                                    id="foto_sepatu" 
                                    name="foto_sepatu" 
                                    accept="image/jpeg,image/jpg,image/png"
                                    required
                                    onchange="previewImage(this)"
                                    class="hidden"
                                >
                                <div id="preview-container" class="hidden">
                                    <img id="preview-image" src="" alt="Preview" class="max-w-full h-48 mx-auto rounded-lg shadow-md mb-2">
                                    <p class="text-sm text-purple-600 font-semibold">
                                        <i class="fas fa-check-circle mr-1"></i>Foto berhasil dipilih - Klik untuk ganti
                                    </p>
                                </div>
                                <div id="upload-placeholder">
                                    <div class="mb-3">
                                        <i class="fas fa-cloud-upload-alt text-purple-600 text-5xl"></i>
                                    </div>
                                    <p class="text-gray-800 font-bold text-lg mb-1">Klik atau Seret Foto ke Sini</p>
                                    <p class="text-sm text-gray-500 mb-2">JPG, PNG, atau JPEG (Max 5MB)</p>
                                    <div class="inline-block bg-purple-100 text-purple-800 px-4 py-2 rounded-lg text-sm">
                                        <i class="fas fa-mouse-pointer mr-2"></i>Pilih File
                                    </div>
                                    <p class="text-xs text-orange-600 mt-3">
                                        <i class="fas fa-info-circle mr-1"></i> Foto digunakan admin untuk menilai kondisi sepatu
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit" 
                            class="w-full bg-purple-600 text-white py-3 rounded-lg font-semibold hover:bg-purple-700 transition transform hover:scale-[1.02] active:scale-[0.98]"
                        >
                            <i class="fas fa-check-circle mr-2"></i> Buat Booking
                        </button>
                    </form>
                </div>
            </div>

            <!-- Summary Section -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-receipt text-purple-600 mr-2"></i> Ringkasan Booking
                    </h3>
                    
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-center pb-3 border-b">
                            <span class="text-gray-600">Layanan</span>
                            <span id="summaryLayanan" class="font-semibold text-gray-800">-</span>
                        </div>
                        
                        <div class="flex justify-between items-center pb-3 border-b">
                            <span class="text-gray-600">Harga/Pasang</span>
                            <span id="summaryHarga" class="font-semibold text-gray-800">Rp 0</span>
                        </div>
                        
                        <div class="flex justify-between items-center pb-3 border-b">
                            <span class="text-gray-600">Jumlah</span>
                            <span id="summaryJumlah" class="font-semibold text-gray-800">1 Pasang</span>
                        </div>
                        
                        <div id="summaryDeadlineRow" class="flex justify-between items-center pb-3 border-b">
                            <span class="text-gray-600">Deadline</span>
                            <span id="summaryDeadline" class="font-semibold text-gray-800">3 Hari</span>
                        </div>
                        
                        <div id="summaryExpressRow" class="hidden flex justify-between items-center pb-3 border-b">
                            <span class="text-orange-600">Biaya Express</span>
                            <span id="summaryExpress" class="font-semibold text-orange-600">Rp 0</span>
                        </div>
                        
                        <div class="flex justify-between items-center pt-3">
                            <span class="text-lg font-bold text-gray-800">Total</span>
                            <span id="summaryTotal" class="text-2xl font-bold text-purple-600">Rp 0</span>
                        </div>
                    </div>

                    <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                        <p class="text-sm text-purple-800">
                            <i class="fas fa-info-circle mr-1"></i>
                            <strong>Catatan:</strong> Estimasi waktu pengerjaan akan diberikan setelah konfirmasi booking.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let selectedPrice = 0;
    let selectedService = '';
    let selectedServiceName = '';
    let selectedDeadline = 3;
    let biayaExpress = 0;
    
    // Create service map from PHP data
    const serviceMap = {
        <?php foreach($services as $s): ?>
        <?= $s['id'] ?>: '<?= esc($s['nama_layanan']) ?>',
        <?php endforeach; ?>
    };

    // Set minimum date to today
    document.getElementById('tanggal_masuk').min = new Date().toISOString().split('T')[0];

    // Select service
    function selectService(service, price) {
        selectedService = service;
        selectedPrice = price;
        selectedServiceName = serviceMap[service] || '-';
        
        // Update radio button
        document.querySelector(`input[value="${service}"]`).checked = true;
        
        // Update border styling
        document.querySelectorAll('.service-option').forEach(option => {
            option.classList.remove('border-purple-600', 'bg-purple-50');
            option.classList.add('border-gray-300');
        });
        event.currentTarget.classList.remove('border-gray-300');
        event.currentTarget.classList.add('border-purple-600', 'bg-purple-50');
        
        // Update summary
        updateSummary();
    }

    // Select deadline (BARU)
    function selectDeadline(hari, biaya) {
        selectedDeadline = hari;
        biayaExpress = biaya;
        
        // Update radio button
        document.querySelector(`input[name="deadline"][value="${hari}"]`).checked = true;
        
        // Update border styling
        document.querySelectorAll('.deadline-option').forEach(option => {
            option.classList.remove('border-purple-600', 'bg-purple-50', 'border-orange-500', 'bg-orange-50');
            option.classList.add('border-gray-300');
        });
        
        if (hari === 1) {
            event.currentTarget.classList.remove('border-gray-300');
            event.currentTarget.classList.add('border-orange-500', 'bg-orange-50');
            document.getElementById('express-notice').classList.remove('hidden');
        } else {
            event.currentTarget.classList.remove('border-gray-300');
            event.currentTarget.classList.add('border-purple-600', 'bg-purple-50');
            document.getElementById('express-notice').classList.add('hidden');
        }
        
        // Update summary
        updateSummary();
    }

    // Quantity controls
    function increaseQuantity() {
        const input = document.getElementById('jumlah');
        if (parseInt(input.value) < 10) {
            input.value = parseInt(input.value) + 1;
            calculateTotal();
        }
    }

    // Preview image before upload
    function previewImage(input) {
        console.log('previewImage called', input.files);
        const preview = document.getElementById('preview-image');
        const previewContainer = document.getElementById('preview-container');
        const placeholder = document.getElementById('upload-placeholder');
        
        if (input.files && input.files[0]) {
            console.log('File selected:', input.files[0].name, 'Size:', input.files[0].size, 'Type:', input.files[0].type);
            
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
            
            console.log('Loading preview...');
            const reader = new FileReader();
            reader.onload = function(e) {
                console.log('Preview loaded successfully');
                preview.src = e.target.result;
                previewContainer.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.onerror = function(e) {
                console.error('Error reading file:', e);
                alert('❌ Gagal membaca file');
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            console.log('No file selected');
        }
    }

    // Drag & Drop support
    const dropArea = document.getElementById('dropArea');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropArea.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
        dropArea.classList.add('border-purple-500', 'bg-purple-50');
    }

    function unhighlight(e) {
        dropArea.classList.remove('border-purple-500', 'bg-purple-50');
    }

    dropArea.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            const fileInput = document.getElementById('foto_sepatu');
            // Create a new FileList
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(files[0]);
            fileInput.files = dataTransfer.files;
            
            // Trigger preview
            previewImage(fileInput);
        }
    }

    function decreaseQuantity() {
        const input = document.getElementById('jumlah');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
            calculateTotal();
        }
    }

    // Calculate total
    function calculateTotal() {
        updateSummary();
    }

    // Update summary
    function updateSummary() {
        const jumlah = parseInt(document.getElementById('jumlah').value);
        const subtotal = selectedPrice * jumlah;
        const totalExpress = biayaExpress * jumlah;
        const total = subtotal + totalExpress;
        
        document.getElementById('summaryLayanan').textContent = selectedServiceName || '-';
        document.getElementById('summaryHarga').textContent = 'Rp ' + selectedPrice.toLocaleString('id-ID');
        document.getElementById('summaryJumlah').textContent = jumlah + ' Pasang';
        
        // Update deadline
        let deadlineText = selectedDeadline + ' Hari';
        if (selectedDeadline === 1) deadlineText += ' ⚡';
        document.getElementById('summaryDeadline').textContent = deadlineText;
        
        // Show/hide express row
        if (biayaExpress > 0) {
            document.getElementById('summaryExpressRow').classList.remove('hidden');
            document.getElementById('summaryExpressRow').classList.add('flex');
            document.getElementById('summaryExpress').textContent = 'Rp ' + totalExpress.toLocaleString('id-ID');
        } else {
            document.getElementById('summaryExpressRow').classList.add('hidden');
            document.getElementById('summaryExpressRow').classList.remove('flex');
        }
        
        document.getElementById('summaryTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    // Form submission
    document.getElementById('bookingForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        console.log('=== FORM SUBMISSION START ===');
        console.log('Selected Service:', selectedService);
        console.log('Selected Price:', selectedPrice);
        
        if (!selectedService) {
            alert('Silakan pilih layanan terlebih dahulu!');
            return;
        }
        
        // Check if photo is uploaded
        const fotoInput = document.getElementById('foto_sepatu');
        console.log('Foto Input:', fotoInput);
        console.log('Foto Files:', fotoInput.files);
        console.log('Foto File[0]:', fotoInput.files[0]);
        
        if (!fotoInput.files || !fotoInput.files[0]) {
            alert('Foto sepatu wajib diupload!');
            return;
        }
        
        const jumlah = parseInt(document.getElementById('jumlah').value);
        const subtotal = selectedPrice * jumlah;
        const totalExpress = biayaExpress * jumlah;
        const total = subtotal + totalExpress;
        
        console.log('Jumlah:', jumlah);
        console.log('Deadline:', selectedDeadline, 'hari');
        console.log('Biaya Express:', biayaExpress);
        console.log('Total:', total);
        
        // Prepare FormData for file upload
        const formData = new FormData();
        formData.append('service_id', selectedService);
        formData.append('jumlah_sepatu', jumlah);
        formData.append('deadline_hari', selectedDeadline);
        formData.append('tanggal_masuk', document.getElementById('tanggal_masuk').value);
        formData.append('catatan', document.getElementById('catatan').value);
        formData.append('total_harga', total);
        formData.append('biaya_express', totalExpress);
        formData.append('foto_sepatu', fotoInput.files[0]);
        
        console.log('FormData entries:');
        for (let pair of formData.entries()) {
            console.log(pair[0], pair[1]);
        }
        
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
        
        try {
            console.log('Sending request to:', '<?= base_url('api/customer/bookings') ?>');
            const response = await fetch('<?= base_url('api/customer/bookings') ?>', {
                method: 'POST',
                body: formData
                // Don't set Content-Type header, browser will set it with boundary for multipart
            });
            
            console.log('Response status:', response.status);
            const data = await response.json();
            console.log('Response data:', data);
            
            if (response.ok && data.status === 'success') {
                alert('✅ Booking berhasil dibuat!\n\nID Booking: ' + data.data.booking_id + '\n\nSilakan tunggu konfirmasi dari admin.');
                window.location.href = '<?= base_url('customer/dashboard') ?>';
            } else {
                alert('❌ ' + (data.message || 'Booking gagal! Silakan coba lagi.'));
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Buat Booking';
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ Terjadi kesalahan! Pastikan server berjalan.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Buat Booking';
        }
    });

    // Dropdown menu toggle
    function toggleDropdown() {
        const dropdown = document.getElementById('userDropdown');
        dropdown.classList.toggle('hidden');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('userDropdown');
        const button = event.target.closest('button');
        
        if (!button && !dropdown.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>

<?= view('layouts/footer') ?>
