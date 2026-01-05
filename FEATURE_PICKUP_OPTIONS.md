# 🚚 FITUR PILIHAN PENGAMBILAN BARANG - SYH CLEANING

## 📋 Overview
Fitur ini memungkinkan customer untuk memilih metode pengambilan barang setelah pesanan selesai:
- **Ambil Sendiri**: Customer datang ke toko dengan pilihan tanggal dan jam
- **Diantar**: Barang akan diantarkan ke alamat customer

## 🎯 User Flow

### Flow Lengkap:
1. **Admin menyelesaikan pesanan** → Ubah status jadi "Selesai" + upload foto hasil
2. **Customer menerima notifikasi** → Pesanan sudah selesai
3. **Customer membuka dashboard** → Melihat tombol "Pilih Metode Pengambilan"
4. **Customer memilih metode**:
   - **Ambil Sendiri**: 
     - Pilih tanggal (minimal besok)
     - Pilih jam (format HH:MM, contoh: 14:30)
     - Simpan
   - **Diantar**:
     - Opsional: Isi alamat jika berbeda dari profil
     - Simpan
5. **Admin melihat pilihan customer** di dashboard admin
6. **Barang diserahkan** → Status berubah jadi "Diambil"

## 📁 Files yang Dibuat/Dimodifikasi

### 1. Database Migration
**File:** `database/migration_pickup_options.sql`

Menambahkan kolom:
- `pickup_method` - ENUM('ambil_sendiri', 'diantar', 'belum_dipilih')
- `pickup_date` - DATE (untuk tanggal pengambilan)
- `pickup_time` - TIME (untuk jam pengambilan)
- `alamat_antar` - TEXT (alamat pengantaran, opsional)

### 2. Model
**File:** `app/Models/BookingModel.php`
- Updated `allowedFields` untuk include field baru pickup

### 3. Controller
**File:** `app/Controllers/Customer.php`
- Method: `setPickupMethod($bookingId)` - API untuk set pilihan pengambilan
- Validasi:
  - Booking harus milik user yang login
  - Status harus "Selesai"
  - Jika ambil sendiri: wajib isi tanggal & jam
  - Tanggal minimal besok
  - Format jam: HH:MM

### 4. Routes
**File:** `app/Config/Routes.php`
- `POST api/customer/bookings/(:num)/pickup` - Set pickup method

### 5. View
**File:** `app/Views/customer/dashboard.php`
- Tombol "Pilih Metode Pengambilan" untuk booking dengan status Selesai
- Modal form dengan 2 pilihan: Ambil Sendiri atau Diantar
- Form input tanggal & jam untuk ambil sendiri
- Form input alamat untuk diantar (opsional)
- Display status pickup method yang sudah dipilih

## 🚀 Setup & Installation

### 1. Jalankan Migration SQL

Via **phpMyAdmin** atau **MySQL Workbench**:
```sql
-- Import file
SOURCE database/migration_pickup_options.sql;
```

Atau copy-paste SQL berikut:
```sql
ALTER TABLE bookings 
ADD COLUMN pickup_method ENUM('ambil_sendiri', 'diantar', 'belum_dipilih') DEFAULT 'belum_dipilih' COMMENT 'Metode pengambilan barang' AFTER status,
ADD COLUMN pickup_date DATE NULL COMMENT 'Tanggal pengambilan jika pilih ambil_sendiri' AFTER pickup_method,
ADD COLUMN pickup_time TIME NULL COMMENT 'Jam pengambilan jika pilih ambil_sendiri' AFTER pickup_date,
ADD COLUMN alamat_antar TEXT NULL COMMENT 'Alamat pengantaran jika pilih diantar' AFTER pickup_time;

UPDATE bookings SET pickup_method = 'belum_dipilih' WHERE pickup_method IS NULL;

CREATE INDEX idx_pickup_method ON bookings(pickup_method);
CREATE INDEX idx_pickup_date ON bookings(pickup_date);
```

### 2. Test Fitur

#### Via Browser (Customer):
1. Login sebagai customer
2. Pastikan ada booking dengan status "Selesai"
3. Klik tombol **"Pilih Metode Pengambilan"**
4. Pilih salah satu:
   - **Ambil Sendiri**: Isi tanggal & jam
   - **Diantar**: Opsional isi alamat
5. Klik **"Simpan Pilihan"**
6. Refresh halaman → Lihat status pickup method

