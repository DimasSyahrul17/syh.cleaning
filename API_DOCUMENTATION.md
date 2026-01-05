# SISTEM BOOKING CUCI SEPATU - SYH.CLEANING
## Backend API Documentation

### Database: MySQL (Laragon)
Database Name: `syh_cleaning`

---

## 🔐 AUTHENTICATION API

### 1. Register Customer
**Endpoint:** `POST /api/auth/register`
**Body:**
```json
{
    "nama": "John Doe",
    "email": "john@email.com",
    "no_hp": "081234567890",
    "password": "customer123",
    "password_confirm": "customer123"
}
```

**Response Success (201):**
```json
{
    "status": "success",
    "message": "Registrasi berhasil! Silakan login.",
    "data": {
        "nama": "John Doe",
        "email": "john@email.com",
        "no_hp": "081234567890"
    }
}
```

**Response Error (400):**
```json
{
    "status": "error",
    "message": "Validasi gagal",
    "errors": {
        "email": "Email sudah terdaftar",
        "password": "Password minimal 6 karakter"
    }
}
```

---

### 2. Login (Admin & Customer)
**Endpoint:** `POST /api/auth/login`
**Body:**
```json
{
    "identifier": "john@email.com",
    "password": "customer123"
}
```
*Note: identifier bisa email ATAU nomor HP*

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Login berhasil",
    "data": {
        "user": {
            "id": 1,
            "nama": "John Doe",
            "email": "john@email.com",
            "no_hp": "081234567890",
            "role": "customer"
        },
        "role": "customer"
    }
}
```

**Response Error (401):**
```json
{
    "status": "error",
    "message": "Email/No HP atau Password salah"
}
```

---

### 3. Logout
**Endpoint:** `POST /api/auth/logout`
**Headers:** Session Cookie

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Logout berhasil"
}
```

---

### 4. Check Auth Status
**Endpoint:** `GET /api/auth/me`
**Headers:** Session Cookie

**Response Success (200):**
```json
{
    "status": "success",
    "data": {
        "user_id": 1,
        "nama": "John Doe",
        "email": "john@email.com",
        "no_hp": "081234567890",
        "role": "customer"
    }
}
```

---

## 👟 SERVICES API (Public)

### 1. Get All Services
**Endpoint:** `GET /api/services`

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Data layanan berhasil diambil",
    "data": [
        {
            "id": 1,
            "nama_layanan": "Fast Cleaning",
            "deskripsi": "Layanan cuci cepat untuk sepatu Anda",
            "harga": "30000.00",
            "estimasi_hari": 1,
            "created_at": "2025-01-01 10:00:00"
        },
        {
            "id": 2,
            "nama_layanan": "Deep Cleaning",
            "deskripsi": "Pembersihan menyeluruh",
            "harga": "35000.00",
            "estimasi_hari": 3
        }
    ]
}
```

---

### 2. Get Service By ID
**Endpoint:** `GET /api/services/{id}`

**Response Success (200):**
```json
{
    "status": "success",
    "data": {
        "id": 1,
        "nama_layanan": "Fast Cleaning",
        "harga": "30000.00",
        "estimasi_hari": 1
    }
}
```

---

## 📦 CUSTOMER API (Protected - Harus Login)

### 1. Create Booking
**Endpoint:** `POST /api/customer/bookings`
**Headers:** Session Cookie (customer)
**Body:**
```json
{
    "service_id": 1,
    "jumlah_sepatu": 2,
    "tanggal_masuk": "2025-01-15",
    "catatan": "Sepatu sneakers putih"
}
```

**Response Success (201):**
```json
{
    "status": "success",
    "message": "Booking berhasil dibuat. Menunggu konfirmasi admin.",
    "data": {
        "id": 10,
        "user_id": 2,
        "nama_customer": "John Doe",
        "email": "john@email.com",
        "no_hp": "081234567890",
        "service_id": 1,
        "nama_layanan": "Fast Cleaning",
        "harga_satuan": "30000.00",
        "jumlah_sepatu": 2,
        "tanggal_masuk": "2025-01-15",
        "catatan": "Sepatu sneakers putih",
        "status": "Menunggu Konfirmasi",
        "total_harga": "60000.00"
    }
}
```

**Response Error (401):**
```json
{
    "status": "error",
    "message": "Anda harus login terlebih dahulu"
}
```

---

### 2. Get My Bookings
**Endpoint:** `GET /api/customer/bookings`
**Headers:** Session Cookie (customer)

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Data booking berhasil diambil",
    "data": [
        {
            "id": 10,
            "user_id": 2,
            "service_id": 1,
            "nama_layanan": "Fast Cleaning",
            "harga_satuan": "30000.00",
            "estimasi_hari": 1,
            "jumlah_sepatu": 2,
            "tanggal_masuk": "2025-01-15",
            "catatan": "Sepatu sneakers putih",
            "status": "Menunggu Konfirmasi",
            "total_harga": "60000.00",
            "created_at": "2025-01-10 14:30:00"
        }
    ]
}
```

