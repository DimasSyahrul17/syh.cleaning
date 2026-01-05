<?= view('layouts/header') ?>

<div class="flex h-screen bg-gray-50">
    <!-- Sidebar -->
    <?= view('admin/partials/sidebar', ['active' => 'laporan']) ?>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Header -->
        <header class="bg-white shadow-sm z-10">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Laporan & Statistik</h2>
                        <p class="text-gray-600 text-sm">Analisis performa bisnis</p>
                    </div>
                    <button onclick="window.print()" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition">
                        <i class="fas fa-print mr-2"></i>Cetak Laporan
                    </button>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <main class="flex-1 overflow-y-auto p-6">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Total Booking</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-1"><?= $laporan['total_booking'] ?? 0 ?></h3>
                        </div>
                        <div class="bg-purple-100 w-14 h-14 rounded-full flex items-center justify-center">
                            <i class="fas fa-shopping-bag text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Booking Selesai</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-1"><?= $laporan['total_selesai'] ?? 0 ?></h3>
                        </div>
                        <div class="bg-green-100 w-14 h-14 rounded-full flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Total Pendapatan</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-1">Rp <?= number_format($laporan['total_pendapatan'] ?? 0, 0, ',', '.') ?></h3>
                        </div>
                        <div class="bg-purple-100 w-14 h-14 rounded-full flex items-center justify-center">
                            <i class="fas fa-wallet text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Total Customer</p>
                            <h3 class="text-3xl font-bold text-gray-800 mt-1"><?= $total_customers ?></h3>
                        </div>
                        <div class="bg-yellow-100 w-14 h-14 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Breakdown -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-800">Menunggu Konfirmasi</h3>
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-2xl font-bold">
                            <?= $laporan['total_menunggu'] ?? 0 ?>
                        </span>
                    </div>
                    <p class="text-gray-600 text-sm">Booking yang perlu dikonfirmasi</p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-800">Dalam Proses</h3>
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-2xl font-bold">
                            <?= $laporan['total_proses'] ?? 0 ?>
                        </span>
                    </div>
                    <p class="text-gray-600 text-sm">Booking sedang dikerjakan</p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-800">Selesai</h3>
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-2xl font-bold">
                            <?= $laporan['total_selesai'] ?? 0 ?>
                        </span>
                    </div>
                    <p class="text-gray-600 text-sm">Booking yang sudah selesai</p>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="p-6 border-b">
                    <h3 class="text-xl font-bold text-gray-800">Riwayat Booking Terbaru</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Layanan</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jumlah</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach(array_slice($bookings, 0, 10) as $booking): ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    <?= date('d M Y', strtotime($booking['tanggal_masuk'])) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-gray-800"><?= esc($booking['nama']) ?></p>
                                    <p class="text-xs text-gray-500"><?= esc($booking['email']) ?></p>
                                </td>
                                <td class="px-6 py-4 text-gray-700">
                                    <?= esc($booking['nama_layanan']) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                    <?= $booking['jumlah_sepatu'] ?> Pasang
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-800">
                                    Rp <?= number_format($booking['total_harga'], 0, ',', '.') ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php if($booking['status'] == 'Selesai'): ?>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                            <?= $booking['status'] ?>
                                        </span>
                                    <?php elseif($booking['status'] == 'Proses'): ?>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800">
                                            <?= $booking['status'] ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                            Menunggu
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<style>
@media print {
    aside, header button, .no-print {
        display: none !important;
    }
    
    main {
        padding: 0 !important;
    }
}
</style>

<?= view('layouts/footer') ?>
