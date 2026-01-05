# USER FLOW - SYH CLEANING SYSTEM
## Panduan Membuat di Draw.io

---

## 🎨 LEGEND / PETUNJUK GAMBAR

### Shape Types:
- **Oval (Lonjong)** = Start / End
- **Rectangle (Kotak)** = Proses / Action
- **Diamond (Belah Ketupat)** = Decision / Pilihan
- **Parallelogram (Jajar Genjang)** = Input / Output Data

### Warna:
- **Hijau** = Start
- **Merah** = End
- **Biru** = Proses Normal
- **Kuning** = Decision/Pilihan
- **Abu-abu** = Input Form

### Arrow (Panah):
- Gunakan panah biasa untuk flow normal
- Label panah dengan [Ya], [Tidak], [Pilihan A], dll jika ada kondisi

---

## FLOW 1: CUSTOMER REGISTER & LOGIN

### Nodes:
```
1. START (Oval - Hijau)
   └─► 2. Buka Website Landing Page (Rectangle - Biru)
       └─► 3. User Sudah Punya Akun? (Diamond - Kuning)
           ├─► [Ya] → 9. Klik Login (Rectangle - Biru)
           └─► [Tidak] → 4. Klik Register (Rectangle - Biru)
                         └─► 5. Form Register (Parallelogram - Abu)
                             • Nama Lengkap
                             • Email
                             • No HP/WA
                             • Password
                             └─► 6. Submit Register (Rectangle - Biru)
                                 └─► 7. Validasi Data (Diamond - Kuning)
                                     ├─► [✓ Valid] → 8. Akun Dibuat, Redirect ke Login (Rectangle - Biru)
                                     └─► [✗ Error] → Tampil Error, Coba Lagi (Rectangle - Orange)
                                                     └─► (Loop kembali ke 5)

9. Klik Login (Rectangle - Biru)
   └─► 10. Form Login (Parallelogram - Abu)
       • Email
       • Password
       └─► 11. Submit Login (Rectangle - Biru)
           └─► 12. Validasi Kredensial (Diamond - Kuning)
               ├─► [✓ Valid] → 13. Login Sukses, Set Session (Rectangle - Biru)
               │               └─► 14. Redirect ke Customer Dashboard (Rectangle - Biru)
               │                   └─► 15. END (Oval - Merah)
               └─► [✗ Error] → Error Login, Coba Lagi (Rectangle - Orange)
                               └─► (Loop kembali ke 10)
```

---

## FLOW 2: CUSTOMER BUAT BOOKING BARU

### Nodes:
```
1. START - Customer Sudah Login (Oval - Hijau)
   └─► 2. Dashboard Customer (Rectangle - Biru)
       └─► 3. Klik "Booking Baru" (Rectangle - Biru)
           └─► 4. Halaman Form Booking (Rectangle - Biru)
               └─► 5. Pilih Layanan (Parallelogram - Abu)
                   ○ Fast Cleaning - Rp 15.000
                   ○ Deep Cleaning - Rp 20.000
                   ○ White Shoes - Rp 35.000
                   ○ Suede Treatment - Rp 30.000
                   ○ Unyellowing - Rp 35.000
                   └─► 6. Pilih Deadline (Parallelogram - Abu)
                       ○ 3 Hari (Normal) - Gratis
                       ○ 2 Hari (Fast) - Gratis
                       ○ 1 Hari (Express) - +Rp 5.000
                       └─► 7. Input Data Booking (Parallelogram - Abu)
                           • Jumlah Sepatu
                           • Tanggal Masuk
                           • Catatan
                           └─► 8. Upload Foto Sepatu (Rectangle - Biru)
                               └─► 9. Lihat Ringkasan (Rectangle - Biru)
                                   • Total Biaya Base
                                   • Biaya Express
                                   • Total Keseluruhan
                                   └─► 10. Klik "Buat Booking" (Rectangle - Biru)
                                       └─► 11. Validasi Form (Diamond - Kuning)
                                           ├─► [✓] → 12. Simpan ke Database (Rectangle - Biru)
                                           │         Status: "Menunggu Konfirmasi"
                                           │         └─► 13. Tampil Success Alert (Rectangle - Hijau)
                                           │             ID Booking: BKGxxx
                                           │             └─► 14. Redirect ke Dashboard (Rectangle - Biru)
                                           │                 └─► 15. END (Oval - Merah)
                                           └─► [✗] → Tampil Error, Form Tidak Valid (Rectangle - Orange)
                                                     └─► (Loop kembali ke 7)
```

