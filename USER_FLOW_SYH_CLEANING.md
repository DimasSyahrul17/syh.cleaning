# USER FLOW - SYH CLEANING SYSTEM
**Sistem Manajemen Booking Cuci Sepatu**

---

## 📋 DAFTAR USER FLOW

1. [Customer Flow](#1-customer-flow)
   - Register & Login
   - Buat Booking
   - Lihat Status Booking
   - Lihat Notifikasi
   - Lihat Foto Hasil

2. [Admin Flow](#2-admin-flow)
   - Login Admin
   - Kelola Layanan
   - Kelola Booking
   - Reject Booking
   - Update Status Booking

---

## 1. CUSTOMER FLOW

### 1.1 CUSTOMER REGISTER & LOGIN

```
┌─────────────────────────────────────────────────────────────────┐
│                       CUSTOMER FLOW                              │
└─────────────────────────────────────────────────────────────────┘

                          START
                            │
                            ▼
                    ┌───────────────┐
                    │ Buka Website  │
                    │ Landing Page  │
                    └───────┬───────┘
                            │
                            ▼
                    ┌───────────────┐
                    │  User Sudah   │◄─────┐
                    │  Punya Akun?  │      │
                    └───┬───────┬───┘      │
                        │       │          │
                   [Ya] │       │ [Tidak]  │
                        │       │          │
                        │       ▼          │
                        │   ┌──────────────┴────┐
                        │   │ Klik "Register"   │
                        │   │ di Navigation Bar │
                        │   └────────┬──────────┘
                        │            │
                        │            ▼
                        │   ┌─────────────────┐
                        │   │ Form Register   │
                        │   │ - Nama Lengkap  │
                        │   │ - Email         │
                        │   │ - No HP/WA      │
                        │   │ - Password      │
                        │   └────────┬────────┘
                        │            │
                        │            ▼
                        │   ┌─────────────────┐
                        │   │ Submit Register │
                        │   └────────┬────────┘
                        │            │
                        │            ▼
                        │   ┌─────────────────┐
                        │   │ Validasi Data   │
                        │   └────┬────────┬───┘
                        │        │        │
                        │   [✓]  │        │ [✗]
                        │        │        │
                        │        │        └─────────┐
                        │        │                  │
                        │        ▼                  ▼
                        │   ┌─────────────┐   ┌─────────────┐
                        │   │ Akun Dibuat │   │ Tampil Error│
                        │   │ Redirect to │   │ Coba Lagi   │
                        │   │   Login     │   └──────┬──────┘
                        │   └──────┬──────┘          │
                        │          │                 │
                        │          └─────────────────┘
                        │
                        ▼
                ┌───────────────┐
                │ Klik "Login"  │
                │ di Navigation │
                └───────┬───────┘
                        │
                        ▼
                ┌───────────────┐
                │  Form Login   │
                │  - Email      │
                │  - Password   │
                └───────┬───────┘
                        │
                        ▼
                ┌───────────────┐
                │ Submit Login  │
                └───────┬───────┘
                        │
                        ▼
                ┌───────────────┐
                │  Validasi     │
                │  Kredensial   │
                └───┬───────┬───┘
                    │       │
               [✓]  │       │ [✗]
                    │       │
                    │       └─────────┐
                    │                 │
                    ▼                 ▼
            ┌───────────────┐   ┌─────────────┐
            │ Login Sukses  │   │ Error Login │
            │ Set Session   │   │ Coba Lagi   │
            └───────┬───────┘   └──────┬──────┘
                    │                  │
                    │                  │
                    │      ┌───────────┘
                    │      │
                    ▼      ▼
            ┌───────────────────┐
            │ Redirect to:      │
            │ Customer Dashboard│
            └────────┬──────────┘
                     │
                     ▼
                   [END]
```

---

### 1.2 CUSTOMER BUAT BOOKING BARU

```
                          START
                   (Customer Sudah Login)
                            │
                            ▼
                ┌───────────────────────┐
                │ Dashboard Customer    │
                │ Klik "Booking Baru"   │
                └───────────┬───────────┘
                            │
                            ▼
                ┌───────────────────────┐
                │  Halaman Form Booking │
                └───────────┬───────────┘
                            │
                            ▼
        ┌───────────────────────────────────────┐
        │         PILIH LAYANAN                 │
        │ ┌─────────────────────────────────┐   │
        │ │ ○ Fast Cleaning - Rp 15.000     │   │
        │ │ ○ Deep Cleaning - Rp 20.000     │   │
        │ │ ○ White Shoes - Rp 35.000       │   │
        │ │ ○ Suede Treatment - Rp 30.000   │   │
        │ │ ○ Unyellowing - Rp 35.000       │   │
        │ └─────────────────────────────────┘   │
        └───────────────┬───────────────────────┘
                        │
                        ▼
        ┌───────────────────────────────────────┐
        │      PILIH DEADLINE PENGERJAAN        │
        │ ┌─────────────────────────────────┐   │
        │ │ ⏱️  3 Hari (Normal) - Gratis    │   │
        │ │ 🚀 2 Hari (Fast) - Gratis       │   │
        │ │ ⚡ 1 Hari (Express) - +Rp 5.000 │   │
        │ └─────────────────────────────────┘   │
        └───────────────┬───────────────────────┘
                        │
                        ▼
                ┌───────────────┐
                │ Input Data:   │
                │ - Jumlah      │
                │ - Tgl Masuk   │
                │ - Catatan     │
                └───────┬───────┘
                        │
                        ▼
                ┌───────────────┐
                │  Upload Foto  │
                │  Sepatu Awal  │
                │  (Wajib)      │
                └───────┬───────┘
                        │
                        ▼
                ┌───────────────┐
                │  Lihat        │
                │  Ringkasan:   │
                │  - Layanan    │
                │  - Deadline   │
                │  - Jumlah     │
                │  - Biaya Base │
                │  - Biaya Exp. │
                │  - Total      │
                └───────┬───────┘
                        │
                        ▼
                ┌───────────────┐
                │ Klik "Buat    │
                │   Booking"    │
                └───────┬───────┘
                        │
                        ▼
                ┌───────────────┐
                │   Validasi    │
                │   Form Data   │
                └───┬───────┬───┘
                    │       │
               [✓]  │       │ [✗]
                    │       │
                    │       └──────────┐
                    │                  │
                    ▼                  ▼
            ┌───────────────┐   ┌──────────────┐
            │ Simpan ke DB  │   │ Tampil Error │
            │ Status:       │   │ Form Tidak   │
            │ "Menunggu     │   │ Valid        │
            │  Konfirmasi"  │   └──────┬───────┘
            └───────┬───────┘          │
                    │                  │
                    │      ┌───────────┘
                    │      │
                    ▼      ▼
            ┌───────────────────┐
            │ Tampil Success    │
            │ Alert + ID Booking│
            │ (BKGxxx)          │
            └────────┬──────────┘
                     │
                     ▼
            ┌───────────────────┐
            │ Redirect ke       │
            │ Dashboard Customer│
            └────────┬──────────┘
                     │
                     ▼
                   [END]
```

---

### 1.3 CUSTOMER LIHAT STATUS BOOKING

```
                          START
                   (Customer di Dashboard)
                            │
                            ▼
                ┌───────────────────────┐
                │  Dashboard Customer   │
                │  Lihat Tabel Booking  │
                └───────────┬───────────┘
                            │
                            ▼
                ┌───────────────────────┐
                │  Status Booking       │
                │  Apa?                 │
                └───┬───────┬───────┬───┘
                    │       │       │
    [Menunggu]      │       │       │    [Ditolak]
                    │       │       │
                    ▼       ▼       ▼
        ┌──────────────┐ ┌─────┐ ┌──────────────┐
        │ Badge Kuning │ │ ... │ │ Badge Merah  │
        │ "Menunggu    │ │     │ │ "Ditolak"    │
        │  Konfirmasi" │ │     │ │              │
        └──────┬───────┘ │     │ └──────┬───────┘
               │         │     │        │
               ▼         │     │        ▼
        ┌──────────────┐ │     │ ┌──────────────┐
        │ Tunggu Admin │ │     │ │ Tampil Alasan│
        │ Konfirmasi   │ │     │ │ Reject dari  │
        │              │ │     │ │ Admin:       │
        └──────────────┘ │     │ │              │
                         │     │ │ "Maaf, kami  │
                         │     │ │ sedang penuh │
                         │     │ │ pesanan..."  │
                         │     │ └──────────────┘
                         │     │
                         │     │ [Proses]
                         │     │
                         │     ▼
                         │ ┌──────────────┐
                         │ │ Badge Biru   │
                         │ │ "Proses"     │
                         │ └──────┬───────┘
                         │        │
                         │        ▼
                         │ ┌──────────────┐
                         │ │ Sepatu Sedang│
                         │ │ Dikerjakan   │
                         │ └──────────────┘
                         │
                         │ [Selesai]
                         │
                         ▼
                    ┌──────────────┐
                    │ Badge Hijau  │
                    │ "Selesai"    │
                    └──────┬───────┘
                           │
                           ▼
                    ┌──────────────┐
                    │ Tombol:      │
                    │ "Lihat Hasil"│
                    └──────┬───────┘
                           │
                           ▼
                    ┌──────────────┐
                    │ Popup Modal  │
                    │ Tampil Foto  │
                    │ Sepatu Selesai│
                    └──────────────┘
                           │
                           ▼
                        [END]
```

---

### 1.4 CUSTOMER LIHAT NOTIFIKASI

```
                          START
                   (Customer di Dashboard)
                            │
                            ▼
                    ┌───────────────┐
                    │ Klik Icon     │
                    │ Lonceng 🔔    │
                    │ (Badge Merah) │
                    └───────┬───────┘
                            │
                            ▼
                    ┌───────────────┐
                    │ Dropdown      │
                    │ Notifikasi    │
                    │ Terbuka       │
                    └───────┬───────┘
                            │
                            ▼
        ┌───────────────────────────────────────┐
        │        JENIS NOTIFIKASI               │
        └───┬───────────┬───────────┬───────────┘
            │           │           │
    [Proses]│           │[Selesai]  │[Ditolak]
            │           │           │
            ▼           ▼           ▼
    ┌─────────────┐ ┌────────────┐ ┌─────────────┐
    │ 🔄 Sepatu   │ │ ✅ Sepatu  │ │ ❌ Booking  │
    │ Sedang      │ │ Sudah      │ │ Ditolak     │
    │ Diproses    │ │ Selesai!   │ │ oleh Admin  │
    └─────┬───────┘ └─────┬──────┘ └─────┬───────┘
          │               │              │
          ▼               ▼              ▼
    ┌─────────────┐ ┌────────────┐ ┌─────────────┐
    │ BKGxxx      │ │ BKGxxx     │ │ BKGxxx      │
    │ Layanan     │ │ Layanan    │ │ Layanan     │
    │ Tanggal     │ │ Tanggal    │ │ Tanggal     │
    └─────────────┘ └─────┬──────┘ └─────┬───────┘
                          │              │
                          ▼              ▼
                    ┌────────────┐ ┌─────────────┐
                    │ Tombol:    │ │ Box Merah   │
                    │ "Lihat     │ │ Tampil:     │
                    │  Foto      │ │             │
                    │  Hasil"    │ │ 💬 Alasan   │
                    └─────┬──────┘ │ Penolakan:  │
                          │        │             │
                          ▼        │ "Maaf, kami │
                    ┌────────────┐ │ sedang penuh│
                    │ Popup Foto │ │ pesanan..." │
                    │ Selesai    │ └─────────────┘
                    └────────────┘
                          │
                          ▼
                        [END]
```

---

## 2. ADMIN FLOW

### 2.1 ADMIN LOGIN

```
                          START
                            │
                            ▼
                    ┌───────────────┐
                    │ Buka Website  │
                    │ /login        │
                    └───────┬───────┘
                            │
                            ▼
                    ┌───────────────┐
                    │  Form Login   │
                    │  - Email      │
                    │  - Password   │
                    └───────┬───────┘
                            │
                            ▼
                    ┌───────────────┐
                    │ Submit Login  │
                    │ (Admin)       │
                    └───────┬───────┘
                            │
                            ▼
                    ┌───────────────┐
                    │  Validasi     │
                    │  Role = admin?│
                    └───┬───────┬───┘
                        │       │
                   [✓]  │       │ [✗]
                        │       │
                        │       └──────────┐
                        │                  │
                        ▼                  ▼
                ┌───────────────┐   ┌──────────────┐
                │ Login Sukses  │   │ Error:       │
                │ Set Session   │   │ Bukan Admin  │
                │ role='admin'  │   │ atau Wrong   │
                └───────┬───────┘   │ Password     │
                        │           └──────┬───────┘
                        │                  │
                        │      ┌───────────┘
                        │      │
                        ▼      ▼
                ┌───────────────────┐
                │ Redirect to:      │
                │ Admin Dashboard   │
                └────────┬──────────┘
                         │
                         ▼
                       [END]
```

---

### 2.2 ADMIN KELOLA BOOKING

```
                          START
                   (Admin di Dashboard)
                            │
                            ▼
                ┌───────────────────────┐
                │  Dashboard Admin      │
                │  Lihat Tabel Booking  │
                └───────────┬───────────┘
                            │
                            ▼
                ┌───────────────────────┐
                │  Status Booking?      │
                └───┬───────┬───────┬───┘
                    │       │       │
    [Menunggu]      │       │       │    [Proses]
                    │       │       │
                    ▼       │       ▼
        ┌──────────────────┐│   ┌──────────────────┐
        │ Admin Punya 2    ││   │ Tombol Dropdown: │
        │ Pilihan:         ││   │                  │
        │                  ││   │ ○ Selesai        │
        │ 1. Konfirmasi → ││   │   (Upload Foto)  │
        │    Proses        ││   └────────┬─────────┘
        │                  ││            │
        │ 2. Reject ❌    ││            ▼
        │    (Beri Alasan)││   ┌──────────────────┐
        └────────┬─────────┘│   │ Admin Pilih      │
                 │          │   │ "Selesai"        │
                 │          │   └────────┬─────────┘
                 │          │            │
        ┌────────┴─────┐    │            ▼
        │              │    │   ┌──────────────────┐
        ▼              ▼    │   │ Modal Upload     │
 ┌─────────────┐ ┌──────────┴───┤ Foto Bukti       │
 │ Klik        │ │ Klik "Tolak"││ Selesai          │
 │ Dropdown    │ │ Button      ││ (Wajib)          │
 │ Ubah Status │ └──────┬──────┘└────────┬─────────┘
 │ → "Proses"  │        │                │
 └─────┬───────┘        ▼                ▼
       │        ┌──────────────┐ ┌──────────────────┐
       │        │ Modal Reject │ │ Upload Foto      │
       │        │              │ │ Sepatu Selesai   │
       │        │ Input:       │ └────────┬─────────┘
       │        │ "Alasan      │          │
       │        │  Penolakan"  │          ▼
       │        │ (Required)   │ ┌──────────────────┐
       │        └──────┬───────┘ │ Submit           │
       │               │         │ Status = Selesai │
       │               ▼         │ + Foto           │
       │        ┌──────────────┐ └────────┬─────────┘
       │        │ Submit       │          │
       │        │ Status =     │          │
       │        │ "Ditolak"    │          │
       │        │ + Alasan     │          │
       │        └──────┬───────┘          │
       │               │                  │
       ▼               ▼                  ▼
 ┌──────────────────────────────────────────┐
 │      Update Database                      │
 │      Status Booking Berubah               │
 │      Customer Dapat Notifikasi            │
 └────────────────┬─────────────────────────┘
                  │
                  ▼
          ┌───────────────┐
          │ Refresh       │
          │ Dashboard     │
          │ Admin         │
          └───────┬───────┘
                  │
                  ▼
                [END]
```

---

### 2.3 ADMIN REJECT BOOKING (Detail)

```
                          START
               (Admin Lihat Booking Baru)
                            │
                            ▼
                ┌───────────────────────┐
                │ Booking dengan Status │
                │ "Menunggu Konfirmasi" │
                └───────────┬───────────┘
                            │
                            ▼
                ┌───────────────────────┐
                │ Admin Lihat Detail:   │
                │ - ID Booking          │
                │ - Customer Name       │
                │ - Layanan             │
                │ - Tanggal             │
                │ - Foto Sepatu         │
                └───────────┬───────────┘
                            │
                            ▼
                ┌───────────────────────┐
                │ Admin Memutuskan:     │
                │ Tidak Bisa Terima?    │
                │ (Penuh/Sibuk/dll)     │
                └───────────┬───────────┘
                            │
                            ▼
                ┌───────────────────────┐
                │ Klik Tombol ❌ Tolak  │
                └───────────┬───────────┘
                            │
                            ▼
        ┌───────────────────────────────────────┐
        │      MODAL REJECT BOOKING             │
        │ ┌───────────────────────────────────┐ │
        │ │ ❌ Tolak Booking                  │ │
        │ │                                   │ │
        │ │ Berikan alasan penolakan booking  │ │
        │ │ untuk [Nama Customer]             │ │
        │ │                                   │ │
        │ │ ┌─────────────────────────────┐   │ │
        │ │ │ Alasan Penolakan *          │   │ │
        │ │ │ [Text Area - Required]      │   │ │
        │ │ │                             │   │ │
        │ │ │ Contoh:                     │   │ │
        │ │ │ "Maaf, kami sedang penuh    │   │ │
        │ │ │  pesanan. Silakan coba      │   │ │
        │ │ │  lagi minggu depan."        │   │ │
        │ │ └─────────────────────────────┘   │ │
        │ │                                   │ │
        │ │ [Batal]  [Tolak Booking]          │ │
        │ └───────────────────────────────────┘ │
        └───────────────┬───────────────────────┘
                        │
                        ▼
                ┌───────────────┐
                │ Admin Input   │
                │ Alasan        │
                │ (Min 1 char)  │
                └───────┬───────┘
                        │
                        ▼
                ┌───────────────┐
                │ Klik "Tolak   │
                │  Booking"     │
                └───────┬───────┘
                        │
                        ▼
                ┌───────────────┐
                │   Validasi    │
                │   Alasan?     │
                └───┬───────┬───┘
                    │       │
               [✓]  │       │ [✗]
                    │       │
                    │       └──────────┐
                    │                  │
                    ▼                  ▼
            ┌───────────────┐   ┌──────────────┐
            │ API Call:     │   │ Error:       │
            │ POST /api/    │   │ "Alasan harus│
            │ admin/        │   │  diisi!"     │
            │ bookings/{id}/│   └──────┬───────┘
            │ reject        │          │
            │               │          │
            │ Body:         │    ┌─────┘
            │ {             │    │
            │  alasan_      │    │
            │  reject: "..."│    │
            │ }             │    │
            └───────┬───────┘    │
                    │            │
                    ▼            ▼
            ┌───────────────────────┐
            │ Update Database:      │
            │                       │
            │ bookings SET          │
            │ status = 'Ditolak',   │
            │ alasan_reject = '...', │
            │ updated_at = NOW()    │
            └───────────┬───────────┘
                        │
                        ▼
            ┌───────────────────────┐
            │ ✅ Success Alert      │
            │ "Booking berhasil     │
            │  ditolak"             │
            └───────────┬───────────┘
                        │
                        ▼
            ┌───────────────────────┐
            │ Close Modal           │
            │ Refresh Page          │
            └───────────┬───────────┘
                        │
                        ▼
            ┌───────────────────────┐
            │ Booking Hilang dari   │
            │ List "Menunggu"       │
            │                       │
            │ Customer Dapat:       │
            │ - Notifikasi 🔔       │
            │ - Status "Ditolak"    │
            │ - Alasan Reject       │
            └───────────┬───────────┘
                        │
                        ▼
                      [END]
```

---

### 2.4 ADMIN KELOLA LAYANAN

```
                          START
                   (Admin di Dashboard)
                            │
                            ▼
                ┌───────────────────────┐
                │ Klik Menu "Layanan"   │
                │ di Sidebar            │
                └───────────┬───────────┘
                            │
                            ▼
                ┌───────────────────────┐
                │ Halaman Kelola        │
                │ Layanan               │
                │                       │
                │ List Semua Layanan:   │
                │ - Fast Cleaning       │
                │ - Deep Cleaning       │
                │ - White Shoes         │
                │ - Suede Treatment     │
                │ - Unyellowing         │
                └───────────┬───────────┘
                            │
                            ▼
                ┌───────────────────────┐
                │ Admin Mau Apa?        │
                └───┬───────┬───────┬───┘
                    │       │       │
           [Tambah] │       │[Edit] │[Hapus]
                    │       │       │
                    ▼       ▼       ▼
        ┌──────────────┐ ┌────┐ ┌──────────┐
        │ Klik Tombol  │ │... │ │ Klik Del │
        │ "+ Layanan   │ │    │ │ Button   │
        │   Baru"      │ │    │ └─────┬────┘
        └──────┬───────┘ │    │       │
               │         │    │       ▼
               ▼         │    │ ┌──────────┐
        ┌──────────────┐ │    │ │ Confirm? │
        │ Form Tambah  │ │    │ └─────┬────┘
        │ Layanan:     │ │    │       │
        │              │ │    │  [Ya] │
        │ - Nama       │ │    │       ▼
        │ - Deskripsi  │ │    │ ┌──────────┐
        │ - Harga      │ │    │ │ Delete   │
        │ - Estimasi   │ │    │ │ Layanan  │
        └──────┬───────┘ │    │ └──────────┘
               │         │    │
               ▼         │    │ [Edit]
        ┌──────────────┐ │    │
        │ Submit Data  │ │    ▼
        └──────┬───────┘ │ ┌──────────┐
               │         │ │ Form Edit│
               │         │ │ Layanan  │
               │         │ │ (Pre-    │
               │         │ │  filled) │
               │         │ └─────┬────┘
               │         │       │
               ▼         │       ▼
        ┌──────────────────────────┐
        │ Simpan/Update Database   │
        └──────────┬───────────────┘
                   │
                   ▼
        ┌──────────────────┐
        │ Refresh Halaman  │
        │ Layanan          │
        └──────────────────┘
                   │
                   ▼
                 [END]
```

---

## 📊 FLOWCHART SUMMARY

### Customer Journey:
```
Register → Login → Dashboard → Booking Baru
                      ↓
    ┌─────────────────┴─────────────────┐
    │                                   │
    ▼                                   ▼
Lihat Status                    Lihat Notifikasi
    │                                   │
    ▼                                   ▼
[Menunggu] → [Proses] → [Selesai] → Lihat Foto
    │
    ▼
[Ditolak] → Lihat Alasan
```

### Admin Journey:
```
Login → Dashboard → Kelola Booking
           ↓
    ┌──────┴──────┐
    │             │
    ▼             ▼
Kelola        Kelola
Layanan       Customers
    │             │
    └──────┬──────┘
           ▼
    Update Status
    atau Reject
    (Beri Alasan)
```

---

## 🔄 INTERAKSI ANTAR USER

```
CUSTOMER                          SYSTEM                          ADMIN
   │                                 │                               │
   │──── Buat Booking ──────────────►│                               │
   │                                 │                               │
   │◄──── Booking ID: BKGxxx ────────│                               │
   │     Status: Menunggu            │                               │
   │                                 │                               │
   │                                 │◄──── Login Admin ─────────────│
   │                                 │                               │
   │                                 │◄──── Lihat Booking Baru ──────│
   │                                 │                               │
   │                                 │◄──── Pilihan: ────────────────│
   │                                 │      1. Konfirmasi → Proses   │
   │                                 │      2. Reject + Alasan       │
   │                                 │                               │
   │                                 │                               │
   │                     ┌───────────┴───────────┐                   │
   │                     │                       │                   │
   │                     ▼                       ▼                   │
   │        [DITERIMA & PROSES]        [DITOLAK + ALASAN]            │
   │                     │                       │                   │
   │◄──── Notif 🔔 ──────│                       │                   │
   │     "Proses"        │                       │                   │
   │                     │                       │                   │
   │                     ▼                       ▼                   │
   │                     │                  Notif 🔔 ────────────────►│
   │                     │                  "Ditolak"                 │
   │                     │                  + Alasan                  │
   │◄──── Update ────────│                                            │
   │     Status          │                                            │
   │     "Selesai" +     │                                            │
   │     Foto Hasil      │                                            │
   │                     │                                            │
   ▼                     ▼                                            ▼
```

---

## 🎯 KEY FEATURES FLOW

### 1. EXPRESS DELIVERY FLOW
```
Customer Booking → Pilih Deadline:
                   - 3 Hari: Gratis
                   - 2 Hari: Gratis
                   - 1 Hari: +Rp 5.000 (Express)
                   ↓
                Auto Kalkulasi Total:
                = (Harga Layanan × Jumlah) + Biaya Express
                   ↓
                Submit Booking
```

### 2. REJECT WITH REASON FLOW
```
Admin Dashboard → Booking "Menunggu Konfirmasi"
                  ↓
         Klik ❌ Tolak → Modal Input Alasan (Required)
                  ↓
         Submit → Update DB: Status = "Ditolak"
                              alasan_reject = "..."
                  ↓
         Customer Dapat Notifikasi 🔔
         dengan Alasan Lengkap
```

### 3. NOTIFICATION FLOW
```
Customer Login → Cek Update Booking (24 jam terakhir)
                 ↓
         Ada Update? → Badge Merah di Lonceng 🔔
                 ↓
         Klik Lonceng → Dropdown Notifikasi:
                        - ✅ Selesai (+ Tombol Lihat Foto)
                        - 🔄 Proses
                        - ❌ Ditolak (+ Alasan Langsung Tampil)
```

---

## 📝 NOTES

1. **Validasi di Setiap Step:**
   - Form validation sebelum submit
   - Session check untuk proteksi route
   - Role-based access control (Customer vs Admin)

2. **Error Handling:**
   - Semua error ditampilkan dengan alert/notification
   - User diberi pilihan "Coba Lagi"
   - Log error di backend untuk debugging

3. **User Experience:**
   - Loading state saat proses submit
   - Success message setelah action berhasil
   - Real-time update tanpa perlu manual refresh (untuk notifikasi)

4. **Security:**
   - Password hashing (bcrypt)
   - Session-based authentication
   - CSRF protection
   - Input sanitization

---

**Dibuat untuk:** Project PKL - SYH Cleaning System  
**Tanggal:** 31 Desember 2025  
**Version:** 1.0
