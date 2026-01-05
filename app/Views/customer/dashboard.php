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
                
                <!-- Notification Icon -->
                <div class="relative">
                    <button id="customerNotifButton" onclick="toggleCustomerNotification()" class="relative p-2 text-gray-600 hover:text-purple-600 transition focus:outline-none">
                        <i class="fas fa-bell text-xl"></i>
                        <?php 
                        $updatedBookings = count(array_filter($bookings, fn($b) => 
                            in_array($b['status'], ['Proses', 'Selesai', 'Ditolak']) && 
                            (strtotime($b['updated_at'] ?? $b['created_at']) > strtotime('-24 hours'))
                        ));
                        if($updatedBookings > 0):
                        ?>
                        <span id="customerNotifBadge" class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"><?= $updatedBookings ?></span>
                        <?php endif; ?>
                    </button>
                    
                    <!-- Dropdown Notifikasi Customer -->
                    <div id="customerNotifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl z-50 border border-gray-200">
                        <div class="p-4 border-b">
                            <h3 class="font-bold text-gray-800">Notifikasi</h3>
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            <?php 
                            $recentUpdates = array_filter($bookings, fn($b) => 
                                in_array($b['status'], ['Proses', 'Selesai', 'Ditolak']) && 
                                (strtotime($b['updated_at'] ?? $b['created_at']) > strtotime('-7 days'))
                            );
                            
                            if(empty($recentUpdates)):
                            ?>
                            <div class="p-8 text-center text-gray-500">
                                <i class="fas fa-bell-slash text-4xl mb-2"></i>
                                <p>Tidak ada notifikasi</p>
                            </div>
                            <?php else: ?>
                            <?php foreach(array_slice($recentUpdates, 0, 5) as $notif): ?>
                            <div class="p-4 hover:bg-gray-50 border-b transition">
                                <div class="flex items-start">
                                    <div class="<?= $notif['status'] === 'Selesai' ? 'bg-green-100' : ($notif['status'] === 'Ditolak' ? 'bg-red-100' : 'bg-purple-100') ?> rounded-full p-2 mr-3">
                                        <i class="fas <?= $notif['status'] === 'Selesai' ? 'fa-check-circle text-green-600' : ($notif['status'] === 'Ditolak' ? 'fa-times-circle text-red-600' : 'fa-clock text-purple-600') ?>"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-800">
                                            <?php if($notif['status'] === 'Selesai'): ?>
                                                ✅ Sepatu Anda Sudah Selesai!
                                            <?php elseif($notif['status'] === 'Proses'): ?>
                                                🔄 Sepatu Sedang Diproses
                                            <?php elseif($notif['status'] === 'Ditolak'): ?>
                                                ❌ Booking Ditolak oleh Admin
                                            <?php endif; ?>
                                        </p>
                                        <p class="text-sm text-gray-600">BKG<?= str_pad($notif['id'], 3, '0', STR_PAD_LEFT) ?> - <?= $notif['nama_layanan'] ?></p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            <i class="fas fa-clock mr-1"></i><?= date('d M Y', strtotime($notif['updated_at'] ?? $notif['created_at'])) ?>
                                        </p>
                                        <?php if($notif['status'] === 'Ditolak' && !empty($notif['alasan_reject'])): ?>
                                        <div class="mt-2 bg-red-50 border border-red-200 rounded-lg p-2">
                                            <p class="text-xs font-semibold text-red-800 mb-1">💬 Alasan Penolakan:</p>
                                            <p class="text-xs text-red-700"><?= esc($notif['alasan_reject']) ?></p>
                                        </div>
                                        <?php endif; ?>
                                        <?php if($notif['status'] === 'Selesai' && !empty($notif['foto_selesai'])): ?>
                                        <button 
                                            onclick="showFotoSelesai('<?= $notif['foto_selesai'] ?>', 'BKG<?= str_pad($notif['id'], 3, '0', STR_PAD_LEFT) ?>'); document.getElementById('customerNotifDropdown').classList.add('hidden');"
                                            class="text-green-600 text-xs font-semibold mt-2 hover:text-green-700">
                                            <i class="fas fa-image mr-1"></i>Lihat Foto Hasil
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="relative">
                    <button onclick="toggleDropdown()" class="flex items-center space-x-2 text-gray-700 hover:text-purple-600 transition focus:outline-none">
                        <i class="fas fa-user-circle text-2xl"></i>
                        <span><?= $customer['nama'] ?></span>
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
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-purple-600 to-purple-800 rounded-2xl shadow-lg p-8 text-white mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-2">Selamat Datang, <?= $customer['nama'] ?>! 👋</h1>
                    <p class="text-purple-100">Kelola booking sepatu Anda dengan mudah</p>
                </div>
                <div class="hidden md:block">
                    <a href="<?= base_url('customer/booking') ?>" class="bg-white text-purple-600 px-6 py-3 rounded-lg font-semibold hover:bg-purple-50 transition inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i> Booking Sekarang
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <?php
        $totalBookings = count($bookings);
        $sedangProses = count(array_filter($bookings, fn($b) => in_array($b['status'], ['pending', 'diproses'])));
        $selesai = count(array_filter($bookings, fn($b) => $b['status'] === 'selesai'));
        ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Booking</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-1"><?= $totalBookings ?></h3>
                    </div>
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center">
                        <i class="fas fa-shopping-bag text-purple-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Sedang Diproses</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-1"><?= $sedangProses ?></h3>
                    </div>
                    <div class="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600 text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Selesai</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-1"><?= $selesai ?></h3>
                    </div>
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Info -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-800 mb-4">
                <i class="fas fa-user mr-2 text-purple-600"></i> Informasi Akun
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Nama Lengkap</p>
                    <p class="font-semibold text-gray-800"><?= $customer['nama'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="font-semibold text-gray-800"><?= $customer['email'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">WhatsApp</p>
                    <p class="font-semibold text-gray-800"><?= $customer['whatsapp'] ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Member Sejak</p>
                    <p class="font-semibold text-gray-800"><?= $customer['member_since'] ?></p>
                </div>
            </div>
        </div>

        <!-- Booking History -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 border-b">
                <h2 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-history mr-2 text-purple-600"></i> Riwayat Booking
                </h2>
            </div>
            
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID Booking</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Masuk</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Layanan</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if(empty($bookings)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-2"></i>
                                <p>Belum ada booking. Yuk buat booking pertama Anda!</p>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($bookings as $booking): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-semibold text-gray-800">BKG<?= str_pad($booking['id'], 3, '0', STR_PAD_LEFT) ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                <?= date('d M Y', strtotime($booking['tanggal_masuk'])) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                <?= $booking['nama_layanan'] ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                <?= $booking['jumlah_sepatu'] ?> Pasang
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-800">
                                Rp <?= number_format($booking['total_harga'], 0, ',', '.') ?>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        <?php if($booking['status_color'] == 'green'): ?>
                                            bg-green-100 text-green-800
                                        <?php elseif($booking['status_color'] == 'blue'): ?>
                                            bg-purple-100 text-purple-800
                                        <?php elseif($booking['status'] === 'Ditolak'): ?>
                                            bg-red-100 text-red-800
                                        <?php else: ?>
                                            bg-yellow-100 text-yellow-800
                                        <?php endif; ?>">
                                        <?= $booking['status_text'] ?>
                                    </span>
                                    <?php if($booking['status'] === 'Ditolak' && !empty($booking['alasan_reject'])): ?>
                                    <div class="mt-2 text-xs text-red-600">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        <span class="font-semibold">Alasan:</span> <?= esc($booking['alasan_reject']) ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if($booking['status'] === 'Selesai' && !empty($booking['foto_selesai'])): ?>
                                    <div class="space-y-2">
                                        <button 
                                            onclick="showFotoSelesai('<?= $booking['foto_selesai'] ?>', 'BKG<?= str_pad($booking['id'], 3, '0', STR_PAD_LEFT) ?>')"
                                            class="text-green-600 hover:text-green-700 font-semibold text-sm block"
                                            title="Lihat Foto Hasil">
                                            <i class="fas fa-image mr-1"></i> Lihat Hasil
                                        </button>
                                        
                                        <?php if($booking['pickup_method'] === 'belum_dipilih'): ?>
                                            <button 
                                                onclick="openPickupModal(<?= $booking['id'] ?>, 'BKG<?= str_pad($booking['id'], 3, '0', STR_PAD_LEFT) ?>')"
                                            class="text-purple-600 hover:text-purple-700 font-semibold text-sm block"
                                                title="Pilih Metode Pengambilan">
                                                <i class="fas fa-truck mr-1"></i> Pilih Pengambilan
                                            </button>
                                        <?php else: ?>
                                            <?php if($booking['pickup_method'] === 'ambil_sendiri'): ?>
                                                <div class="text-xs text-gray-600 mt-1">
                                                    <i class="fas fa-store text-purple-600"></i> 
                                                    <span class="font-semibold">Ambil Sendiri</span><br>
                                                    <?= date('d M Y', strtotime($booking['pickup_date'])) ?> - <?= date('H:i', strtotime($booking['pickup_time'])) ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="text-xs text-gray-600 mt-1">
                                                    <i class="fas fa-shipping-fast text-green-600"></i> 
                                                    <span class="font-semibold">Akan Diantar</span>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-400 text-sm">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="md:hidden divide-y divide-gray-200">
                <?php if(empty($bookings)): ?>
                <div class="p-8 text-center text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-2"></i>
                    <p>Belum ada booking. Yuk buat booking pertama Anda!</p>
                </div>
                <?php else: ?>
                <?php foreach($bookings as $booking): ?>
                <div class="p-4">
                    <div class="mb-2">
                        <div class="flex justify-between items-start mb-2">
                            <span class="font-bold text-gray-800">BKG<?= str_pad($booking['id'], 3, '0', STR_PAD_LEFT) ?></span>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                <?php if($booking['status_color'] == 'green'): ?>
                                    bg-green-100 text-green-800
                                <?php elseif($booking['status_color'] == 'blue'): ?>
                                    bg-purple-100 text-purple-800
                                <?php elseif($booking['status'] === 'Ditolak'): ?>
                                    bg-red-100 text-red-800
                                <?php else: ?>
                                    bg-yellow-100 text-yellow-800
                                <?php endif; ?>">
                                <?= $booking['status_text'] ?>
                            </span>
                        </div>
                        <?php if($booking['status'] === 'Ditolak' && !empty($booking['alasan_reject'])): ?>
                        <div class="bg-red-50 border border-red-200 rounded p-2 text-xs text-red-700">
                            <i class="fas fa-info-circle mr-1"></i>
                            <strong>Alasan:</strong> <?= esc($booking['alasan_reject']) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <p class="text-sm text-gray-600 mb-1"><?= $booking['nama_layanan'] ?> - <?= $booking['jumlah_sepatu'] ?> Pasang</p>
                    <p class="text-sm text-gray-600 mb-2"><?= date('d M Y', strtotime($booking['tanggal_masuk'])) ?></p>
                    <p class="font-semibold text-gray-800 mb-2">Rp <?= number_format($booking['total_harga'], 0, ',', '.') ?></p>
                    <?php if($booking['status'] === 'Selesai' && !empty($booking['foto_selesai'])): ?>
                        <button 
                            onclick="showFotoSelesai('<?= $booking['foto_selesai'] ?>', 'BKG<?= str_pad($booking['id'], 3, '0', STR_PAD_LEFT) ?>')"
                            class="w-full bg-green-100 text-green-700 py-2 px-4 rounded-lg font-semibold text-sm hover:bg-green-200 transition mb-2">
                            <i class="fas fa-image mr-1"></i> Lihat Foto Hasil
                        </button>
                        
                        <?php if($booking['pickup_method'] === 'belum_dipilih'): ?>
                            <button 
                                onclick="openPickupModal(<?= $booking['id'] ?>, 'BKG<?= str_pad($booking['id'], 3, '0', STR_PAD_LEFT) ?>')"
                                class="w-full bg-purple-100 text-purple-700 py-2 px-4 rounded-lg font-semibold text-sm hover:bg-purple-200 transition">
                                <i class="fas fa-truck mr-1"></i> Pilih Metode Pengambilan
                            </button>
                        <?php else: ?>
                            <div class="w-full bg-gray-100 text-gray-700 py-2 px-4 rounded-lg text-sm">
                                <?php if($booking['pickup_method'] === 'ambil_sendiri'): ?>
                                    <i class="fas fa-store text-purple-600 mr-1"></i> 
                                    <strong>Ambil Sendiri</strong><br>
                                    <span class="text-xs"><?= date('d M Y', strtotime($booking['pickup_date'])) ?> - <?= date('H:i', strtotime($booking['pickup_time'])) ?></span>
                                <?php else: ?>
                                    <i class="fas fa-shipping-fast text-green-600 mr-1"></i> 
                                    <strong>Akan Diantar</strong>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Foto Selesai -->
<div id="modalFotoHasil" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b flex items-center justify-between sticky top-0 bg-white z-10">
            <div>
                <h3 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-check-circle text-green-600 mr-2"></i>Sepatu Anda Sudah Selesai!
                </h3>
                <p class="text-sm text-gray-600 mt-1" id="modalBookingId">Booking ID: -</p>
            </div>
            <button onclick="closeFotoModal()" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <div class="p-6">
            <div class="mb-4">
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                    <p class="text-sm text-green-800">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Selamat!</strong> Sepatu Anda sudah selesai dikerjakan dan siap untuk diambil. Berikut adalah foto hasil pengerjaannya.
                    </p>
                </div>
            </div>

            <div class="rounded-lg overflow-hidden bg-gray-100">
                <img 
                    id="modalFotoImage" 
                    src="" 
                    alt="Foto Hasil Cuci Sepatu" 
                    class="w-full h-auto"
                    onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22300%22%3E%3Crect width=%22400%22 height=%22300%22 fill=%22%23ddd%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23999%22%3EFoto tidak tersedia%3C/text%3E%3C/svg%3E'"
                >
            </div>

            <div class="mt-6 bg-purple-50 border border-purple-200 rounded-lg p-4">
                <p class="text-sm text-purple-800">
                    <i class="fas fa-clock mr-1"></i>
                    <strong>Pengambilan:</strong> Silakan hubungi admin untuk konfirmasi waktu pengambilan sepatu Anda.
                </p>
            </div>
        </div>

        <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3">
            <button 
                onclick="closeFotoModal()"
                class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 transition"
            >
                Tutup
            </button>
            <a 
                href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20konfirmasi%20pengambilan%20sepatu%20saya" 
                target="_blank"
                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition"
            >
                <i class="fab fa-whatsapp mr-2"></i>Hubungi Admin
            </a>
        </div>
    </div>
</div>

<!-- Modal Pilih Metode Pengambilan -->
<div id="modalPickupMethod" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full">
        <div class="p-6 border-b flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-800">
                    <i class="fas fa-truck text-purple-600 mr-2"></i>Pilih Metode Pengambilan
                </h3>
                <p class="text-sm text-gray-600 mt-1" id="pickupBookingId">Booking ID: -</p>
            </div>
            <button onclick="closePickupModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <div class="p-6">
            <p class="text-gray-700 mb-6">
                <i class="fas fa-check-circle text-green-600 mr-2"></i>
                Sepatu Anda sudah selesai dicuci! Silakan pilih cara pengambilan barang:
            </p>

            <!-- Alert Container -->
            <div id="pickupAlertContainer"></div>

            <!-- Pilihan Metode -->
            <div class="space-y-4 mb-6">
                <!-- Ambil Sendiri -->
                <div class="border-2 rounded-xl p-4 cursor-pointer hover:border-purple-500 transition" id="optionAmbilSendiri" onclick="selectPickupMethod('ambil_sendiri')">
                    <div class="flex items-start">
                        <input type="radio" name="pickup_method" value="ambil_sendiri" id="radioAmbilSendiri" class="mt-1 mr-3">
                        <div class="flex-1">
                            <label for="radioAmbilSendiri" class="font-semibold text-gray-800 cursor-pointer flex items-center">
                                <i class="fas fa-store text-purple-600 mr-2"></i>
                                Ambil Sendiri
                            </label>
                            <p class="text-sm text-gray-600 mt-1">
                                Anda akan datang ke toko untuk mengambil sepatu
                            </p>
                        </div>
                    </div>

                    <!-- Form Tanggal & Jam (Hidden initially) -->
                    <div id="formAmbilSendiri" class="hidden mt-4 space-y-3 pl-7">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Tanggal Pengambilan <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="date" 
                                id="pickupDate" 
                                min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Jam Pengambilan <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="time" 
                                id="pickupTime" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                            >
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="fas fa-info-circle mr-1"></i>
                                Jam operasional: 09:00 - 20:00
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Diantar -->
                <div class="border-2 rounded-xl p-4 cursor-pointer hover:border-purple-500 transition" id="optionDiantar" onclick="selectPickupMethod('diantar')">
                    <div class="flex items-start">
                        <input type="radio" name="pickup_method" value="diantar" id="radioDiantar" class="mt-1 mr-3">
                        <div class="flex-1">
                            <label for="radioDiantar" class="font-semibold text-gray-800 cursor-pointer flex items-center">
                                <i class="fas fa-shipping-fast text-green-600 mr-2"></i>
                                Diantar
                            </label>
                            <p class="text-sm text-gray-600 mt-1">
                                Sepatu akan diantarkan ke alamat Anda
                            </p>
                        </div>
                    </div>

                    <!-- Form Alamat (Hidden initially, optional) -->
                    <div id="formDiantar" class="hidden mt-4 pl-7">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Alamat Pengantaran (Opsional)
                            </label>
                            <textarea 
                                id="alamatAntar" 
                                rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                placeholder="Masukkan alamat jika berbeda dengan alamat di profil..."
                            ></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 border-t bg-gray-50 flex justify-end space-x-3">
            <button 
                onclick="closePickupModal()"
                class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 transition"
            >
                Batal
            </button>
            <button 
                onclick="submitPickupMethod()"
                id="btnSubmitPickup"
                class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition disabled:bg-gray-400 disabled:cursor-not-allowed"
            >
                <i class="fas fa-check mr-2"></i>Simpan Pilihan
            </button>
        </div>
    </div>
</div>

<script>
let currentBookingId = null;

function toggleDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('hidden');
}

// Toggle customer notification
function toggleCustomerNotification() {
    const dropdown = document.getElementById('customerNotifDropdown');
    dropdown.classList.toggle('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('userDropdown');
    const notifButton = document.getElementById('customerNotifButton');
    const notifDropdown = document.getElementById('customerNotifDropdown');
    const button = event.target.closest('button');
    
    // Close user dropdown
    if (!button && !dropdown.contains(event.target)) {
        dropdown.classList.add('hidden');
    }
    
    // Close notification dropdown
    if (notifButton && !notifButton.contains(event.target) && !notifDropdown.contains(event.target)) {
        notifDropdown.classList.add('hidden');
    }
});

// Show foto selesai modal
function showFotoSelesai(fotoFilename, bookingId) {
    const modal = document.getElementById('modalFotoHasil');
    const image = document.getElementById('modalFotoImage');
    const bookingIdText = document.getElementById('modalBookingId');
    
    // Set booking ID
    bookingIdText.textContent = 'Booking ID: ' + bookingId;
    
    // Set image source - gunakan route FileServe controller
    image.src = '<?= base_url() ?>/uploads/selesai/' + fotoFilename;
    
    // Show modal
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

// Close foto modal
function closeFotoModal() {
    const modal = document.getElementById('modalFotoHasil');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Open pickup method modal
function openPickupModal(bookingId, bookingCode) {
    currentBookingId = bookingId;
    document.getElementById('pickupBookingId').textContent = 'Booking ID: ' + bookingCode;
    document.getElementById('modalPickupMethod').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    // Reset form
    document.querySelectorAll('input[name="pickup_method"]').forEach(radio => radio.checked = false);
    document.getElementById('formAmbilSendiri').classList.add('hidden');
    document.getElementById('formDiantar').classList.add('hidden');
    document.getElementById('pickupDate').value = '';
    document.getElementById('pickupTime').value = '';
    document.getElementById('alamatAntar').value = '';
    document.getElementById('pickupAlertContainer').innerHTML = '';
}

// Close pickup modal
function closePickupModal() {
    document.getElementById('modalPickupMethod').classList.add('hidden');
    document.body.style.overflow = 'auto';
    currentBookingId = null;
}

// Select pickup method
function selectPickupMethod(method) {
    document.getElementById('radio' + (method === 'ambil_sendiri' ? 'AmbilSendiri' : 'Diantar')).checked = true;
    
    if (method === 'ambil_sendiri') {
        document.getElementById('formAmbilSendiri').classList.remove('hidden');
        document.getElementById('formDiantar').classList.add('hidden');
        document.getElementById('optionAmbilSendiri').classList.add('border-purple-500', 'bg-purple-50');
        document.getElementById('optionDiantar').classList.remove('border-purple-500', 'bg-purple-50');
    } else {
        document.getElementById('formDiantar').classList.remove('hidden');
        document.getElementById('formAmbilSendiri').classList.add('hidden');
        document.getElementById('optionDiantar').classList.add('border-purple-500', 'bg-purple-50');
        document.getElementById('optionAmbilSendiri').classList.remove('border-purple-500', 'bg-purple-50');
    }
}

// Submit pickup method
async function submitPickupMethod() {
    const selectedMethod = document.querySelector('input[name="pickup_method"]:checked');
    
    if (!selectedMethod) {
        showPickupAlert('error', 'Silakan pilih metode pengambilan');
        return;
    }
    
    const method = selectedMethod.value;
    const submitBtn = document.getElementById('btnSubmitPickup');
    const originalBtnText = submitBtn.innerHTML;
    
    let data = {
        pickup_method: method
    };
    
    // Validasi untuk ambil sendiri
    if (method === 'ambil_sendiri') {
        const pickupDate = document.getElementById('pickupDate').value;
        const pickupTime = document.getElementById('pickupTime').value;
        
        if (!pickupDate || !pickupTime) {
            showPickupAlert('error', 'Tanggal dan jam pengambilan harus diisi');
            return;
        }
        
        data.pickup_date = pickupDate;
        data.pickup_time = pickupTime;
    } else {
        // Untuk diantar, alamat opsional
        const alamat = document.getElementById('alamatAntar').value;
        if (alamat) {
            data.alamat_antar = alamat;
        }
    }
    
    // Disable button
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
    
    try {
        const response = await fetch(`<?= base_url('api/customer/bookings') ?>/${currentBookingId}/pickup`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (response.ok && result.status === 'success') {
            showPickupAlert('success', result.message);
            
            // Reload page after 2 seconds
            setTimeout(() => {
                window.location.reload();
            }, 2000);
        } else {
            showPickupAlert('error', result.message || 'Gagal menyimpan pilihan');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
        }
    } catch (error) {
        console.error('Error:', error);
        showPickupAlert('error', 'Terjadi kesalahan koneksi');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
    }
}

// Show alert in pickup modal
function showPickupAlert(type, message) {
    const container = document.getElementById('pickupAlertContainer');
    
    let bgColor, icon, textColor;
    if (type === 'success') {
        bgColor = 'bg-green-50 border-green-200';
        icon = 'fa-check-circle';
        textColor = 'text-green-800';
    } else {
        bgColor = 'bg-red-50 border-red-200';
        icon = 'fa-exclamation-circle';
        textColor = 'text-red-800';
    }
    
    container.innerHTML = `
        <div class="mb-4 p-4 rounded-lg border ${bgColor} ${textColor}">
            <div class="flex items-start">
                <i class="fas ${icon} mt-1 mr-3"></i>
                <div class="flex-1">${message}</div>
            </div>
        </div>
    `;
    
    // Auto hide after 5 seconds
    setTimeout(() => {
        container.innerHTML = '';
    }, 5000);
}

// Show alasan reject modal (BARU)
function showAlasanReject(alasan) {
    alert('❌ Booking Ditolak\n\nAlasan:\n' + alasan);
}

// Alternatif dengan modal yang lebih bagus (optional)
function showAlasanRejectModal(alasan) {
    // Create modal element
    const modalHTML = `
        <div id="modalAlasanReject" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
                <div class="p-6 border-b">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-red-600">
                            <i class="fas fa-times-circle mr-2"></i>Booking Ditolak
                        </h3>
                        <button onclick="closeAlasanRejectModal()" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-sm font-semibold text-gray-700 mb-2">Alasan Penolakan:</p>
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <p class="text-gray-800">${alasan}</p>
                    </div>
                </div>
                <div class="p-6 border-t">
                    <button onclick="closeAlasanRejectModal()" class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700">
                        OK, Saya Mengerti
                    </button>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    document.body.style.overflow = 'hidden';
}

function closeAlasanRejectModal() {
    const modal = document.getElementById('modalAlasanReject');
    if (modal) {
        modal.remove();
        document.body.style.overflow = 'auto';
    }
}

// Close modal when clicking outside
document.getElementById('modalFotoHasil').addEventListener('click', function(e) {
    if (e.target === this) {
        closeFotoModal();
    }
});

// Close with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeFotoModal();
    }
});
</script>

<?= view('layouts/footer') ?>
