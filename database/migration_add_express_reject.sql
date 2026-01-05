-- Migration: Tambah fitur Express Delivery & Reject Booking
-- Date: 2025-12-31

-- Tambah kolom untuk express delivery dan reject
ALTER TABLE bookings 
ADD COLUMN deadline_hari TINYINT DEFAULT 3 COMMENT 'Deadline pengerjaan dalam hari (1=express, 2=fast, 3=normal)' AFTER estimasi_selesai,
ADD COLUMN biaya_express INT DEFAULT 0 COMMENT 'Biaya tambahan express delivery' AFTER total_harga,
ADD COLUMN alasan_reject TEXT NULL COMMENT 'Alasan admin menolak booking' AFTER status;

-- Update existing bookings dengan default 3 hari
UPDATE bookings SET deadline_hari = 3 WHERE deadline_hari IS NULL;

-- Comment untuk dokumentasi
-- Status: pending = menunggu konfirmasi
-- Status: rejected = ditolak dengan alasan di alasan_reject
-- Status: dikonfirmasi, dikerjakan, selesai = normal flow
