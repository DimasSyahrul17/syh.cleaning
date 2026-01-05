-- =====================================================
-- DATABASE SISTEM BOOKING CUCI SEPATU - SYH.CLEANING
-- Framework: CodeIgniter 4
-- Database: MySQL (Laragon)
-- =====================================================

CREATE DATABASE IF NOT EXISTS syh_cleaning CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE syh_cleaning;

-- =====================================================
-- TABEL USERS (Admin & Customer)
-- =====================================================
CREATE TABLE users (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NULL,
    no_hp VARCHAR(15) NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_email (email),
    UNIQUE KEY unique_no_hp (no_hp),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABEL SERVICES (Layanan Cuci Sepatu)
-- =====================================================
CREATE TABLE services (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    deskripsi TEXT NULL,
    harga DECIMAL(10,2) NOT NULL,
    estimasi_hari INT(3) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nama (nama_layanan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABEL BOOKINGS (Pesanan Customer)
-- =====================================================
CREATE TABLE bookings (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) UNSIGNED NOT NULL,
    service_id INT(11) UNSIGNED NOT NULL,
    jumlah_sepatu INT(3) NOT NULL DEFAULT 1,
    tanggal_masuk DATE NOT NULL,
    catatan TEXT NULL,
    status ENUM('Menunggu Konfirmasi', 'Diterima', 'Proses', 'Selesai', 'Diambil', 'Dibatalkan') DEFAULT 'Menunggu Konfirmasi',
    total_harga DECIMAL(10,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_service (service_id),
    INDEX idx_status (status),
    INDEX idx_tanggal (tanggal_masuk)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- INSERT DATA ADMIN DEFAULT
-- Password: admin123 (sudah di-hash dengan password_hash)
-- =====================================================
INSERT INTO users (nama, email, no_hp, password, role) VALUES 
('Administrator', 'admin@syhcleaning.com', '081234567890', '$2y$10$Kc6wOaesnL4.XzLpOn6s/OQMMTgpd9nKm2oZM0BKC0rLSK9Vyg9Fy', 'admin');

-- =====================================================
-- INSERT DATA LAYANAN (SERVICES)
-- =====================================================
INSERT INTO services (nama_layanan, deskripsi, harga, estimasi_hari) VALUES 
('Fast Cleaning', 'Layanan cuci cepat untuk sepatu Anda yang butuh bersih segera', 30000.00, 1),
('Deep Cleaning', 'Pembersihan menyeluruh untuk sepatu yang sangat kotor', 35000.00, 3),
('White Shoes', 'Treatment khusus untuk sepatu putih agar kembali bersih cemerlang', 40000.00, 3),
('Suede Treatment', 'Perawatan khusus untuk material suede agar tetap lembut dan awet', 45000.00, 4),
('Unyellowing', 'Menghilangkan warna kuning pada sol sepatu putih Anda', 50000.00, 5);

-- =====================================================
-- INSERT DATA CUSTOMER DUMMY (untuk testing)
-- Password: customer123 (sudah di-hash dengan password_hash)
-- =====================================================
INSERT INTO users (nama, email, no_hp, password, role) VALUES 
('John Doe', 'john@email.com', '081234567891', '$2y$10$YppgNJa94riYQvm5ZGt9/ehjL.1RuN/Sw53T4R1ySWOFeXp1pT5AO', 'customer'),
('Jane Smith', 'jane@email.com', '081234567892', '$2y$10$YppgNJa94riYQvm5ZGt9/ehjL.1RuN/Sw53T4R1ySWOFeXp1pT5AO', 'customer');

-- =====================================================
-- INSERT DATA BOOKING DUMMY (untuk testing)
-- =====================================================
INSERT INTO bookings (user_id, service_id, jumlah_sepatu, tanggal_masuk, catatan, status, total_harga) VALUES 
(2, 1, 2, '2025-01-15', 'Sepatu sneakers putih', 'Selesai', 60000.00),
(2, 2, 1, '2025-01-20', 'Urgent, besok pagi', 'Proses', 35000.00),
(3, 3, 3, '2025-01-22', 'Sepatu hiking sangat kotor', 'Menunggu Konfirmasi', 120000.00);

-- =====================================================
-- VIEWS UNTUK LAPORAN (Optional)
-- =====================================================
CREATE OR REPLACE VIEW view_bookings_detail AS
SELECT 
    b.id,
    b.user_id,
    u.nama AS nama_customer,
    u.email AS email_customer,
    u.no_hp AS no_hp_customer,
    b.service_id,
    s.nama_layanan,
    s.harga AS harga_satuan,
    b.jumlah_sepatu,
    b.tanggal_masuk,
    b.catatan,
    b.status,
    b.total_harga,
    b.created_at,
    b.updated_at
FROM bookings b
JOIN users u ON b.user_id = u.id
JOIN services s ON b.service_id = s.id
ORDER BY b.created_at DESC;

-- =====================================================
-- QUERY UNTUK CEK DATA
-- =====================================================
-- SELECT * FROM users;
-- SELECT * FROM services;
-- SELECT * FROM bookings;
-- SELECT * FROM view_bookings_detail;