---

## FLOW 3: CUSTOMER LIHAT STATUS BOOKING

### Nodes:
```
1. START - Customer di Dashboard (Oval - Hijau)
   └─► 2. Lihat Tabel Booking (Rectangle - Biru)
       └─► 3. Status Booking Apa? (Diamond - Kuning)
           │
           ├─► [Menunggu Konfirmasi] → 4. Badge Kuning (Rectangle - Kuning)
           │                           "Menunggu Konfirmasi"
           │                           └─► Tunggu Admin Konfirmasi
           │                               └─► END (Oval - Merah)
           │
           ├─► [Ditolak] → 5. Badge Merah "Ditolak" (Rectangle - Merah)
           │               └─► Tampil Alasan Reject (Rectangle - Merah)
           │                   "Maaf, kami sedang penuh pesanan..."
           │                   └─► END (Oval - Merah)
           │
           ├─► [Proses] → 6. Badge Biru "Proses" (Rectangle - Biru)
           │              └─► Sepatu Sedang Dikerjakan
           │                  └─► END (Oval - Merah)
           │
           └─► [Selesai] → 7. Badge Hijau "Selesai" (Rectangle - Hijau)
                           └─► 8. Tombol "Lihat Hasil" (Rectangle - Hijau)
                               └─► 9. Popup Modal Foto Sepatu Selesai (Rectangle - Hijau)
                                   └─► 10. END (Oval - Merah)
```

---

## FLOW 4: CUSTOMER LIHAT NOTIFIKASI

### Nodes:
```
1. START - Customer di Dashboard (Oval - Hijau)
   └─► 2. Klik Icon Lonceng 🔔 (Rectangle - Biru)
       (Badge Merah jika ada notif)
       └─► 3. Dropdown Notifikasi Terbuka (Rectangle - Biru)
           └─► 4. Jenis Notifikasi? (Diamond - Kuning)
               │
               ├─► [Proses] → 5. 🔄 Sepatu Sedang Diproses (Rectangle - Biru)
               │              • BKGxxx
               │              • Layanan
               │              • Tanggal
               │              └─► END (Oval - Merah)
               │
               ├─► [Selesai] → 6. ✅ Sepatu Sudah Selesai! (Rectangle - Hijau)
               │               • BKGxxx
               │               • Layanan
               │               • Tanggal
               │               └─► 7. Tombol "Lihat Foto Hasil" (Rectangle - Hijau)
               │                   └─► 8. Popup Foto Selesai (Rectangle - Hijau)
               │                       └─► END (Oval - Merah)
               │
               └─► [Ditolak] → 9. ❌ Booking Ditolak oleh Admin (Rectangle - Merah)
                               • BKGxxx
                               • Layanan
                               • Tanggal
                               └─► 10. Box Merah - Alasan Penolakan (Rectangle - Merah)
                                   "💬 Alasan: Maaf, kami sedang penuh pesanan..."
                                   └─► END (Oval - Merah)
```

---

## FLOW 5: ADMIN LOGIN

