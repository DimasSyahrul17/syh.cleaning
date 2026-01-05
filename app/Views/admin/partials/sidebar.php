<aside class="w-64 bg-gradient-to-b from-purple-600 to-purple-800 text-white flex-shrink-0 hidden md:block">
    <div class="p-6">
        <div class="flex items-center space-x-2 mb-8">
            <i class="fas fa-shoe-prints text-2xl"></i>
            <h1 class="text-xl font-bold">SYH Cleaning</h1>
        </div>
        
        <nav class="space-y-2">
            <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/30 transition <?= (isset($active) && $active == 'dashboard') ? 'bg-white/20' : '' ?>">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?= base_url('admin/layanan') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/30 transition <?= (isset($active) && $active == 'layanan') ? 'bg-white/20' : '' ?>">
                <i class="fas fa-th-large"></i>
                <span>Layanan</span>
            </a>
            <a href="<?= base_url('admin/booking') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/30 transition <?= (isset($active) && $active == 'booking') ? 'bg-white/20' : '' ?>">
                <i class="fas fa-shopping-bag"></i>
                <span>Booking</span>
            </a>
            <a href="<?= base_url('admin/customers') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/30 transition <?= (isset($active) && $active == 'customers') ? 'bg-white/20' : '' ?>">
                <i class="fas fa-users"></i>
                <span>Customers</span>
            </a>
            <a href="<?= base_url('admin/laporan') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/30 transition <?= (isset($active) && $active == 'laporan') ? 'bg-white/20' : '' ?>">
                <i class="fas fa-chart-bar"></i>
                <span>Laporan</span>
            </a>
            <a href="<?= base_url('admin/profile') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/30 transition <?= (isset($active) && $active == 'profile') ? 'bg-white/20' : '' ?>">
                <i class="fas fa-user-circle"></i>
                <span>Profil</span>
            </a>
            <a href="<?= base_url('logout') ?>" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-red-500/30 transition mt-8">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </nav>
    </div>

    <!-- Admin Info -->
    <div class="absolute bottom-0 w-64 p-6 border-t border-white/20">
        <div class="flex items-center space-x-3">
            <div class="bg-white/20 w-10 h-10 rounded-full flex items-center justify-center">
                <i class="fas fa-user-shield"></i>
            </div>
            <div>
                <p class="font-semibold">Admin</p>
                <p class="text-xs text-purple-200">Administrator</p>
            </div>
        </div>
    </div>
</aside>
