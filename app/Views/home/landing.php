<?= view('layouts/header') ?>
<?= view('layouts/navbar') ?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white py-20">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div>
                <div class="flex items-center mb-6">
                    <img src="<?= base_url('assets/images/SYH.CLEANING.png') ?>" alt="SYH Cleaning Logo" class="h-32 w-32 object-contain mr-4">
                    <div>
                        <h2 class="text-3xl font-bold">SYH.CLEANING</h2>
                        <p class="text-purple-200">Professional Shoe Care</p>
                    </div>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Sepatu Bersih, Percaya Diri Maksimal</h1>
                <p class="text-lg mb-6 text-purple-100">Jasa cuci sepatu profesional dengan kualitas terbaik dan harga terjangkau. FREE DELIVERY untuk kenyamanan Anda!</p>
                <div class="flex space-x-4">
                    <a href="<?= base_url('register') ?>" class="bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-purple-50 transition">
                        Mulai Booking
                    </a>
                    <a href="#layanan" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition">
                        Lihat Layanan
                    </a>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8">
                    <i class="fas fa-shoe-prints text-9xl text-white/50"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="layanan" class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Layanan Kami</h2>
            <p class="text-gray-600">Pilih layanan sesuai kebutuhan sepatu Anda</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php 
            $icons = [
                'Fast Cleaning' => ['icon' => 'fa-bolt', 'color' => 'text-yellow-600', 'bg' => 'bg-yellow-100'],
                'Deep Cleaning' => ['icon' => 'fa-spray-can', 'color' => 'text-blue-600', 'bg' => 'bg-blue-100'],
                'White Shoes' => ['icon' => 'fa-shoe-prints', 'color' => 'text-gray-700', 'bg' => 'bg-gray-100'],
                'Suede Treatment' => ['icon' => 'fa-brush', 'color' => 'text-purple-600', 'bg' => 'bg-purple-100'],
                'Unyellowing' => ['icon' => 'fa-magic', 'color' => 'text-green-600', 'bg' => 'bg-green-100']
            ];
            
            foreach($services as $service): 
                $icon = $icons[$service['nama_layanan']] ?? ['icon' => 'fa-shoe-prints', 'color' => 'text-blue-600', 'bg' => 'bg-blue-100'];
            ?>
            <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition transform hover:-translate-y-2">
                <div class="<?= $icon['bg'] ?> w-16 h-16 rounded-full flex items-center justify-center mb-4">
                    <i class="fas <?= $icon['icon'] ?> <?= $icon['color'] ?> text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2"><?= esc($service['nama_layanan']) ?></h3>
                <p class="text-gray-600 mb-4"><?= esc($service['deskripsi']) ?></p>
                <div class="text-2xl font-bold text-purple-600 mb-4">Rp <?= number_format($service['harga'], 0, ',', '.') ?></div>
                <ul class="text-sm text-gray-600 space-y-2 mb-4">
                    <li><i class="fas fa-check text-green-500 mr-2"></i>Estimasi <?= $service['estimasi_hari'] ?> hari</li>
                    <li><i class="fas fa-check text-green-500 mr-2"></i><?= $service['nama_layanan'] == 'Fast Cleaning' ? 'Prioritas pengerjaan' : 'Pembersihan intensif' ?></li>
                    <li><i class="fas fa-check text-green-500 mr-2"></i><?= $service['nama_layanan'] == 'Fast Cleaning' ? 'Free delivery' : 'Hasil maksimal' ?></li>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="bg-gray-100 py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Mengapa Pilih Kami?</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="bg-purple-600 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Kualitas Terjamin</h3>
                <p class="text-gray-600">Menggunakan produk pembersih berkualitas dan aman untuk sepatu</p>
            </div>

            <div class="text-center">
                <div class="bg-purple-600 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-clock text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Proses Cepat</h3>
                <p class="text-gray-600">Pengerjaan tepat waktu sesuai estimasi yang dijanjikan</p>
            </div>

            <div class="text-center">
                <div class="bg-purple-600 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-tags text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Harga Terjangkau</h3>
                <p class="text-gray-600">Harga ramah di kantong dengan hasil profesional</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-purple-600 text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Siap Membuat Sepatu Anda Bersih?</h2>
        <p class="text-lg mb-8 text-purple-100">Daftar sekarang dan dapatkan layanan cuci sepatu terbaik</p>
        <a href="<?= base_url('register') ?>" class="bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-purple-50 transition inline-block">
            Daftar Sekarang
        </a>
    </div>
</section>

<?= view('layouts/footer') ?>
