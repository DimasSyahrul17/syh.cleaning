-- ==============================================
-- SYH.CLEANING - ADDITIONAL TEST DATA
-- ==============================================
-- File ini berisi data tambahan untuk testing
-- Jalankan setelah import database utama
-- ==============================================

USE syh_cleaning;

-- ==============================================
-- TAMBAH CUSTOMER UNTUK TESTING
-- ==============================================

-- Customer 3: Maria Garcia
INSERT INTO users (nama, email, no_hp, password, role, created_at, updated_at) 
VALUES (
    'Maria Garcia',
    'maria@email.com',
    '082123456789',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: customer123
    'customer',
    NOW(),
    NOW()
);

-- Customer 4: Budi Santoso
INSERT INTO users (nama, email, no_hp, password, role, created_at, updated_at) 
VALUES (
    'Budi Santoso',
    'budi@email.com',
    '083234567890',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: customer123
    'customer',
    NOW(),
    NOW()
);

-- Customer 5: Siti Nurhaliza
INSERT INTO users (nama, email, no_hp, password, role, created_at, updated_at) 
VALUES (
    'Siti Nurhaliza',
    'siti@email.com',
    '084345678901',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: customer123
    'customer',
    NOW(),
    NOW()
);

-- ==============================================
-- TAMBAH BOOKING UNTUK TESTING LAPORAN
-- ==============================================

-- Booking dari Maria (Fast Cleaning - 3 sepatu)
INSERT INTO bookings (user_id, service_id, jumlah_sepatu, tanggal_masuk, catatan, status, total_harga, created_at, updated_at)
VALUES (
    (SELECT id FROM users WHERE email = 'maria@email.com'),
    1, -- Fast Cleaning
    3,
    '2025-01-10',
    'Sepatu olahraga, cuci bersih',
    'Selesai',
    90000.00,
    '2025-01-08 10:00:00',
    '2025-01-12 15:00:00'
);

-- Booking dari Budi (White Shoes - 2 sepatu)
INSERT INTO bookings (user_id, service_id, jumlah_sepatu, tanggal_masuk, catatan, status, total_harga, created_at, updated_at)
VALUES (
    (SELECT id FROM users WHERE email = 'budi@email.com'),
    3, -- White Shoes
    2,
    '2025-01-12',
    'Sepatu putih kotor kuning',
    'Proses',
    80000.00,
    '2025-01-10 11:30:00',
    '2025-01-12 09:00:00'
);

-- Booking dari Siti (Suede Treatment - 1 sepatu)
INSERT INTO bookings (user_id, service_id, jumlah_sepatu, tanggal_masuk, catatan, status, total_harga, created_at, updated_at)
VALUES (
    (SELECT id FROM users WHERE email = 'siti@email.com'),
    4, -- Suede Treatment
    1,
    '2025-01-14',
    'Sepatu suede coklat, butuh perawatan khusus',
    'Diterima',
    45000.00,
    '2025-01-12 14:00:00',
    '2025-01-13 10:00:00'
);

-- Booking dari Maria lagi (Deep Cleaning - 2 sepatu)
INSERT INTO bookings (user_id, service_id, jumlah_sepatu, tanggal_masuk, catatan, status, total_harga, created_at, updated_at)
VALUES (
    (SELECT id FROM users WHERE email = 'maria@email.com'),
    2, -- Deep Cleaning
    2,
    '2025-01-16',
    'Boots hiking kotor berat',
    'Menunggu Konfirmasi',
    70000.00,
    '2025-01-15 08:30:00',
    '2025-01-15 08:30:00'
);

-- Booking dari John (Unyellowing - 1 sepatu)
INSERT INTO bookings (user_id, service_id, jumlah_sepatu, tanggal_masuk, catatan, status, total_harga, created_at, updated_at)
VALUES (
    (SELECT id FROM users WHERE email = 'john@email.com'),
    5, -- Unyellowing
    1,
    '2025-01-13',
    'Sepatu sole kuning, butuh di-unyellow',
    'Selesai',
    50000.00,
    '2025-01-11 16:00:00',
    '2025-01-14 17:00:00'
);

-- Booking dari Budi (Fast Cleaning - 4 sepatu) - CANCELLED
INSERT INTO bookings (user_id, service_id, jumlah_sepatu, tanggal_masuk, catatan, status, total_harga, created_at, updated_at)
VALUES (
    (SELECT id FROM users WHERE email = 'budi@email.com'),
    1, -- Fast Cleaning
    4,
    '2025-01-09',
    'Sepatu kantor',
    'Dibatalkan',
    120000.00,
    '2025-01-08 13:00:00',
    '2025-01-09 10:00:00'
);

-- ==============================================
-- SUMMARY SETELAH IMPORT
-- ==============================================

SELECT 
    '=== SUMMARY ===' AS info,
    CONCAT('Total Users: ', COUNT(*)) AS total
FROM users
UNION ALL
SELECT 
    'Admin' AS info,
    COUNT(*) AS total
FROM users WHERE role = 'admin'
UNION ALL
SELECT 
    'Customer' AS info,
    COUNT(*) AS total
FROM users WHERE role = 'customer'
UNION ALL
SELECT 
    'Total Services' AS info,
    COUNT(*) AS total
FROM services
UNION ALL
SELECT 
    'Total Bookings' AS info,
    COUNT(*) AS total
FROM bookings;

-- Status Breakdown
SELECT 
    status,
    COUNT(*) AS jumlah,
    SUM(total_harga) AS total_pendapatan
FROM bookings
GROUP BY status
ORDER BY FIELD(status, 'Menunggu Konfirmasi', 'Diterima', 'Proses', 'Selesai', 'Diambil', 'Dibatalkan');

-- ==============================================
-- QUERY UNTUK TESTING
-- ==============================================

-- 1. Cek semua user
-- SELECT id, nama, email, no_hp, role FROM users;

-- 2. Cek semua layanan
-- SELECT * FROM services;

-- 3. Cek semua booking dengan detail
-- SELECT * FROM vw_booking_detail;

-- 4. Cek booking by status
-- SELECT * FROM bookings WHERE status = 'Menunggu Konfirmasi';

-- 5. Laporan pendapatan bulan ini
-- SELECT 
--     COUNT(*) AS total_booking,
--     SUM(total_harga) AS total_pendapatan
-- FROM bookings
-- WHERE status IN ('Selesai', 'Diambil')
-- AND MONTH(created_at) = MONTH(NOW());

-- ==============================================
-- RESET DATA (JANGAN JALANKAN KECUALI PERLU!)
-- ==============================================

-- TRUNCATE bookings;
-- DELETE FROM users WHERE role = 'customer';
-- ALTER TABLE users AUTO_INCREMENT = 2;
-- ALTER TABLE bookings AUTO_INCREMENT = 1;

-- ==============================================
-- END OF ADDITIONAL TEST DATA
-- ==============================================
