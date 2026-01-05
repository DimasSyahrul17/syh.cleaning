# 🔐 QUICK START - Fitur Lupa Password

## ⚡ Setup Cepat (5 Menit)

### 1. Import Database
Buka **phpMyAdmin** atau **MySQL Workbench**, pilih database `syh_cleaning`, lalu jalankan SQL berikut:

```sql
CREATE TABLE IF NOT EXISTS password_resets (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

Atau import file: `database/migration_password_reset.sql`

### 2. Test Fitur

#### Via Browser:
1. Buka: `http://localhost/syh.cleaning/login`
2. Klik **"Lupa password?"**
3. Masukkan email: `customer@test.com`
4. Klik **"Kirim Link Reset Password"**
5. **Development Mode**: Copy link yang muncul di alert
6. Paste link di browser
7. Masukkan password baru (min 6 karakter)
8. Klik **"Reset Password"**
9. Login dengan password baru

#### Via Postman:

**Step 1 - Request Reset:**
```
POST http://localhost/syh.cleaning/api/auth/forgot-password
Content-Type: application/json

{
  "email": "customer@test.com"
}
```

Response:
```json
{
  "status": "success",
  "message": "Email belum dikonfigurasi. Gunakan link berikut untuk reset password",
  "reset_link": "http://localhost/syh.cleaning/reset-password?token=xxxxx"
}
```

**Step 2 - Reset Password:**
```
POST http://localhost/syh.cleaning/api/auth/reset-password
Content-Type: application/json

{
  "token": "xxxxx",
  "password": "newpassword123",
  "password_confirm": "newpassword123"
}
```

### 3. Konfigurasi Email (Opsional)

Untuk production, edit `app/Config/Email.php`:

#### Gmail:
```php
public string $protocol = 'smtp';
public string $SMTPHost = 'smtp.gmail.com';
public string $SMTPUser = 'your-email@gmail.com';
public string $SMTPPass = 'your-app-password';
public int $SMTPPort = 587;
public string $SMTPCrypto = 'tls';
```

**Cara buat Gmail App Password:**
1. https://myaccount.google.com/security
2. Aktifkan 2-Step Verification
3. https://myaccount.google.com/apppasswords
4. Generate password untuk "Mail"
5. Copy & paste ke `SMTPPass`

## 📱 URLs

- **Halaman Login:** `/login`
- **Lupa Password:** `/forgot-password`
- **Reset Password:** `/reset-password?token=xxxxx`

## ✅ Fitur yang Sudah Tersedia

✅ Form lupa password dengan validasi email  
✅ Generate token unik (expire 1 jam)  
✅ Form reset password dengan validasi  
✅ Toggle show/hide password  
✅ Password hashing (bcrypt)  
✅ Auto redirect setelah berhasil  
✅ Alert success/error yang jelas  
✅ Responsive design (mobile-friendly)  
✅ Development mode (tampilkan link tanpa email)  
✅ Production mode (kirim email via SMTP)  

## 🎯 Test Data

**User untuk Testing:**
- Email: `customer@test.com`
- Password: `password123` (atau yang baru setelah reset)

## 📖 Dokumentasi Lengkap

Lihat: `FEATURE_FORGOT_PASSWORD.md`

---

**Selesai!** Fitur lupa password sudah siap digunakan 🎉
