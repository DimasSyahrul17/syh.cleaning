# 🚀 FITUR BARU: EXPRESS DELIVERY & REJECT BOOKING

## ✨ FITUR YANG DITAMBAHKAN

### 1. Express Delivery ⚡
- Customer dapat memilih **deadline pengerjaan**:
  - **3 Hari** (Normal) - Gratis
  - **2 Hari** (Fast) - Gratis  
  - **1 Hari** (Express) - **+Rp 7.000 per pasang**
- Biaya express otomatis ditambahkan ke total
- Tampil di form booking dengan visual yang jelas

### 2. Reject Booking dengan Alasan ❌
- Admin dapat **menolak booking** yang masih "Menunggu Konfirmasi"
- **Wajib memberikan alasan** penolakan
- Alasan akan dilihat oleh customer
- Status berubah menjadi "Ditolak" (final)

### 3. Notifikasi Alasan Reject 📢
- Customer dapat **melihat alasan** jika booking ditolak
- Tombol info (ℹ️) muncul di samping status "Ditolak"
- Klik untuk melihat detail alasan dari admin

---

## 📸 SCREENSHOT FITUR

### Customer - Pilihan Deadline
```
┌──────────────────────────────────────────┐
│  Waktu Pengerjaan *                      │
├──────────┬──────────┬───────────────────┤
│ ⏱️ 3 Hari│ 🚀 2 Hari│ ⚡ 1 Hari         │
│ Normal   │ Fast     │ Express           │
│ Gratis   │ Gratis   │ +Rp 7.000/pasang  │
└──────────┴──────────┴───────────────────┘
```

### Admin - Tombol Reject
```
Status: Menunggu Konfirmasi
[👁️ Detail]  [❌ Tolak]  [🗑️ Hapus]
```

### Customer - Booking Ditolak
```
Status: Ditolak 🔴 [ℹ️]
       ↓ (klik info)
┌─────────────────────────────────────┐
│ ❌ Booking Ditolak                  │
├─────────────────────────────────────┤
│ Alasan:                             │
│ Maaf, kami sedang penuh pesanan.    │
│ Silakan coba lagi minggu depan.     │
└─────────────────────────────────────┘
```

---

## 🗄️ DATABASE

### Migration Script
```bash
php run_migration_express.php
```

### Kolom Baru di tabel `bookings`:
- `deadline_hari` (TINYINT) - 1, 2, atau 3 hari
- `biaya_express` (INT) - Biaya tambahan express
- `alasan_reject` (TEXT) - Alasan penolakan dari admin

---

## 🔗 API BARU

### Reject Booking
**Endpoint:** `POST /api/admin/bookings/{id}/reject`

**Request:**
```json
{
  "alasan_reject": "Maaf, sedang penuh pesanan"
}
```

**Response:**
```json
{
  "status": "success",
  "message": "Booking berhasil ditolak",
  "data": {
    "status": "Ditolak",
    "alasan_reject": "..."
  }
}
```

---

## 💰 CONTOH PERHITUNGAN

### Booking dengan Express Delivery:
```
Layanan: Deep Cleaning       = Rp 40.000
Jumlah: 2 pasang             = × 2
Subtotal:                    = Rp 80.000
Deadline: 1 Hari (Express)   = +Rp 7.000 × 2
                               ─────────────
TOTAL:                       = Rp 94.000
```

### Booking Normal (3 Hari):
```
Layanan: Fast Cleaning       = Rp 30.000
Jumlah: 3 pasang             = × 3
Deadline: 3 Hari (Normal)    = Gratis
                               ─────────────
TOTAL:                       = Rp 90.000
```

---

## ✅ CARA MENGGUNAKAN

### Customer - Booking dengan Express:
1. Masuk ke **Booking Baru**
2. Pilih layanan
3. Pilih deadline:
   - Klik **"1 Hari"** untuk express (+Rp 7.000/pasang)
   - Notice muncul: "Biaya tambahan Rp 7.000 per pasang"
4. Lihat ringkasan:
   - Subtotal layanan
   - **Biaya Express** (jika pilih 1 hari)
   - **Total** (sudah termasuk express)
