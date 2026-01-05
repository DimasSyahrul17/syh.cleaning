<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SYH.CLEANING - Setup Checker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 to-pink-600 text-white p-8 rounded-t-xl">
                <h1 class="text-3xl font-bold mb-2">🔍 Setup Checker</h1>
                <p class="text-purple-100">SYH.CLEANING - Sistem Booking Cuci Sepatu</p>
            </div>

            <!-- Checks Container -->
            <div class="bg-white rounded-b-xl shadow-lg p-8">
                
                <?php
                // ==============================================
                // PHP VERSION CHECK
                // ==============================================
                $phpVersion = phpversion();
                $phpOk = version_compare($phpVersion, '8.1.0', '>=');
                ?>
                <div class="mb-6 p-4 rounded-lg <?= $phpOk ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' ?>">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-bold <?= $phpOk ? 'text-green-800' : 'text-red-800' ?>">
                                <?= $phpOk ? '✅' : '❌' ?> PHP Version
                            </h3>
                            <p class="text-sm <?= $phpOk ? 'text-green-600' : 'text-red-600' ?>">
                                Versi saat ini: <strong><?= $phpVersion ?></strong>
                                <?= $phpOk ? '(OK)' : '(Minimal: 8.1.0)' ?>
                            </p>
                        </div>
                    </div>
                </div>

                <?php
                // ==============================================
                // REQUIRED EXTENSIONS CHECK
                // ==============================================
                $requiredExtensions = [
                    'intl' => 'Internationalization Functions',
                    'mbstring' => 'Multibyte String',
                    'mysqli' => 'MySQL Improved',
                    'json' => 'JSON Functions',
                    'curl' => 'cURL Support'
                ];

                foreach ($requiredExtensions as $ext => $name) {
                    $loaded = extension_loaded($ext);
                ?>
                    <div class="mb-6 p-4 rounded-lg <?= $loaded ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' ?>">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-bold <?= $loaded ? 'text-green-800' : 'text-red-800' ?>">
                                    <?= $loaded ? '✅' : '❌' ?> PHP Extension: <?= $name ?>
                                </h3>
                                <p class="text-sm <?= $loaded ? 'text-green-600' : 'text-red-600' ?>">
                                    <?= $ext ?> <?= $loaded ? 'sudah terinstall' : 'belum terinstall' ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php } ?>

                <?php
                // ==============================================
                // DATABASE CONNECTION CHECK
                // ==============================================
                $dbHost = 'localhost';
                $dbUser = 'root';
                $dbPass = '';
                $dbName = 'syh_cleaning';
                
                $dbConnected = false;
                $dbExists = false;
                $tablesExist = false;
                
                try {
                    $conn = @new mysqli($dbHost, $dbUser, $dbPass);
                    if ($conn->connect_error) {
                        throw new Exception($conn->connect_error);
                    }
                    $dbConnected = true;
                    
                    // Check if database exists
                    $result = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$dbName'");
                    if ($result && $result->num_rows > 0) {
                        $dbExists = true;
                        
                        // Check if tables exist
                        $conn->select_db($dbName);
                        $result = $conn->query("SHOW TABLES");
                        if ($result && $result->num_rows >= 3) {
                            $tablesExist = true;
                        }
                    }
                    
                    $conn->close();
                } catch (Exception $e) {
                    $dbError = $e->getMessage();
                }
                ?>

                <!-- MySQL Connection -->
                <div class="mb-6 p-4 rounded-lg <?= $dbConnected ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' ?>">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-bold <?= $dbConnected ? 'text-green-800' : 'text-red-800' ?>">
                                <?= $dbConnected ? '✅' : '❌' ?> MySQL Connection
                            </h3>
                            <p class="text-sm <?= $dbConnected ? 'text-green-600' : 'text-red-600' ?>">
                                <?= $dbConnected ? 'Koneksi ke MySQL berhasil' : 'Tidak dapat koneksi ke MySQL' ?>
                            </p>
                            <?php if (!$dbConnected && isset($dbError)) : ?>
                                <p class="text-xs text-red-500 mt-1"><?= $dbError ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Database Exists -->
                <div class="mb-6 p-4 rounded-lg <?= $dbExists ? 'bg-green-50 border border-green-200' : 'bg-yellow-50 border border-yellow-200' ?>">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-bold <?= $dbExists ? 'text-green-800' : 'text-yellow-800' ?>">
                                <?= $dbExists ? '✅' : '⚠️' ?> Database: <?= $dbName ?>
                            </h3>
                            <p class="text-sm <?= $dbExists ? 'text-green-600' : 'text-yellow-600' ?>">
                                <?= $dbExists ? 'Database sudah dibuat' : 'Database belum dibuat' ?>
                            </p>
                            <?php if (!$dbExists) : ?>
                                <p class="text-xs text-yellow-600 mt-1">Jalankan: CREATE DATABASE syh_cleaning;</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Tables Check -->
                <div class="mb-6 p-4 rounded-lg <?= $tablesExist ? 'bg-green-50 border border-green-200' : 'bg-yellow-50 border border-yellow-200' ?>">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-bold <?= $tablesExist ? 'text-green-800' : 'text-yellow-800' ?>">
                                <?= $tablesExist ? '✅' : '⚠️' ?> Database Tables
                            </h3>
                            <p class="text-sm <?= $tablesExist ? 'text-green-600' : 'text-yellow-600' ?>">
                                <?= $tablesExist ? 'Tables sudah di-import' : 'Tables belum di-import' ?>
                            </p>
                            <?php if (!$tablesExist) : ?>
                                <p class="text-xs text-yellow-600 mt-1">Import file: database/syh_cleaning.sql</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php
                // ==============================================
                // WRITABLE FOLDERS CHECK
                // ==============================================
                $writableFolders = [
                    '../writable/cache',
                    '../writable/logs',
                    '../writable/session',
                    '../writable/uploads'
                ];

                foreach ($writableFolders as $folder) {
                    $exists = is_dir($folder);
                    $writable = $exists && is_writable($folder);
                ?>
                    <div class="mb-6 p-4 rounded-lg <?= $writable ? 'bg-green-50 border border-green-200' : 'bg-yellow-50 border border-yellow-200' ?>">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-bold <?= $writable ? 'text-green-800' : 'text-yellow-800' ?>">
                                    <?= $writable ? '✅' : '⚠️' ?> Folder: <?= basename($folder) ?>
                                </h3>
                                <p class="text-sm <?= $writable ? 'text-green-600' : 'text-yellow-600' ?>">
                                    <?= $writable ? 'Writable' : 'Tidak writable atau tidak ada' ?>
                                </p>
                                <?php if (!$writable) : ?>
                                    <p class="text-xs text-yellow-600 mt-1">Path: <?= $folder ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php } ?>

                <?php
                // ==============================================
                // .ENV FILE CHECK
                // ==============================================
                $envExists = file_exists('../.env');
                ?>
                <div class="mb-6 p-4 rounded-lg <?= $envExists ? 'bg-green-50 border border-green-200' : 'bg-yellow-50 border border-yellow-200' ?>">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-bold <?= $envExists ? 'text-green-800' : 'text-yellow-800' ?>">
                                <?= $envExists ? '✅' : '⚠️' ?> Environment File (.env)
                            </h3>
                            <p class="text-sm <?= $envExists ? 'text-green-600' : 'text-yellow-600' ?>">
                                <?= $envExists ? 'File .env sudah ada' : 'File .env belum dibuat' ?>
                            </p>
                            <?php if (!$envExists) : ?>
                                <p class="text-xs text-yellow-600 mt-1">Copy file 'env' menjadi '.env'</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php
                // ==============================================
                // OVERALL STATUS
                // ==============================================
                $allOk = $phpOk && $dbConnected && $dbExists && $tablesExist && $envExists;
                ?>

                <div class="mt-8 p-6 rounded-lg <?= $allOk ? 'bg-green-100 border-2 border-green-400' : 'bg-yellow-100 border-2 border-yellow-400' ?>">
                    <h2 class="text-2xl font-bold <?= $allOk ? 'text-green-800' : 'text-yellow-800' ?> mb-2">
                        <?= $allOk ? '🎉 Semua OK!' : '⚠️ Ada yang perlu diperbaiki' ?>
                    </h2>
                    <?php if ($allOk) : ?>
                        <p class="<?= $allOk ? 'text-green-700' : 'text-yellow-700' ?> mb-4">
                            Sistem siap digunakan! Jalankan server dengan perintah:
                        </p>
                        <div class="bg-gray-800 text-green-400 p-3 rounded font-mono text-sm">
                            php spark serve
                        </div>
                        <p class="text-green-700 mt-4">
                            Server akan berjalan di: <a href="http://localhost:8080" class="font-bold underline" target="_blank">http://localhost:8080</a>
                        </p>
                    <?php else : ?>
                        <p class="<?= $allOk ? 'text-green-700' : 'text-yellow-700' ?>">
                            Perbaiki item yang ditandai ⚠️ atau ❌ di atas sebelum menjalankan sistem.
                        </p>
                    <?php endif; ?>
                </div>

                <!-- Quick Links -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="../README_PROJECT.md" class="block p-4 bg-purple-50 hover:bg-purple-100 rounded-lg border border-purple-200 transition">
                        <h4 class="font-bold text-purple-800 mb-1">📖 README</h4>
                        <p class="text-sm text-purple-600">Setup & Installation Guide</p>
                    </a>
                    <a href="../API_DOCUMENTATION.md" class="block p-4 bg-pink-50 hover:bg-pink-100 rounded-lg border border-pink-200 transition">
                        <h4 class="font-bold text-pink-800 mb-1">📚 API Docs</h4>
                        <p class="text-sm text-pink-600">Complete API Reference</p>
                    </a>
                    <a href="../QUICK_START.md" class="block p-4 bg-blue-50 hover:bg-blue-100 rounded-lg border border-blue-200 transition">
                        <h4 class="font-bold text-blue-800 mb-1">🚀 Quick Start</h4>
                        <p class="text-sm text-blue-600">Testing Guide</p>
                    </a>
                </div>

                <!-- Footer -->
                <div class="mt-8 text-center text-gray-500 text-sm">
                    <p>SYH.CLEANING - Sistem Booking Cuci Sepatu</p>
                    <p class="mt-1">Proyek PKL dengan CodeIgniter 4</p>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
