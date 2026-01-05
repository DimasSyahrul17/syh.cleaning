# 🚀 QUICK START GUIDE - SYH.CLEANING

> Panduan cepat untuk setup dan testing sistem booking cuci sepatu

---

## ✅ STEP 1: Import Database

### Via Command Line (Recommended):
```bash
# 1. Buka Terminal/CMD di Laragon
# 2. Masuk ke MySQL:
mysql -u root -p

# 3. (Enter jika tidak ada password)
# 4. Jalankan perintah berikut:
CREATE DATABASE syh_cleaning;
USE syh_cleaning;
source c:/laragon/www/syh.cleaning/database/syh_cleaning.sql;
SHOW TABLES;
EXIT;
```

### Via phpMyAdmin:
1. Buka browser: `http://localhost/phpmyadmin`
2. Klik **"New"** di sidebar kiri
3. Database name: `syh_cleaning`
4. Klik **"Create"**
5. Klik database **"syh_cleaning"** yang baru dibuat
6. Tab **"Import"**
7. Choose File: `c:\laragon\www\syh.cleaning\database\syh_cleaning.sql`
8. Klik **"Go"**
9. Success! ✅

---

## ✅ STEP 2: Konfigurasi Environment

```bash
# 1. Copy file env menjadi .env
copy env .env

# 2. Edit file .env (buka dengan Notepad++ atau VS Code)
```

**Pastikan setting ini di `.env`:**
```env
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080'

database.default.hostname = localhost
database.default.database = syh_cleaning
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.charset  = utf8mb4
database.default.DBCollat = utf8mb4_unicode_ci
```

**Save file `.env`!** ⚠️

---

## ✅ STEP 3: Jalankan Server

```bash
# 1. Buka Terminal/CMD di folder project
cd c:\laragon\www\syh.cleaning

# 2. Jalankan server CI4
php spark serve

# Output:
# CodeIgniter development server started: http://localhost:8080
```

**Jangan tutup terminal!** Server berjalan di sini.

---

## ✅ STEP 4: Test Frontend

Buka browser dan akses:

### 1. Landing Page
```
http://localhost:8080
```
✅ Harus muncul landing page dengan:
- Logo SYH.CLEANING
- Purple-pink gradient hero
- 5 service cards (Fast Cleaning, Deep Cleaning, dll)
- FREE DELIVERY badge

### 2. Register Page
```
http://localhost:8080/register
```
✅ Form registrasi customer

### 3. Login Page
```
http://localhost:8080/login
```
✅ Form login dengan role selector

---

## ✅ STEP 5: Test API dengan Postman/Thunder Client

### Import Postman Collection:
1. Buka **Postman** atau **Thunder Client** (VS Code Extension)
2. Import file: `c:\laragon\www\syh.cleaning\postman_collection.json`
3. Akan muncul folder **"SYH.CLEANING API Collection"**

---

### 🔥 Test Sequence (Ikuti Urutan Ini):

#### 1️⃣ Test Register Customer
**Request:**
```http
POST http://localhost:8080/api/auth/register
Content-Type: application/json

{
    "nama": "Test User",
    "email": "test@email.com",
    "no_hp": "081234567890",
    "password": "test123",
    "password_confirm": "test123"
}
```

**Expected Response (201):**
```json
{
    "status": "success",
    "message": "Registrasi berhasil! Silakan login.",
    "data": {
        "nama": "Test User",
        "email": "test@email.com",
        "no_hp": "081234567890"
    }
}
```

✅ **Berhasil jika:** status = success

---

#### 2️⃣ Test Login Admin
**Request:**
```http
POST http://localhost:8080/api/auth/login
Content-Type: application/json

{
    "identifier": "admin@syhcleaning.com",
    "password": "admin123"
}
```

**Expected Response (200):**
```json
{
    "status": "success",
    "message": "Login berhasil",
    "data": {
        "user": {
            "id": 1,
            "nama": "Admin SYH",
            "email": "admin@syhcleaning.com",
            "role": "admin"
        },
        "role": "admin"
    }
}
```

✅ **Berhasil jika:** role = admin

⚠️ **IMPORTANT:** Setelah login berhasil, **COPY session cookie** dari Response Headers!

---

#### 3️⃣ Test Get All Services (Public - No Auth Required)
**Request:**
```http
GET http://localhost:8080/api/services
```