### Nodes:
```
1. START (Oval - Hijau)
   └─► 2. Buka Website /login (Rectangle - Biru)
       └─► 3. Form Login (Parallelogram - Abu)
           • Email
           • Password
           └─► 4. Submit Login (Admin) (Rectangle - Biru)
               └─► 5. Validasi Role = Admin? (Diamond - Kuning)
                   ├─► [✓ Ya] → 6. Login Sukses (Rectangle - Biru)
                   │            Set Session role='admin'
                   │            └─► 7. Redirect ke Admin Dashboard (Rectangle - Biru)
                   │                └─► 8. END (Oval - Merah)
                   │
                   └─► [✗ Tidak] → Error: Bukan Admin atau Wrong Password (Rectangle - Orange)
                                   └─► (Loop kembali ke 3)
```

---

## FLOW 6: ADMIN KELOLA BOOKING

### Nodes:
```
1. START - Admin di Dashboard (Oval - Hijau)
   └─► 2. Lihat Tabel Booking (Rectangle - Biru)
       └─► 3. Status Booking? (Diamond - Kuning)
           │
           ├─► [Menunggu Konfirmasi] → 4. Admin Punya 2 Pilihan (Diamond - Kuning)
           │                           │
           │                           ├─► [1. Konfirmasi] → 5. Klik Dropdown (Rectangle - Biru)
           │                           │                     "Ubah Status → Proses"
           │                           │                     └─► 6. Update DB (Rectangle - Biru)
           │                           │                         Status = "Proses"
           │                           │                         └─► Customer Dapat Notifikasi
           │                           │                             └─► END (Oval - Merah)
           │                           │
           │                           └─► [2. Reject ❌] → 7. Klik "Tolak" Button (Rectangle - Biru)
           │                                                └─► 8. Modal Reject (Rectangle - Orange)
           │                                                    Input: "Alasan Penolakan" (Required)
           │                                                    └─► 9. Submit (Rectangle - Biru)
           │                                                        └─► 10. Update DB (Rectangle - Biru)
           │                                                            Status = "Ditolak"
           │                                                            alasan_reject = "..."
           │                                                            └─► Customer Dapat Notif
           │                                                                └─► END (Oval - Merah)
           │
           └─► [Proses] → 11. Tombol Dropdown (Rectangle - Biru)
                          "Ubah Status"
                          └─► 12. Pilih "Selesai" (Rectangle - Biru)
                              └─► 13. Modal Upload Foto (Rectangle - Biru)
                                  "Upload Foto Bukti Selesai" (Wajib)
                                  └─► 14. Upload Foto Sepatu (Rectangle - Biru)
                                      └─► 15. Submit (Rectangle - Biru)
                                          Status = "Selesai" + Foto
                                          └─► 16. Customer Dapat Notifikasi (Rectangle - Biru)
                                              └─► 17. Refresh Dashboard Admin (Rectangle - Biru)
                                                  └─► 18. END (Oval - Merah)
```

---

## FLOW 7: ADMIN REJECT BOOKING (DETAIL)

### Nodes:
```
1. START - Admin Lihat Booking Baru (Oval - Hijau)
   └─► 2. Booking Status "Menunggu Konfirmasi" (Rectangle - Biru)
       └─► 3. Admin Lihat Detail (Rectangle - Biru)
           • ID Booking
           • Customer Name
           • Layanan
           • Tanggal
           • Foto Sepatu
           └─► 4. Admin Memutuskan (Diamond - Kuning)
               "Tidak Bisa Terima? (Penuh/Sibuk)"
               └─► [Ya, Tolak] → 5. Klik Tombol ❌ Tolak (Rectangle - Biru)
                                 └─► 6. Modal Reject Booking (Rectangle - Orange)
                                     ┌─────────────────────────────┐
                                     │ ❌ Tolak Booking            │
                                     │                             │
                                     │ Berikan alasan penolakan    │
                                     │ untuk [Nama Customer]       │
                                     │                             │
                                     │ [Text Area - Required]      │
                                     │ Alasan Penolakan *          │
                                     │                             │
                                     │ [Batal]  [Tolak Booking]    │
                                     └─────────────────────────────┘
                                     └─► 7. Admin Input Alasan (Parallelogram - Abu)
                                         (Min 1 char)
                                         └─► 8. Klik "Tolak Booking" (Rectangle - Biru)
                                             └─► 9. Validasi Alasan? (Diamond - Kuning)
                                                 ├─► [✓ Valid] → 10. API Call (Rectangle - Biru)
                                                 │               POST /api/admin/bookings/{id}/reject
                                                 │               Body: { alasan_reject: "..." }
                                                 │               └─► 11. Update Database (Rectangle - Biru)
                                                 │                   SET status = 'Ditolak'
                                                 │                       alasan_reject = '...'
                                                 │                       updated_at = NOW()
                                                 │                   └─► 12. Success Alert (Rectangle - Hijau)
                                                 │                       "Booking berhasil ditolak"
                                                 │                       └─► 13. Close Modal, Refresh (Rectangle - Biru)
                                                 │                           └─► 14. Booking Hilang dari List (Rectangle - Biru)
                                                 │                               Customer Dapat:
                                                 │                               • Notifikasi 🔔
                                                 │                               • Status "Ditolak"
                                                 │                               • Alasan Reject
                                                 │                               └─► 15. END (Oval - Merah)
                                                 │
                                                 └─► [✗ Kosong] → Error: "Alasan harus diisi!" (Rectangle - Orange)
                                                                  └─► (Loop kembali ke 7)
```