5. Upload foto & submit

### Admin - Reject Booking:
1. Buka **Dashboard Admin**
2. Lihat booking dengan status **"Menunggu Konfirmasi"**
3. Klik tombol **"Tolak"** (❌)
4. Modal muncul:
   - Input **alasan penolakan** (wajib)
   - Contoh: "Maaf, sedang penuh pesanan"
5. Klik **"Tolak Booking"**
6. Status berubah menjadi **"Ditolak"**

### Customer - Lihat Alasan Reject:
1. Buka **Dashboard Customer**
2. Lihat booking dengan status **"Ditolak"** (merah 🔴)
3. Klik icon **info** (ℹ️) di samping status
4. Popup muncul dengan **alasan dari admin**

---

## 🧪 TESTING CHECKLIST

- [ ] **Express 1 hari:** Biaya Rp 7.000 × jumlah sepatu ditambahkan
- [ ] **Express 2 hari:** Tidak ada biaya tambahan
- [ ] **Normal 3 hari:** Tidak ada biaya tambahan  
- [ ] **Reject booking:** Admin bisa reject dengan alasan
- [ ] **View reject:** Customer bisa lihat alasan reject
- [ ] **Foto upload:** Foto sepatu berhasil diupload
- [ ] **Validasi:** Alasan reject wajib diisi

---

## 📝 BUSINESS RULES

1. **Express Delivery**
   - Biaya: **Rp 7.000 per pasang**
   - Hanya untuk deadline **1 hari**
   - Dikalikan dengan jumlah sepatu
   - Ditambahkan ke total_harga

2. **Reject Booking**
   - Hanya booking **"Menunggu Konfirmasi"** yang bisa ditolak
   - **Alasan wajib diisi** (minimal 1 karakter)
   - Status menjadi **"Ditolak"** (tidak bisa diubah lagi)
   - Customer dapat **melihat alasan**

3. **Status Flow**
   ```
   Menunggu Konfirmasi ──┬──> Proses ──> Selesai
                         │
                         └──> Ditolak ❌ (Final)
   ```

---

## 📦 FILES YANG DIUBAH

✅ Database:
- `run_migration_express.php` (NEW)
- `database/migration_add_express_reject.sql` (NEW)

✅ Models:
- `app/Models/BookingModel.php`

✅ Controllers:
- `app/Controllers/CustomerController.php`
- `app/Controllers/Admin.php`

✅ Views:
- `app/Views/customer/booking.php`
- `app/Views/customer/dashboard.php`
- `app/Views/admin/dashboard.php`

✅ Config:
- `app/Config/Routes.php`

✅ Documentation:
- `FEATURE_EXPRESS_REJECT.md` (NEW)

---

## 🚀 DEPLOYMENT

1. **Upload files** ke server
2. **Run migration:**
   ```bash
   php run_migration_express.php
   ```
3. **Clear cache:**
   ```bash
   php spark cache:clear
   ```
4. **Test fitur:**
   - Login customer → Test express booking
   - Login admin → Test reject booking
   - Login customer → Lihat alasan reject

---

## 💡 TIPS

- **Express delivery** cocok untuk customer yang butuh cepat
- **Reject dengan alasan** memberi customer informasi jelas
- **Biaya express** bisa disesuaikan di `CustomerController.php` (line ~129):
  ```php
  $biayaExpress = 7000 * $jumlahSepatu; // Ubah 7000 sesuai kebutuhan
  ```

---

## 🎯 SUMMARY

| Fitur | Customer | Admin |
|-------|----------|-------|
| **Express Delivery** | ✅ Pilih deadline<br>✅ Lihat biaya express<br>✅ Auto calculate total | ✅ Lihat deadline booking<br>✅ Lihat biaya express |
| **Reject Booking** | ✅ Lihat status ditolak<br>✅ Lihat alasan reject | ✅ Tolak booking<br>✅ Input alasan reject |

---

**Status:** ✅ Ready to Deploy  
**Date:** 31 Desember 2025  
**Version:** 1.1.0
