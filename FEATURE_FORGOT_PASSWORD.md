# FITUR LUPA PASSWORD - SYH CLEANING

## 📋 Overview
Fitur lupa password memungkinkan user untuk mereset password mereka jika lupa dengan cara mengirimkan link reset password ke email yang terdaftar.

## 🎯 Flow Lupa Password

### 1. User Request Reset Password
- User klik "Lupa Password?" di halaman login
- User masuk ke halaman `/forgot-password`
- User memasukkan email yang terdaftar
- Sistem generate token unik dan simpan ke database
- Sistem kirim email berisi link reset password

### 2. User Klik Link Reset
- User klik link dari email: `/reset-password?token=xxxxx`
- Sistem verifikasi token (validitas & expiry)
- Jika valid, tampilkan form reset password
- Jika tidak valid/expired, redirect ke login dengan error message

### 3. User Reset Password
- User masukkan password baru
- User konfirmasi password baru
- Submit form
- Sistem update password
- Token dihapus dari database
- User redirect ke halaman login

## 📁 Files yang Dibuat/Dimodifikasi

### 1. Database Migration
**File:** `database/migration_password_reset.sql`
- Tabel `password_resets` untuk menyimpan token
- Fields: id, email, token, created_at
- Token expire setelah 1 jam

### 2. Model
**File:** `app/Models/UserModel.php`
- `createPasswordResetToken($email)` - Generate dan simpan token
- `verifyResetToken($token)` - Verifikasi token dan cek expiry
- `resetPasswordWithToken($token, $newPassword)` - Update password
- `getUserByEmail($email)` - Get user by email

### 3. Controller
**File:** `app/Controllers/Auth.php`
- `forgotPasswordView()` - Tampilkan form lupa password
- `forgotPassword()` - API: Proses request reset password & kirim email
- `resetPasswordView()` - Tampilkan form reset password
- `resetPassword()` - API: Proses reset password

### 4. Views
**Files:**
- `app/Views/auth/forgot_password.php` - Form input email
- `app/Views/auth/reset_password.php` - Form input password baru

### 5. Routes
**File:** `app/Config/Routes.php`
```php
// View Routes
$routes->get('forgot-password', 'Auth::forgotPasswordView');
$routes->get('reset-password', 'Auth::resetPasswordView');

// API Routes
$routes->post('auth/forgot-password', 'Auth::forgotPassword');
$routes->post('auth/reset-password', 'Auth::resetPassword');
```

### 6. Email Config
**File:** `app/Config/Email.php`
- Sudah dikonfigurasi dengan default settings
- Untuk production, perlu update SMTP settings

## 🚀 Setup & Installation

### 1. Jalankan Migration SQL
```bash
# Import tabel password_resets
mysql -u root -p syh_cleaning < database/migration_password_reset.sql
```

Atau via phpMyAdmin/MySQL Workbench:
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

### 2. Konfigurasi Email (Optional untuk Production)

Edit `app/Config/Email.php`:

#### Untuk Gmail:
```php
public string $protocol = 'smtp';
public string $SMTPHost = 'smtp.gmail.com';
public string $SMTPUser = 'your-email@gmail.com';
public string $SMTPPass = 'your-app-password'; // Gunakan App Password, bukan password akun
public int $SMTPPort = 587;
public string $SMTPCrypto = 'tls';
```

**Cara membuat Gmail App Password:**
1. Login ke Google Account
2. Aktifkan 2-Factor Authentication
3. Buka https://myaccount.google.com/apppasswords
4. Generate App Password untuk "Mail"
5. Copy password dan paste ke `SMTPPass`

#### Untuk Mailtrap (Testing):
```php
public string $protocol = 'smtp';
public string $SMTPHost = 'smtp.mailtrap.io';
public string $SMTPUser = 'your-mailtrap-username';
public string $SMTPPass = 'your-mailtrap-password';
public int $SMTPPort = 2525;
```

#### Untuk Development (No Email):
```php
public string $protocol = 'mail'; // Default, tidak kirim email
```

Jika protocol = 'mail', link reset akan ditampilkan di response JSON untuk testing.

### 3. Test Fitur

1. Buka browser: `http://localhost/syh.cleaning/login`
2. Klik "Lupa Password?"
3. Masukkan email yang terdaftar
4. Jika development mode, copy link reset dari response
5. Buka link reset password
6. Masukkan password baru
7. Login dengan password baru

