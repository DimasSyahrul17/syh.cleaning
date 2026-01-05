# 👟 SYH.CLEANING - Sistem Booking Jasa Cuci Sepatu

![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.x-orange)
![PHP](https://img.shields.io/badge/PHP-8.1+-blue)
![MySQL](https://img.shields.io/badge/MySQL-8.0-green)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-3.x-38bdf8)

> **Proyek PKL** - Sistem Booking Online untuk UMKM Jasa Cuci Sepatu dengan Backend API menggunakan CodeIgniter 4

---

## 📋 Deskripsi Proyek

**SYH.CLEANING** adalah sistem booking online untuk jasa cuci sepatu yang menyediakan berbagai layanan:
- Fast Cleaning (Rp 30.000)
- Deep Cleaning (Rp 35.000) 
- White Shoes (Rp 40.000)
- Suede Treatment (Rp 45.000)
- Unyellowing (Rp 50.000)

**Fitur Utama:**
✅ **FREE DELIVERY** - Gratis antar jemput sepatu  
✅ **Multi-Role System** - Admin & Customer  
✅ **RESTful API** - Backend dengan JSON response  
✅ **Real-time Status** - Tracking status booking  
✅ **Laporan Admin** - Report pendapatan & statistik  

---

## 🛠 Tech Stack

### Backend:
- **Framework:** CodeIgniter 4.x
- **Database:** MySQL 8.0
- **Authentication:** Session-based dengan password_hash()
- **API Format:** JSON (ResponseTrait)
- **Security:** Filters (Auth, Admin, Customer)

### Frontend:
- **CSS Framework:** Tailwind CSS 3.x (CDN)
- **Theme:** Purple-Pink Gradient
- **Logo:** SYH.CLEANING.png

---

## 📁 Struktur Database

### Tabel Users
```sql
- id (PK)
- nama
- email (UNIQUE)
- no_hp (UNIQUE)
- password (HASHED)
- role (admin/customer)
- created_at, updated_at
```

### Tabel Services
```sql
- id (PK)
- nama_layanan
- deskripsi
- harga (DECIMAL)
- estimasi_hari
- created_at, updated_at
```

### Tabel Bookings
```sql
- id (PK)
- user_id (FK)
- service_id (FK)
- jumlah_sepatu
- tanggal_masuk
- catatan
- status (ENUM: Menunggu Konfirmasi, Diterima, Proses, Selesai, Diambil, Dibatalkan)
- total_harga (DECIMAL)
- created_at, updated_at
```

**Relasi:**
- `bookings.user_id` → `users.id` (ON DELETE CASCADE)
- `bookings.service_id` → `services.id` (ON DELETE CASCADE)

---

## 🚀 Setup & Installation

### 1. Prerequisites
- PHP 8.1 or higher
- MySQL 8.0
- Composer
- Laragon (recommended) atau XAMPP

### 2. Clone Repository
```bash
cd c:/laragon/www
git clone <repository-url> syh.cleaning
cd syh.cleaning
```

### 3. Install Dependencies
```bash
composer install
```

### 4. Environment Setup
```bash
copy env .env
```

Edit `.env`:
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

### 5. Import Database
**Opsi 1: Via Command Line**
```bash
mysql -u root -p
CREATE DATABASE syh_cleaning;
USE syh_cleaning;
source c:/laragon/www/syh.cleaning/database/syh_cleaning.sql;
EXIT;
```

**Opsi 2: Via phpMyAdmin**
1. Buka http://localhost/phpmyadmin
2. Buat database baru: `syh_cleaning`
3. Import file: `database/syh_cleaning.sql`

### 6. Jalankan Server
```bash
php spark serve
```

**Server akan berjalan di:** http://localhost:8080

---

## 🔑 Default Credentials

### Admin Login:
- **Email:** admin@syhcleaning.com
- **Password:** admin123

### Customer Test:
- **Email:** john@email.com
- **Password:** customer123

---

## 📚 API Documentation

Baca dokumentasi lengkap API di: **[API_DOCUMENTATION.md](API_DOCUMENTATION.md)**

### Endpoint Summary:

#### 🔐 Authentication
- `POST /api/auth/register` - Registrasi customer baru
- `POST /api/auth/login` - Login (email/no_hp + password)
- `POST /api/auth/logout` - Logout
- `GET /api/auth/me` - Check auth status

#### 👟 Services (Public)
- `GET /api/services` - Semua layanan
- `GET /api/services/{id}` - Detail layanan

#### 📦 Customer (Protected)
- `POST /api/customer/bookings` - Buat booking baru
- `GET /api/customer/bookings` - Riwayat booking saya
- `GET /api/customer/bookings/{id}` - Detail booking

#### 👨‍💼 Admin (Protected)
- `POST /api/admin/services` - Tambah layanan
- `PUT /api/admin/services/{id}` - Update layanan
- `DELETE /api/admin/services/{id}` - Hapus layanan
- `GET /api/admin/bookings` - Semua booking
- `GET /api/admin/bookings/status/{status}` - Filter by status
- `PUT /api/admin/bookings/{id}/status` - Update status booking
- `DELETE /api/admin/bookings/{id}` - Hapus booking
- `GET /api/admin/laporan?start_date=&end_date=` - Generate laporan
- `GET /api/admin/customers` - Semua customer

---

## 🧪 Testing API

### Menggunakan Postman/Thunder Client:

**1. Test Register:**
```bash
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

**2. Test Login:**
```bash
POST http://localhost:8080/api/auth/login
Content-Type: application/json

{
    "identifier": "admin@syhcleaning.com",
    "password": "admin123"
}
```

**3. Test Get Services (Public):**
```bash
GET http://localhost:8080/api/services
```

**4. Test Create Booking (Requires Login):**
```bash
POST http://localhost:8080/api/customer/bookings
Content-Type: application/json
Cookie: ci_session=<session_cookie>

{
    "service_id": 1,
    "jumlah_sepatu": 2,
    "tanggal_masuk": "2025-01-15",
    "catatan": "Sepatu sneakers putih"
}
```

---

## 📂 Struktur File Penting

```
syh.cleaning/
├── app/
│   ├── Controllers/
│   │   ├── Auth.php                 # Authentication API
│   │   ├── CustomerController.php   # Customer endpoints
│   │   └── Admin.php                # Admin endpoints
│   ├── Models/
│   │   ├── UserModel.php            # User CRUD
│   │   ├── ServiceModel.php         # Service CRUD
│   │   └── BookingModel.php         # Booking CRUD + Laporan
│   ├── Filters/
│   │   ├── AuthFilter.php           # Cek login
│   │   ├── AdminFilter.php          # Cek admin role
│   │   └── CustomerFilter.php       # Cek customer role
│   ├── Config/
│   │   ├── Routes.php               # API routing
│   │   ├── Filters.php              # Filter registration
│   │   └── Database.php             # MySQL config
│   └── Views/
│       ├── layouts/                 # Header, Navbar, Footer
│       ├── home/landing.php         # Landing page
│       ├── auth/                    # Register, Login
│       ├── customer/                # Dashboard, Booking
│       └── admin/dashboard.php      # Admin panel
├── database/
│   └── syh_cleaning.sql             # Database schema + data
├── public/
│   ├── index.php                    # Entry point
│   └── assets/images/
│       └── SYH.CLEANING.png         # Logo
├── API_DOCUMENTATION.md             # Dokumentasi API lengkap
└── README_PROJECT.md                # File ini
```

---

## 🔒 Keamanan

### 1. Password Hashing
Menggunakan `password_hash()` dan `password_verify()` PHP:
```php
// UserModel.php
protected $beforeInsert = ['hashPassword'];
protected $beforeUpdate = ['hashPassword'];

protected function hashPassword(array $data) {
    if (isset($data['data']['password'])) {
        $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
    }
    return $data;
}
```

### 2. Filters/Middleware
- **AuthFilter:** Cek apakah user sudah login
- **AdminFilter:** Cek apakah user adalah admin
- **CustomerFilter:** Cek apakah user adalah customer

### 3. SQL Injection Protection
Menggunakan Query Builder CI4 (otomatis escape):
```php
$this->db->table('bookings')
    ->where('user_id', $userId)
    ->get();
```

### 4. Foreign Key Constraints
Relasi tabel dengan CASCADE:
```sql
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
```

---

## 📊 Fitur Laporan Admin

Admin dapat melihat laporan pendapatan dengan filter tanggal:
```bash
GET /api/admin/laporan?start_date=2025-01-01&end_date=2025-01-31
```

**Response:**
```json
{
    "status": "success",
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

## 🎨 Tema & Branding

**Warna:**
- Primary: Purple-Pink Gradient (`from-purple-600 to-pink-600`)
- Background: White & Light Gray
- Text: Gray 800/900

**Logo:**
- Location: `public/assets/images/SYH.CLEANING.png`
- Size: h-32 (navbar), h-48 (landing page)

**FREE DELIVERY Badge:**
```html
<span class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
    FREE DELIVERY 🚚
</span>
```

---

## 🐛 Troubleshooting

### Error: Database connection failed
```bash
# Cek MySQL service di Laragon
# Cek .env database configuration
# Pastikan database 'syh_cleaning' sudah dibuat
```

### Error: 404 Not Found
```bash
# Pastikan .htaccess ada di public/ folder
# Jalankan: php spark serve
```

### Error: Session not working
```bash
# Cek writable/session/ folder permissions
# Pastikan CI_ENVIRONMENT = development di .env
```

---

## 📖 Dokumentasi CI4

- [User Guide](https://codeigniter.com/user_guide/)
- [CodeIgniter 4 Forum](https://forum.codeigniter.com/)

---

## 👨‍💻 Developer

**Proyek PKL** - SYH.CLEANING  
Sistem Booking Jasa Cuci Sepatu

---

## 📝 License

This project is licensed under the MIT License.

---

**Happy Coding! 🚀**