**Expected Response (200):**
```json
{
    "status": "success",
    "message": "Data layanan berhasil diambil",
    "data": [
        {
            "id": 1,
            "nama_layanan": "Fast Cleaning",
            "harga": "30000.00",
            "estimasi_hari": 1
        },
        {
            "id": 2,
            "nama_layanan": "Deep Cleaning",
            "harga": "35000.00",
            "estimasi_hari": 3
        }
        // ... 5 services total
    ]
}
```

✅ **Berhasil jika:** ada 5 layanan

---

#### 4️⃣ Test Login Customer
**Request:**
```http
POST http://localhost:8080/api/auth/login
Content-Type: application/json

{
    "identifier": "john@email.com",
    "password": "customer123"
}
```

**Expected Response (200):**
```json
{
    "status": "success",
    "data": {
        "user": {
            "id": 2,
            "nama": "John Doe",
            "role": "customer"
        },
        "role": "customer"
    }
}
```

✅ **Berhasil jika:** role = customer

---

#### 5️⃣ Test Create Booking (Requires Customer Login)
**Request:**
```http
POST http://localhost:8080/api/customer/bookings
Content-Type: application/json
Cookie: ci_session=<paste_cookie_here>

{
    "service_id": 1,
    "jumlah_sepatu": 2,
    "tanggal_masuk": "2025-01-15",
    "catatan": "Sepatu sneakers putih"
}
```

**Expected Response (201):**
```json
{
    "status": "success",
    "message": "Booking berhasil dibuat. Menunggu konfirmasi admin.",
    "data": {
        "id": 4,
        "nama_customer": "John Doe",
        "nama_layanan": "Fast Cleaning",
        "jumlah_sepatu": 2,
        "status": "Menunggu Konfirmasi",
        "total_harga": "60000.00"
    }
}
```

✅ **Berhasil jika:** status = Menunggu Konfirmasi, total_harga = 60000

---

#### 6️⃣ Test Get My Bookings (Customer)
**Request:**
```http
GET http://localhost:8080/api/customer/bookings
Cookie: ci_session=<customer_session>
```

**Expected Response (200):**
```json
{
    "status": "success",
    "message": "Data booking berhasil diambil",
    "data": [
        {
            "id": 4,
            "nama_layanan": "Fast Cleaning",
            "jumlah_sepatu": 2,
            "status": "Menunggu Konfirmasi",
            "total_harga": "60000.00"
        }
    ]
}
```

✅ **Berhasil jika:** muncul booking yang tadi dibuat

---

#### 7️⃣ Test Get All Bookings (Admin)
**Login dulu sebagai admin**, lalu:

**Request:**
```http
GET http://localhost:8080/api/admin/bookings
Cookie: ci_session=<admin_session>
```

**Expected Response (200):**
```json
{
    "status": "success",
    "message": "Data booking berhasil diambil",
    "total": 4,
    "data": [
        {
            "id": 1,
            "nama_customer": "John Doe",
            "nama_layanan": "Fast Cleaning",
            "status": "Proses"
        }
        // ... all bookings
    ]
}
```

✅ **Berhasil jika:** total > 0, ada data dari semua customer

---

#### 8️⃣ Test Update Booking Status (Admin)
**Request:**
```http
PUT http://localhost:8080/api/admin/bookings/4/status
Content-Type: application/json
Cookie: ci_session=<admin_session>

{
    "status": "Selesai"
}
```

**Expected Response (200):**
```json
{
    "status": "success",
    "message": "Status booking berhasil diubah menjadi 'Selesai'",
    "data": {
        "id": 4,
        "status": "Selesai",
        "nama_customer": "John Doe"
    }
}
```

✅ **Berhasil jika:** status berubah menjadi "Selesai"

---

#### 9️⃣ Test Get Laporan (Admin)
**Request:**
```http
GET http://localhost:8080/api/admin/laporan?start_date=2025-01-01&end_date=2025-01-31
Cookie: ci_session=<admin_session>
```

**Expected Response (200):**
```json
{
    "status": "success",
    "message": "Laporan berhasil diambil",
    "periode": {
        "start_date": "2025-01-01",
        "end_date": "2025-01-31"
    },
    "data": {
        "total_booking": 4,
        "total_pendapatan": "Rp 200.000",
        "total_pendapatan_raw": 200000,
        "detail_status": {
            "selesai": 2,
            "proses": 1,
            "menunggu": 1
        }
    }
}
```

✅ **Berhasil jika:** ada total_pendapatan dan detail_status

---