---

## FLOW 8: ADMIN KELOLA LAYANAN

### Nodes:
```
1. START - Admin di Dashboard (Oval - Hijau)
   └─► 2. Klik Menu "Layanan" di Sidebar (Rectangle - Biru)
       └─► 3. Halaman Kelola Layanan (Rectangle - Biru)
           List Semua Layanan:
           • Fast Cleaning
           • Deep Cleaning
           • White Shoes
           • Suede Treatment
           • Unyellowing
           └─► 4. Admin Mau Apa? (Diamond - Kuning)
               │
               ├─► [Tambah] → 5. Klik "+ Layanan Baru" (Rectangle - Biru)
               │              └─► 6. Form Tambah Layanan (Parallelogram - Abu)
               │                  • Nama
               │                  • Deskripsi
               │                  • Harga
               │                  • Estimasi
               │                  └─► 7. Submit Data (Rectangle - Biru)
               │                      └─► (Lanjut ke 12)
               │
               ├─► [Edit] → 8. Klik Edit Button (Rectangle - Biru)
               │            └─► 9. Form Edit Layanan (Parallelogram - Abu)
               │                (Pre-filled dengan data lama)
               │                └─► 10. Update Data (Rectangle - Biru)
               │                    └─► (Lanjut ke 12)
               │
               └─► [Hapus] → 11. Klik Delete Button (Rectangle - Merah)
                             └─► Confirm Delete? (Diamond - Kuning)
                                 ├─► [Ya] → Delete Layanan (Rectangle - Merah)
                                 │          └─► (Lanjut ke 12)
                                 └─► [Tidak] → Cancel (Rectangle - Biru)
                                               └─► END (Oval - Merah)

12. Simpan/Update Database (Rectangle - Biru)
    └─► 13. Refresh Halaman Layanan (Rectangle - Biru)
        └─► 14. END (Oval - Merah)
```

---

## FLOW 9: INTERAKSI CUSTOMER - ADMIN (SWIMLANE)

### Swimlanes:
Buat 3 lane horizontal:
1. **CUSTOMER** (Lane atas)
2. **SYSTEM** (Lane tengah)
3. **ADMIN** (Lane bawah)

