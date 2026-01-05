# Fitur Lihat Foto Bukti Selesai - Customer Dashboard

## 📸 Deskripsi
Customer dapat melihat foto bukti penyelesaian pekerjaan yang diupload oleh admin ketika status booking berubah menjadi "Selesai".

## ✨ Fitur yang Ditambahkan

### 1. Kolom Aksi di Tabel Desktop
- Menambahkan kolom "Aksi" di tabel booking customer
- Tombol **"Lihat Hasil"** muncul hanya untuk booking dengan status **"Selesai"** yang memiliki foto

### 2. Tombol Mobile
- Tombol full-width **"Lihat Foto Hasil"** di card mobile view
- Tampil otomatis ketika booking sudah selesai dan ada foto

### 3. Modal Popup
Modal yang menampilkan:
- ✅ Foto hasil cuci sepatu dalam ukuran besar
- 📋 Booking ID
- ℹ️ Informasi bahwa sepatu sudah siap diambil
- 💬 Tombol **"Hubungi Admin"** untuk konfirmasi via WhatsApp

## 🎨 UI/UX Features

### Desktop View
```
| ID | Tanggal | Layanan | Jumlah | Total | Status | Aksi |
|----|---------|---------|--------|-------|--------|------|
| BKG009 | ... | ... | ... | ... | ✅ Selesai | 🖼️ Lihat Hasil |
```

### Mobile View
```
┌─────────────────────────────────┐
│ BKG009              ✅ Selesai   │
│ Fast Cleaning - 2 Pasang        │
│ 30 Dec 2025                     │
│ Rp 70.000                       │
│ ┌─────────────────────────────┐ │
│ │  🖼️ Lihat Foto Hasil        │ │
│ └─────────────────────────────┘ │
└─────────────────────────────────┘
```

### Modal Popup
```
┌────────────────────────────────────────┐
│ ✅ Sepatu Anda Sudah Selesai!    ✕    │
│ Booking ID: BKG009                     │
├────────────────────────────────────────┤
│                                        │
│  ℹ️ Selamat! Sepatu Anda sudah selesai│
│                                        │
│  ┌──────────────────────────────────┐ │
│  │                                  │ │
│  │        [FOTO HASIL]              │ │
│  │                                  │ │
│  └──────────────────────────────────┘ │
│                                        │
│  ⏰ Silakan hubungi admin untuk       │
│     konfirmasi waktu pengambilan      │
│                                        │
├────────────────────────────────────────┤
│              [Tutup] [💬 Hubungi Admin]│
└────────────────────────────────────────┘
```

## 📂 File yang Dimodifikasi

### 1. Customer Dashboard View
**File:** `app/Views/customer/dashboard.php`

**Perubahan:**
- ✅ Tambah kolom "Aksi" di thead tabel
- ✅ Tambah kolom td dengan tombol "Lihat Hasil" 
- ✅ Tambah tombol di mobile card view
- ✅ Tambah modal popup untuk preview foto
- ✅ JavaScript untuk show/hide modal

### 2. File Serve Controller
**File:** `app/Controllers/FileServe.php` (BARU)

**Fungsi:**
- Serve file dari `writable/uploads/` directory
- Security: sanitize input, check file exists
- Set proper Content-Type headers
- Cache control untuk performa

### 3. Routes Configuration
**File:** `app/Config/Routes.php`

**Route baru:**
```php
$routes->get('uploads/(:segment)/(:any)', 'FileServe::serveFile/$1/$2');
```

**Contoh URL:**
```
http://localhost:8080/uploads/selesai/selesai_9_1735531200.jpg
```

## 🔄 Flow Lengkap

### Admin Side:
1. Admin pilih dropdown status → "Selesai"
2. Modal muncul meminta upload foto
3. Admin upload foto bukti hasil cuci
4. Status berubah → Foto tersimpan di `writable/uploads/selesai/`

### Customer Side:
1. Customer login & buka dashboard
2. Lihat tabel/card booking dengan status **"Selesai"**
3. Klik tombol **"Lihat Hasil"** / **"Lihat Foto Hasil"**
4. Modal popup menampilkan foto dalam ukuran besar
5. Customer bisa:
   - Lihat detail hasil cuci sepatu
   - Download foto (right-click → save)
   - Hubungi admin via WhatsApp untuk pengambilan

## 🔒 Security Features

1. **File Sanitization**
   - Filename di-sanitize dengan `basename()`
   - Directory type di-filter dengan regex

2. **File Validation**
   - Cek file exists sebelum serve
   - Hanya serve dari folder `writable/uploads/`

3. **Access Control**
   - Customer hanya bisa akses via dashboard (sudah login)
   - File serve via controller (bukan direct access)

## 🎯 Testing

### Test Case 1: Booking Belum Selesai
```
Status: Menunggu / Proses
Expected: Tombol "Lihat Hasil" TIDAK muncul
```

### Test Case 2: Booking Selesai Tanpa Foto
```
Status: Selesai
foto_selesai: NULL atau empty
Expected: Tombol "Lihat Hasil" TIDAK muncul
```

### Test Case 3: Booking Selesai Dengan Foto
```
Status: Selesai
foto_selesai: selesai_9_1735531200.jpg
Expected: 
  ✅ Tombol "Lihat Hasil" muncul
  ✅ Klik tombol → Modal terbuka
  ✅ Foto tampil dengan benar
```

### Test Case 4: Modal Interactions
```
✅ Klik background → Modal close
✅ Klik tombol X → Modal close
✅ Tekan ESC → Modal close
✅ Klik "Hubungi Admin" → WhatsApp terbuka
```

## 📱 Responsive Design

### Desktop (≥768px)
- Tabel dengan 7 kolom
- Tombol "Lihat Hasil" di kolom aksi
- Modal width: max-w-3xl

### Mobile (<768px)
- Card layout
- Tombol full-width di bawah info booking
- Modal responsive dengan padding

## 🚀 Future Enhancements

- [ ] Tambah zoom in/out untuk foto
- [ ] Galeri multiple foto (before/after)
- [ ] Download button untuk foto
- [ ] Rating & review setelah lihat foto
- [ ] Notifikasi push ketika foto diupload
- [ ] Share foto ke social media

## 📊 Database Schema

Kolom yang digunakan:
```sql
bookings.status = 'Selesai'
bookings.foto_selesai VARCHAR(255) -- Nama file foto
```

## 🌐 URL Structure

```
Customer Dashboard: /customer/dashboard
File Serve: /uploads/{type}/{filename}

Contoh:
/uploads/selesai/selesai_9_1735531200.jpg
/uploads/sepatu/sepatu_123_1735531200.jpg
```

---

## ✅ Checklist Implementation

- [x] Tambah kolom aksi di tabel desktop
- [x] Tambah tombol di mobile view
- [x] Buat modal popup
- [x] Buat FileServe controller
- [x] Tambah route untuk serve file
- [x] JavaScript untuk modal interactions
- [x] Responsive design
- [x] Security validation
- [x] Error handling (foto tidak ada)
- [x] WhatsApp integration button

**Status: COMPLETED** ✅
