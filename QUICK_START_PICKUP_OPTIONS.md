# ⚡ QUICK START - Fitur Pilihan Pengambilan Barang

## 🎯 Apa yang Baru?

Sekarang customer bisa memilih cara pengambilan barang setelah pesanan selesai:
- 🏪 **Ambil Sendiri** - Datang ke toko (pilih tanggal & jam)
- 🚚 **Diantar** - Barang diantarkan ke alamat

## 📦 Setup Cepat (2 Menit)

### 1. Import Database
Buka **phpMyAdmin** → Pilih database `syh_cleaning` → SQL tab → Paste:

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

Atau import file: `database/migration_pickup_options.sql`

### 2. Test Fitur

#### Sebagai Customer:
1. Login: `http://localhost/syh.cleaning/login`
2. Email: `customer@test.com`
3. Pastikan ada booking status "Selesai"
4. Klik tombol **"Pilih Metode Pengambilan"** (warna biru)
5. Pilih salah satu:
   - **Ambil Sendiri**: Isi tanggal (besok) & jam (contoh: 14:30)
   - **Diantar**: Langsung klik simpan (atau isi alamat)
6. Klik **"Simpan Pilihan"**
7. ✅ Selesai! Status akan muncul di dashboard

#### Simulasi Flow Lengkap:
```bash
# 1. Admin ubah status jadi "Selesai"
   Admin Dashboard → Update Status → "Selesai" + Upload Foto

# 2. Customer login & lihat notifikasi
   Customer Dashboard → Ada badge notifikasi baru

# 3. Customer pilih metode pengambilan
   Klik "Pilih Metode Pengambilan" → Pilih → Simpan

# 4. Admin lihat pilihan customer
   Admin Dashboard → Lihat di kolom "Aksi" atau detail booking
```

## 📸 Screenshot Guide

### 1. Tombol di Dashboard Customer
```
Status: Selesai ✅
[Lihat Hasil] [Pilih Pengambilan] 🔵
```

### 2. Modal Pilihan
```
╔══════════════════════════════════════╗
║  🚚 Pilih Metode Pengambilan        ║
╠══════════════════════════════════════╣
║                                      ║
║  ○ 🏪 Ambil Sendiri                 ║
║     Anda akan datang ke toko        ║
║     ├─ Tanggal: [____-__-__]       ║
║     └─ Jam: [__:__]                ║
║                                      ║
║  ○ 🚚 Diantar                       ║
║     Sepatu akan diantarkan          ║
║     └─ Alamat (opsional): [____]   ║
║                                      ║
║         [Batal]  [Simpan Pilihan]  ║
╚══════════════════════════════════════╝
```

### 3. Status Setelah Dipilih
```
Status: Selesai ✅
[Lihat Hasil]

Metode Pengambilan:
🏪 Ambil Sendiri
06 Jan 2026 - 14:30
```

## 🧪 Test Cases

### Test 1: Ambil Sendiri
```
✅ Input:
   - Metode: Ambil Sendiri
   - Tanggal: 2026-01-10
   - Jam: 14:30

✅ Expected:
   Success → Reload → Tampil status "Ambil Sendiri"
```

### Test 2: Diantar
```
✅ Input:
   - Metode: Diantar
   - Alamat: (kosong/opsional)

✅ Expected:
   Success → Reload → Tampil status "Akan Diantar"
```

### Test 3: Validasi Tanggal
```
❌ Input:
   - Metode: Ambil Sendiri
   - Tanggal: Hari ini
   - Jam: 14:30

❌ Expected:
   Error: "Tanggal pengambilan harus minimal besok"
```

## 🚀 API Test (Postman)

### Endpoint
```
POST http://localhost/syh.cleaning/api/customer/bookings/1/pickup
```

### Headers
```
Content-Type: application/json
Cookie: ci_session=... (dari login)
```

### Body - Ambil Sendiri
```json
{
  "pickup_method": "ambil_sendiri",
  "pickup_date": "2026-01-10",
  "pickup_time": "14:30"
}
```

### Body - Diantar
```json
{
  "pickup_method": "diantar",
  "alamat_antar": "Jl. Contoh No. 123"
}
```

### Response Success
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

## 🎨 UI Components

### 1. Tombol (Button)
- **Warna**: Blue
- **Icon**: fas fa-truck
- **Text**: "Pilih Metode Pengambilan"
- **Muncul**: Hanya jika status = "Selesai" & pickup_method = "belum_dipilih"

### 2. Modal
- **Width**: max-w-2xl
- **Backdrop**: Black opacity-75
- **Form**: Radio button untuk pilih metode
- **Validasi**: Real-time client-side

### 3. Status Badge
- **Ambil Sendiri**: Blue icon + tanggal & jam
- **Diantar**: Green icon + text "Akan Diantar"

## ✅ Checklist

Setelah setup, pastikan:
- [ ] Kolom baru ada di database (pickup_method, pickup_date, pickup_time, alamat_antar)
- [ ] Tombol "Pilih Pengambilan" muncul di booking status "Selesai"
- [ ] Modal muncul saat klik tombol
- [ ] Form ambil sendiri require tanggal & jam
- [ ] Form diantar alamat opsional
- [ ] Validasi tanggal minimal besok
- [ ] Success → Reload → Status muncul
- [ ] Mobile responsive

## 📞 Admin Integration

### Yang Perlu Ditambahkan di Admin (Opsional):
1. Column "Metode Pengambilan" di tabel bookings admin
2. Badge/icon untuk pickup_method
3. Filter berdasarkan pickup_method
4. Export jadwal pengambilan harian

Contoh UI di Admin:
```
BKG001 | Fast Cleaning | Selesai | 🏪 Ambil: 10 Jan 14:30
BKG002 | Deep Cleaning | Selesai | 🚚 Diantar
BKG003 | White Shoes   | Selesai | ⏳ Belum dipilih
```

## 🔥 Pro Tips

1. **Jam Operasional**: Tambahkan validasi di controller untuk jam 09:00-20:00
2. **Notifikasi**: Integrate WhatsApp API untuk notif admin saat customer pilih diantar
3. **Edit Pilihan**: Tambahkan button untuk ubah pilihan customer
4. **Calendar**: Buat calendar view untuk admin lihat jadwal harian
5. **Reminder**: Kirim reminder H-1 sebelum tanggal pengambilan

## 📖 Dokumentasi Lengkap

Lihat: [FEATURE_PICKUP_OPTIONS.md](FEATURE_PICKUP_OPTIONS.md)

## 🐛 Troubleshooting

| Problem | Solution |
|---------|----------|
| Tombol tidak muncul | Cek status = "Selesai" & pickup_method = "belum_dipilih" |
| Error column not found | Jalankan migration SQL |
| API 403 error | Login sebagai customer yang punya booking tersebut |
| Tanggal tidak bisa dipilih | Cek min date di input, harus besok |

---

**Setup Selesai!** 🎉  
Fitur pilihan pengambilan barang sudah siap digunakan.