---

### 3. Get Booking Detail
**Endpoint:** `GET /api/customer/bookings/{id}`
**Headers:** Session Cookie (customer)

**Response Success (200):**
```json
{
    "status": "success",
    "data": {
        "id": 10,
        "user_id": 2,
        "nama_customer": "John Doe",
        "email": "john@email.com",
        "no_hp": "081234567890",
        "service_id": 1,
        "nama_layanan": "Fast Cleaning",
        "jumlah_sepatu": 2,
        "total_harga": "60000.00",
        "status": "Proses"
    }
}
```

---

## 👨‍💼 ADMIN API (Protected - Harus Login sebagai Admin)

### 1. Create Service
**Endpoint:** `POST /api/admin/services`
**Headers:** Session Cookie (admin)
**Body:**
```json
{
    "nama_layanan": "Premium Cleaning",
    "deskripsi": "Layanan premium dengan perawatan maksimal",
    "harga": 75000,
    "estimasi_hari": 5
}
```

**Response Success (201):**
```json
{
    "status": "success",
    "message": "Layanan berhasil ditambahkan",
    "data": {
        "nama_layanan": "Premium Cleaning",
        "deskripsi": "Layanan premium dengan perawatan maksimal",
        "harga": 75000,
        "estimasi_hari": 5
    }
}
```

---

### 2. Update Service
**Endpoint:** `PUT /api/admin/services/{id}`
**Headers:** Session Cookie (admin)
**Body:**
```json
{
    "harga": 80000,
    "estimasi_hari": 4
}
```

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Layanan berhasil diupdate"
}
```

---

### 3. Delete Service
**Endpoint:** `DELETE /api/admin/services/{id}`
**Headers:** Session Cookie (admin)

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Layanan berhasil dihapus"
}
```

---

### 4. Get All Bookings
**Endpoint:** `GET /api/admin/bookings`
**Headers:** Session Cookie (admin)

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Data booking berhasil diambil",
    "total": 5,
    "data": [
        {
            "id": 1,
            "user_id": 2,
            "nama_customer": "John Doe",
            "email": "john@email.com",
            "no_hp": "081234567890",
            "service_id": 1,
            "nama_layanan": "Fast Cleaning",
            "harga_satuan": "30000.00",
            "jumlah_sepatu": 2,
            "tanggal_masuk": "2025-01-15",
            "catatan": "Sepatu sneakers putih",
            "status": "Proses",
            "total_harga": "60000.00"
        }
    ]
}
```

---

### 5. Get Bookings By Status
**Endpoint:** `GET /api/admin/bookings/status/{status}`
**Headers:** Session Cookie (admin)
**Status Options:** `Menunggu Konfirmasi`, `Diterima`, `Proses`, `Selesai`, `Diambil`, `Dibatalkan`

**Example:** `GET /api/admin/bookings/status/Proses`

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Data booking dengan status 'Proses'",
    "total": 2,
    "data": [...]
}
```

