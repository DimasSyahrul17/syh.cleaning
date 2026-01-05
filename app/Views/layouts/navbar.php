<!-- Navbar -->
<nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="<?= base_url() ?>" class="flex items-center space-x-3">
                    <img src="<?= base_url('assets/images/SYH.CLEANING.png') ?>" alt="SYH Cleaning Logo" class="h-12 w-12 object-contain rounded-full">
                    <span class="text-2xl font-bold text-gray-800">SYH.CLEANING</span>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-6 items-center">
                <a href="<?= base_url() ?>" class="text-gray-700 hover:text-purple-600 transition">Home</a>
                <a href="<?= base_url() ?>#layanan" class="text-gray-700 hover:text-purple-600 transition">Layanan</a>
                <a href="<?= base_url('login') ?>" class="text-gray-700 hover:text-purple-600 transition">Login</a>
                <a href="<?= base_url('register') ?>" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition">Register</a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button onclick="toggleMobileMenu()" class="text-gray-700 hover:text-purple-600">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden pb-4">
            <a href="<?= base_url() ?>" class="block py-2 text-gray-700 hover:text-purple-600">Home</a>
            <a href="<?= base_url() ?>#layanan" class="block py-2 text-gray-700 hover:text-purple-600">Layanan</a>
            <a href="<?= base_url('login') ?>" class="block py-2 text-gray-700 hover:text-purple-600">Login</a>
            <a href="<?= base_url('register') ?>" class="block py-2 text-gray-700 hover:text-purple-600">Register</a>
        </div>
    </div>
</nav>
