-- Migration: Tambah Fitur Pilihan Pengambilan Barang
-- Date: 2026-01-05
-- Ketika pesanan selesai, customer dapat memilih:
-- 1. Ambil sendiri (dengan pilihan tanggal & jam pengambilan)
-- 2. Diantar (akan diantarkan ke alamat customer)

ALTER TABLE bookings 
ADD COLUMN pickup_method ENUM('ambil_sendiri', 'diantar', 'belum_dipilih') DEFAULT 'belum_dipilih' COMMENT 'Metode pengambilan barang' AFTER status,
ADD COLUMN pickup_date DATE NULL COMMENT 'Tanggal pengambilan jika pilih ambil_sendiri' AFTER pickup_method,
ADD COLUMN pickup_time TIME NULL COMMENT 'Jam pengambilan jika pilih ambil_sendiri' AFTER pickup_date,
ADD COLUMN alamat_antar TEXT NULL COMMENT 'Alamat pengantaran jika pilih diantar' AFTER pickup_time;

-- Update existing bookings:
-- - Jika status Selesai/Diambil -> set belum_dipilih (biarkan customer pilih nanti)
-- - Lainnya -> tetap belum_dipilih
UPDATE bookings SET pickup_method = 'belum_dipilih' WHERE pickup_method IS NULL;

-- Index untuk performa
CREATE INDEX idx_pickup_method ON bookings(pickup_method);
CREATE INDEX idx_pickup_date ON bookings(pickup_date);

-- Comment untuk dokumentasi:
-- pickup_method:
--   - 'belum_dipilih' = default, customer belum pilih metode pengambilan
--   - 'ambil_sendiri' = customer akan ambil ke toko (wajib isi pickup_date & pickup_time)
--   - 'diantar' = barang akan diantarkan (optional isi alamat_antar, default pakai alamat dari profile)
--
-- Flow:
-- 1. Admin ubah status jadi "Selesai" + upload foto
-- 2. Customer dapat notifikasi
-- 3. Customer pilih metode: ambil sendiri (pilih tanggal & jam) atau diantar
-- 4. Admin lihat pilihan customer di dashboard
-- 5. Jika ambil sendiri: customer datang sesuai jadwal
-- 6. Jika diantar: admin atur pengantaran
-- 7. Status berubah jadi "Diambil" setelah barang diterima customer
