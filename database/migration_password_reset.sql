-- =====================================================
-- MIGRATION: PASSWORD RESET FUNCTIONALITY
-- =====================================================
-- Tabel untuk menyimpan token reset password

CREATE TABLE IF NOT EXISTS password_resets (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Token akan expire setelah 1 jam
-- Validasi akan dilakukan di aplikasi level