#### 🔟 Test Create New Service (Admin)
**Request:**
```http
POST http://localhost:8080/api/admin/services
Content-Type: application/json
Cookie: ci_session=<admin_session>

{
    "nama_layanan": "Express Cleaning",
    "deskripsi": "Layanan cuci express 3 jam jadi",
    "harga": 50000,
    "estimasi_hari": 1
}
```

**Expected Response (201):**
```json
{
    "status": "success",
    "message": "Layanan berhasil ditambahkan",
    "data": {
        "nama_layanan": "Express Cleaning",
        "harga": 50000,
        "estimasi_hari": 1
    }
}
```

✅ **Berhasil jika:** status = success

---

## 🎯 TEST SUMMARY CHECKLIST

Centang jika berhasil:

- [ ] ✅ Database imported successfully
- [ ] ✅ Server running di http://localhost:8080
- [ ] ✅ Landing page tampil dengan logo dan 5 services
- [ ] ✅ Register customer berhasil (201)
- [ ] ✅ Login admin berhasil (200)
- [ ] ✅ Login customer berhasil (200)
- [ ] ✅ Get all services berhasil (200)
- [ ] ✅ Create booking berhasil (201)
- [ ] ✅ Get my bookings berhasil (200)
- [ ] ✅ Admin get all bookings berhasil (200)
- [ ] ✅ Update booking status berhasil (200)
- [ ] ✅ Get laporan berhasil (200)
- [ ] ✅ Create new service berhasil (201)

---

## 🐛 TROUBLESHOOTING

### Error: Database connection failed
```bash
# Solusi:
1. Cek MySQL service di Laragon (harus running)
2. Cek .env database settings
3. Pastikan database 'syh_cleaning' sudah dibuat
```

### Error: 401 Unauthorized
```bash
# Solusi:
1. Login dulu untuk mendapatkan session cookie
2. Copy session cookie dari Response Headers
3. Paste di Header Cookie untuk request selanjutnya
```

### Error: 403 Forbidden
```bash
# Solusi:
1. Pastikan role user sesuai (admin untuk admin endpoints, customer untuk customer endpoints)
2. Re-login jika session expired
```

### Error: 404 Not Found
```bash
# Solusi:
1. Pastikan server running: php spark serve
2. Cek URL endpoint (case sensitive)
3. Cek app/Config/Routes.php
```

### Error: 500 Internal Server Error
```bash
# Solusi:
1. Cek writable/logs/log-{date}.php untuk error detail
2. Pastikan folder writable/ memiliki permission write
3. Cek validasi input request
```

---

## 📊 TESTING FLOW DIAGRAM

```
1. Import Database ✅
        ↓
2. Setup .env ✅
        ↓
3. Run Server (php spark serve) ✅
        ↓
4. Test Frontend (landing page) ✅
        ↓
5. Test API - Register ✅
        ↓
6. Test API - Login Admin ✅
        ↓
7. Test API - Get Services ✅
        ↓
8. Test API - Login Customer ✅
        ↓
9. Test API - Create Booking ✅
        ↓
10. Test API - Get Bookings ✅
        ↓
11. Test API - Admin Endpoints ✅
        ↓
12. Test API - Laporan ✅
        ↓
ALL TESTS PASSED! 🎉
```

---

## 📁 FILE REFERENCES

- **Database Schema:** `database/syh_cleaning.sql`
- **API Documentation:** `API_DOCUMENTATION.md`
- **Project README:** `README_PROJECT.md`
- **Postman Collection:** `postman_collection.json`
- **This Guide:** `QUICK_START.md`

---

## 🔑 DEFAULT ACCOUNTS

### Admin:
- Email: `admin@syhcleaning.com`
- Password: `admin123`
- Role: `admin`

### Customer (Test):
- Email: `john@email.com`
- Password: `customer123`
- Role: `customer`

### Customer (Sample 2):
- Email: `jane@email.com`
- Password: `customer123`
- Role: `customer`

---

## 📚 ADDITIONAL RESOURCES

- **CodeIgniter 4 Docs:** https://codeigniter.com/user_guide/
- **Postman Download:** https://www.postman.com/downloads/
- **Thunder Client (VS Code):** Search "Thunder Client" in Extensions

---

**Happy Testing! 🚀**

Jika ada error atau pertanyaan, cek:
1. `writable/logs/log-{date}.php` untuk error log
2. `API_DOCUMENTATION.md` untuk endpoint reference
3. `README_PROJECT.md` untuk troubleshooting guide