## 📧 Email Template

Email yang dikirim berisi:
```
Halo [Nama User],

Kami menerima permintaan untuk reset password akun Anda.

Klik link berikut untuk reset password Anda:
[Reset Link]

Link ini akan kadaluarsa dalam 1 jam.

Jika Anda tidak meminta reset password, abaikan email ini.

Terima kasih,
Tim SYH Cleaning
```

## 🔐 Security Features

1. **Token Expiry**: Token expire setelah 1 jam
2. **One-time Use**: Token dihapus setelah berhasil digunakan
3. **Token Deletion**: Token lama dihapus saat generate token baru untuk email yang sama
4. **Password Hashing**: Password di-hash dengan `PASSWORD_DEFAULT` (bcrypt)
5. **Email Masking**: Untuk security, response selalu success meskipun email tidak terdaftar

## 🧪 Testing

### Test Flow Manual:

1. **Test dengan Email Terdaftar:**
   ```
   POST http://localhost/syh.cleaning/api/auth/forgot-password
   Body: {"email": "customer@test.com"}
   Expected: Success message + link (jika dev mode)
   ```

2. **Test dengan Email Tidak Terdaftar:**
   ```
   POST http://localhost/syh.cleaning/api/auth/forgot-password
   Body: {"email": "notfound@test.com"}
   Expected: Success message (untuk security)
   ```

3. **Test Reset Password:**
   ```
   POST http://localhost/syh.cleaning/api/auth/reset-password
   Body: {
     "token": "generated-token",
     "password": "newpassword123",
     "password_confirm": "newpassword123"
   }
   Expected: Success message
   ```

4. **Test Token Expired:**
   - Generate token
   - Tunggu > 1 jam (atau ubah waktu di database)
   - Coba reset password
   - Expected: Token invalid/expired

### Test Data:
Gunakan user dari database untuk testing:
- Email: customer@test.com
- Password lama: password123

## 📝 API Endpoints

### 1. Forgot Password
**Endpoint:** `POST /api/auth/forgot-password`

**Request:**
```json
{
  "email": "user@example.com"
}
```

**Response Success:**
```json
{
  "status": "success",
  "message": "Link reset password telah dikirim ke email Anda"
}
```

### 2. Reset Password
**Endpoint:** `POST /api/auth/reset-password`

**Request:**
```json
{
  "token": "xxxxxxxxxxxxxxxx",
  "password": "newpassword123",
  "password_confirm": "newpassword123"
}
```

**Response Success:**
```json
{
  "status": "success",
  "message": "Password berhasil direset. Silakan login dengan password baru"
}
```

## 🎨 UI Features

### Forgot Password Page
- Clean, modern design dengan Tailwind CSS
- Form input email dengan validasi
- Loading state saat submit
- Alert untuk success/error message
- Link kembali ke login

### Reset Password Page
- Form input password baru & konfirmasi
- Toggle show/hide password
- Validasi password match
- Validasi minimum 6 karakter
- Loading state saat submit
- Auto redirect ke login setelah success

## ⚠️ Known Issues & Limitations

1. **Email di Development:**
   - Jika tidak configure SMTP, email tidak akan terkirim
   - Link akan ditampilkan di response JSON untuk testing

2. **Token Storage:**
   - Token disimpan plain text di database
   - Untuk production, pertimbangkan hash token

3. **Rate Limiting:**
   - Belum ada rate limiting untuk prevent spam
   - Pertimbangkan tambahkan rate limit di production

## 🔧 Troubleshooting

### Email tidak terkirim
- Cek konfigurasi SMTP di `app/Config/Email.php`
- Cek log di `writable/logs/` untuk error detail
- Pastikan credentials SMTP benar
- Untuk Gmail, pastikan "Less secure app access" enabled atau gunakan App Password

### Token invalid/expired
- Cek database tabel `password_resets`
- Pastikan token ada dan belum expired (< 1 jam)
- Clear browser cache

### Link tidak berfungsi
- Pastikan routes sudah ditambahkan
- Restart server jika perlu
- Cek base_url di konfigurasi

## 📞 Support

Jika ada masalah atau pertanyaan:
1. Cek log di `writable/logs/`
2. Cek database untuk token
3. Test API endpoint dengan Postman
4. Review dokumentasi ini

---

**Created:** January 2026  
**Version:** 1.0  
**Project:** SYH Cleaning Service