#### Via Postman:
```
POST http://localhost/syh.cleaning/api/customer/bookings/1/pickup
Content-Type: application/json
Headers: Cookie (session dari login customer)

Body untuk Ambil Sendiri:
{
  "pickup_method": "ambil_sendiri",
  "pickup_date": "2026-01-10",
  "pickup_time": "14:30"
}

Body untuk Diantar:
{
  "pickup_method": "diantar",
  "alamat_antar": "Jl. Contoh No. 123, Jakarta"
}
```

## 📝 API Endpoint

### Set Pickup Method
**Endpoint:** `POST /api/customer/bookings/:id/pickup`  
**Auth:** Required (Customer)

**Request Body untuk Ambil Sendiri:**
```json
{
  "pickup_method": "ambil_sendiri",
  "pickup_date": "2026-01-10",
  "pickup_time": "14:30"
}
```

**Request Body untuk Diantar:**
```json
{
  "pickup_method": "diantar",
  "alamat_antar": "Alamat lengkap (opsional)"
}
```

**Success Response:**
```json
{
  "status": "success",
  "message": "Pilihan berhasil disimpan. Silakan ambil pesanan pada 2026-01-10 pukul 14:30",
  "data": {
    "booking_id": 1,
    "pickup_method": "ambil_sendiri",
    "pickup_date": "2026-01-10",
    "pickup_time": "14:30",
    "alamat_antar": null
  }
}
```

**Error Response:**
```json
{
  "status": "error",
  "message": "Tanggal pengambilan harus minimal besok"
}
```

## 🎨 UI Features

### Customer Dashboard:
1. **Tombol "Pilih Metode Pengambilan"**
   - Muncul untuk booking dengan status "Selesai"
   - Hanya muncul jika `pickup_method = 'belum_dipilih'`

2. **Display Status Pickup**
   - Setelah dipilih, tampilkan status:
     - "Ambil Sendiri" + tanggal & jam
     - "Akan Diantar"

3. **Modal Form Pilihan**
   - 2 opsi: Ambil Sendiri / Diantar
   - Radio button untuk pilih metode
   - Form dinamis muncul sesuai pilihan
   - Validasi client-side & server-side
   - Alert success/error
   - Auto reload setelah berhasil

### Design:
- Modern, clean dengan Tailwind CSS
- Icon yang jelas (store/truck)
- Responsive untuk mobile
- Hover effects
- Loading state saat submit

## 🔍 Validasi

### Server-Side (Controller):
1. ✅ Booking harus ada
2. ✅ Booking harus milik user yang login
3. ✅ Status harus "Selesai"
4. ✅ pickup_method harus valid ('ambil_sendiri' atau 'diantar')
5. ✅ Jika ambil sendiri:
   - Tanggal & jam wajib diisi
   - Format tanggal: YYYY-MM-DD
   - Tanggal minimal besok
   - Format jam: HH:MM (00:00 - 23:59)
6. ✅ Jika diantar:
   - Alamat opsional

### Client-Side (JavaScript):
1. ✅ Harus pilih salah satu metode
2. ✅ Tanggal & jam wajib untuk ambil sendiri
3. ✅ Real-time validation
4. ✅ User-friendly error messages

## 📊 Database Schema

### Tabel: bookings
```sql
+---------------+------------------------------------------------------+
| Column        | Type                                                 |
+---------------+------------------------------------------------------+
| pickup_method | ENUM('ambil_sendiri','diantar','belum_dipilih')     |
| pickup_date   | DATE NULL                                            |
| pickup_time   | TIME NULL                                            |
| alamat_antar  | TEXT NULL                                            |
+---------------+------------------------------------------------------+
```

**Index:**
- `idx_pickup_method` on `pickup_method`
- `idx_pickup_date` on `pickup_date`

## 🔐 Security

1. **Authorization**: Customer hanya bisa update booking miliknya sendiri
2. **Status Check**: Hanya booking dengan status "Selesai" yang bisa diupdate
3. **Input Validation**: Server-side validation untuk semua input
4. **SQL Injection**: Protected dengan CodeIgniter Query Builder
5. **XSS Protection**: Output di-escape dengan `esc()`

## 💡 Use Cases

### Use Case 1: Customer Ambil Sendiri
```
Customer: "Saya mau ambil sendiri besok jam 2 siang"
1. Klik "Pilih Metode Pengambilan"
2. Pilih "Ambil Sendiri"
3. Tanggal: 2026-01-06
4. Jam: 14:00
5. Klik "Simpan Pilihan"
✅ Tersimpan: Customer akan datang 06 Jan 2026 pukul 14:00
```