---

### 6. Update Booking Status
**Endpoint:** `PUT /api/admin/bookings/{id}/status`
**Headers:** Session Cookie (admin)
**Body:**
```json
{
    "status": "Selesai"
}
```

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Status booking berhasil diubah menjadi 'Selesai'",
    "data": {
        "id": 1,
        "status": "Selesai",
        "nama_customer": "John Doe",
        "nama_layanan": "Fast Cleaning"
    }
}
```

**Response Error (400):**
```json
{
    "status": "error",
    "message": "Status tidak valid",
    "valid_status": [
        "Menunggu Konfirmasi",
        "Diterima",
        "Proses",
        "Selesai",
        "Diambil",
        "Dibatalkan"
    ]
}
```

---

### 7. Delete Booking
**Endpoint:** `DELETE /api/admin/bookings/{id}`
**Headers:** Session Cookie (admin)

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Booking berhasil dihapus"
}
```

---

### 8. Get Laporan
**Endpoint:** `GET /api/admin/laporan?start_date=2025-01-01&end_date=2025-01-31`
**Headers:** Session Cookie (admin)
**Query Params:** 
- `start_date` (optional)
- `end_date` (optional)

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Laporan berhasil diambil",
    "periode": {
        "start_date": "2025-01-01",
        "end_date": "2025-01-31"
    },
    "data": {
        "total_booking": 15,
        "total_pendapatan": "Rp 1.250.000",
        "total_pendapatan_raw": 1250000,
        "detail_status": {
            "selesai": 8,
            "proses": 4,
            "menunggu": 3
        }
    }
}
```

---

### 9. Get All Customers
**Endpoint:** `GET /api/admin/customers`
**Headers:** Session Cookie (admin)

**Response Success (200):**
```json
{
    "status": "success",
    "message": "Data customer berhasil diambil",
    "total": 10,
    "data": [
        {
            "id": 2,
            "nama": "John Doe",
            "email": "john@email.com",
            "no_hp": "081234567890",
            "created_at": "2025-01-01 10:00:00"
        }
    ]
}
```

---

## 🔒 AUTHENTICATION & AUTHORIZATION

### Session-based Authentication
Sistem menggunakan **Session PHP** untuk autentikasi.

### Filter/Middleware:
1. **AuthFilter** - Cek user sudah login
2. **AdminFilter** - Cek user adalah admin
3. **CustomerFilter** - Cek user adalah customer

### Response Codes:
- `200` - Success
- `201` - Created
- `400` - Bad Request / Validation Error
- `401` - Unauthorized (Belum Login)
- `403` - Forbidden (Akses Ditolak)
- `404` - Not Found
- `500` - Server Error

---

## 📊 STATUS BOOKING
1. **Menunggu Konfirmasi** - Booking baru dari customer
2. **Diterima** - Admin sudah konfirmasi
3. **Proses** - Sedang dikerjakan
4. **Selesai** - Sudah selesai, siap diambil
5. **Diambil** - Sudah diambil customer
6. **Dibatalkan** - Dibatalkan

---

## 🔑 DEFAULT CREDENTIALS

### Admin:
- Email: `admin@syhcleaning.com`
- Password: `admin123`

### Customer (Test):
- Email: `john@email.com`
- Password: `customer123`

---

## 📦 CARA SETUP

### 1. Import Database
```bash
mysql -u root -p
source c:/laragon/www/syh.cleaning/database/syh_cleaning.sql
```

### 2. Test API dengan Postman/Thunder Client
Import collection dan mulai testing!

### 3. Jalankan Server
```bash
php spark serve
```

### 4. Base URL
```
http://localhost:8080
```

---

## ✅ FITUR KEAMANAN
- Password hashing dengan `password_hash()`
- Session-based authentication
- Filter/Middleware untuk proteksi route
- Validasi input
- Foreign key constraints
- SQL injection protection (Query Builder)

---

**Happy Coding! 🚀**