### Flow:
```
[CUSTOMER]
1. Buat Booking (Rectangle - Biru)
   └─► (Panah ke SYSTEM)

[SYSTEM]
2. Simpan Booking (Rectangle - Biru)
   ID: BKGxxx
   Status: Menunggu Konfirmasi
   └─► (Panah ke CUSTOMER)

[CUSTOMER]
3. Terima Booking ID (Rectangle - Hijau)
   └─► Tunggu...

[ADMIN]
4. Login Admin (Rectangle - Biru)
   └─► (Panah ke SYSTEM)

[SYSTEM]
5. Tampilkan Booking Baru (Rectangle - Biru)
   └─► (Panah ke ADMIN)

[ADMIN]
6. Pilihan: Konfirmasi atau Reject? (Diamond - Kuning)
   │
   ├─► [Konfirmasi] → 7a. Update Status "Proses" (Rectangle - Biru)
   │                  └─► (Panah ke SYSTEM)
   │
   └─► [Reject] → 7b. Input Alasan Reject (Rectangle - Orange)
                  └─► (Panah ke SYSTEM)

[SYSTEM]
8. Update Database (Rectangle - Biru)
   └─► (Panah ke CUSTOMER)

[CUSTOMER]
9a. Terima Notif "Proses" (Rectangle - Hijau)
    └─► END

9b. Terima Notif "Ditolak" + Alasan (Rectangle - Merah)
    └─► END
```

---

## FLOW 10: EXPRESS DELIVERY FEATURE

### Nodes:
```
1. START - Customer di Form Booking (Oval - Hijau)
   └─► 2. Pilih Layanan (Rectangle - Biru)
       └─► 3. Pilih Deadline (Diamond - Kuning)
           │
           ├─► [3 Hari] → 4a. Normal (Rectangle - Biru)
           │              Biaya Express: Rp 0
           │              └─► (Lanjut ke 7)
           │
           ├─► [2 Hari] → 4b. Fast (Rectangle - Biru)
           │              Biaya Express: Rp 0
           │              └─► (Lanjut ke 7)
           │
           └─► [1 Hari] → 4c. Express ⚡ (Rectangle - Orange)
                          Biaya Express: Rp 5.000 per sepatu
                          └─► (Lanjut ke 7)

7. Auto Kalkulasi Total (Rectangle - Biru)
   Formula:
   Total = (Harga Layanan × Jumlah) + (Biaya Express × Jumlah)
   └─► 8. Tampil Ringkasan Biaya (Rectangle - Biru)
       • Subtotal Layanan
       • Biaya Express
       • Total Keseluruhan
       └─► 9. Submit Booking (Rectangle - Biru)
           └─► 10. END (Oval - Merah)
```

---

## TIPS MEMBUAT DI DRAW.IO:

### 1. Setup Canvas:
- File → New → Blank Diagram
- Pilih "Flowchart" dari template
- Set ukuran A4 Landscape

### 2. Toolbar Shapes:
- Gunakan **General shapes** untuk Oval, Rectangle, Diamond
- Gunakan **Arrow** untuk panah penghubung

### 3. Styling:
- Warna: Klik shape → Fill Color (pilih sesuai legend)
- Text: Double click shape untuk edit text
- Font: Recommended Arial atau Helvetica, size 10-12pt

### 4. Connection:
- Drag arrow dari shape satu ke shape lain
- Label arrow: Double click arrow, ketik text (contoh: "Ya", "Tidak")

### 5. Layout:
- Gunakan **Arrange → Layout** untuk auto-align
- Atau manual drag untuk posisi custom

### 6. Swimlane (untuk Flow 9):
- Pilih **Advanced shapes** → **Swimlane**
- Tambahkan 3 lanes: Customer, System, Admin

### 7. Export:
- File → Export As → PNG (untuk presentasi)
- File → Export As → PDF (untuk print)
- File → Save (simpan sebagai .drawio untuk edit lagi)

---

## TEMPLATE URUTAN KERJA:

1. **Mulai dari START** (Oval hijau)
2. **Tambahkan node proses** (Rectangle biru) satu per satu
3. **Sambungkan dengan arrow**
4. **Tambahkan decision point** (Diamond kuning) jika ada pilihan
5. **Label semua arrow** dengan kondisi (Ya/Tidak/etc)
6. **Akhiri dengan END** (Oval merah)
7. **Styling** (warna, font, alignment)
8. **Export**

---

**Selamat membuat! 🎨**
Jika ada pertanyaan tentang flow tertentu, silakan tanya!