### Use Case 2: Customer Minta Diantar
```
Customer: "Tolong diantarkan ke rumah saya"
1. Klik "Pilih Metode Pengambilan"
2. Pilih "Diantar"
3. (Optional) Isi alamat khusus
4. Klik "Simpan Pilihan"
✅ Tersimpan: Admin akan mengatur pengantaran
```

### Use Case 3: Validasi Error
```
Customer pilih "Ambil Sendiri" tapi isi tanggal hari ini
❌ Error: "Tanggal pengambilan harus minimal besok"

Customer pilih metode tapi tidak login
❌ Error: 401 Unauthorized
```

## 🧪 Test Scenarios

### Test 1: Happy Path - Ambil Sendiri
1. Login sebagai customer
2. Pastikan ada booking status "Selesai"
3. Klik "Pilih Metode Pengambilan"
4. Pilih "Ambil Sendiri"
5. Isi tanggal: besok
6. Isi jam: 14:30
7. Klik Simpan
8. **Expected**: Success, data tersimpan, halaman reload

### Test 2: Happy Path - Diantar
1. Login sebagai customer
2. Klik "Pilih Metode Pengambilan"
3. Pilih "Diantar"
4. Klik Simpan (tanpa isi alamat)
5. **Expected**: Success, data tersimpan

### Test 3: Validasi Tanggal
1. Pilih "Ambil Sendiri"
2. Isi tanggal: hari ini atau kemarin
3. Klik Simpan
4. **Expected**: Error "Tanggal pengambilan harus minimal besok"

### Test 4: Authorization
1. Customer A login
2. Coba update booking milik Customer B
3. **Expected**: 403 Forbidden

### Test 5: Status Check
1. Coba set pickup untuk booking status "Proses"
2. **Expected**: Error "Booking harus berstatus Selesai"

## 📞 Admin View Integration

### Yang Perlu Ditambahkan di Admin Dashboard:
1. **Column "Metode Pengambilan"** di tabel bookings
2. **Badge/Status** untuk pickup_method:
   - 🏪 Ambil Sendiri + tanggal & jam
   - 🚚 Diantar + alamat
   - ⏳ Belum Dipilih
3. **Filter** berdasarkan pickup_method
4. **Notifikasi** untuk admin ketika customer pilih "Diantar"

## ⚠️ Known Issues & Limitations

1. **Jam Operasional**: Belum ada validasi jam operasional toko (09:00-20:00)
   - Solusi: Tambahkan validasi di controller
   
2. **Notifikasi**: Belum ada notifikasi WhatsApp ke admin saat customer pilih metode
   - Solusi: Integrate dengan WhatsApp API

3. **Edit Pilihan**: Customer tidak bisa ubah pilihan setelah disimpan
   - Solusi: Tambahkan button "Ubah Pilihan"

4. **Alamat Default**: Belum ambil alamat dari profil customer
   - Solusi: Pre-fill alamat dari user profile

## 🔧 Troubleshooting

### Error: "Column 'pickup_method' doesn't exist"
**Solusi**: Jalankan migration SQL

### Tombol tidak muncul
**Solusi**: 
- Cek status booking harus "Selesai"
- Cek pickup_method harus "belum_dipilih"
- Cek foto_selesai sudah diupload

### API Error 403
**Solusi**: Pastikan customer login dan booking milik customer tersebut

### Tanggal tidak bisa dipilih
**Solusi**: Periksa attribute `min` di input date, harus besok

## 📈 Future Enhancements

1. ✨ **Notifikasi WhatsApp** untuk admin saat customer pilih diantar
2. ✨ **Edit Pilihan** jika customer ingin ubah metode
3. ✨ **Estimasi Biaya Antar** berdasarkan jarak
4. ✨ **Tracking Pengantaran** real-time
5. ✨ **Reminder** untuk customer sebelum waktu pengambilan
6. ✨ **Calendar View** untuk admin lihat jadwal pengambilan
7. ✨ **Export Excel** jadwal pengambilan harian

## 📖 Related Documentation

- [FEATURE_NOTIFICATION_SYSTEM.md](FEATURE_NOTIFICATION_SYSTEM.md) - Sistem notifikasi
- [FEATURE_FOTO_SELESAI.md](FEATURE_FOTO_SELESAI.md) - Upload foto hasil
- [API_DOCUMENTATION.md](API_DOCUMENTATION.md) - API reference lengkap

---

**Created:** January 5, 2026  
**Version:** 1.0  
**Author:** Development Team  
**Project:** SYH Cleaning Service  
**Status:** ✅ Ready for Production
