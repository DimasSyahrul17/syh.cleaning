# Fitur Upload Foto Bukti Selesai

## Deskripsi
Fitur ini memungkinkan admin untuk mengupload foto bukti penyelesaian pekerjaan ketika mengubah status booking menjadi "Selesai". Foto ini akan dikirim sebagai konfirmasi ke customer bahwa sepatu mereka sudah selesai dikerjakan.

## Cara Penggunaan

### Untuk Admin:
1. Login ke dashboard admin
2. Pada tabel booking, pilih dropdown status pada booking yang ingin diubah
3. Pilih opsi "Selesai"
4. Modal popup akan muncul meminta upload foto bukti selesai
5. Upload foto hasil cuci sepatu yang sudah selesai (JPG, PNG, JPEG max 5MB)
6. Klik "Konfirmasi Selesai"
7. Status akan berubah menjadi "Selesai" dan foto tersimpan

### Validasi:
- Foto **wajib** diupload saat mengubah status ke "Selesai"
- Format file: JPG, PNG, atau JPEG
- Ukuran maksimal: 5MB
- Foto disimpan di: `writable/uploads/selesai/`

## File yang Dimodifikasi

### 1. Database
- **Migration**: `app/Database/Migrations/2025-12-30-000001_add_foto_selesai_to_bookings.php`
- Menambahkan kolom `foto_selesai` VARCHAR(255) NULL ke tabel `bookings`

### 2. Model
- **File**: `app/Models/BookingModel.php`
- Menambahkan `foto_selesai` ke `$allowedFields`

### 3. Controller
- **File**: `app/Controllers/Admin.php`
- **Method**: `updateBookingStatus($id)`
- Menambahkan logika untuk:
  - Handle multipart form data (untuk upload file)
  - Validasi file upload
  - Menyimpan file dengan nama unique: `selesai_{booking_id}_{timestamp}.{ext}`
  - Menyimpan nama file ke database
  - Wajibkan foto saat status "Selesai"

### 4. View
- **File**: `app/Views/admin/dashboard.php`
- Menambahkan:
  - Modal popup dengan form upload foto
  - Preview foto sebelum upload
  - Drag & drop support
  - JavaScript untuk handle modal dan form submission

## Struktur Database

```sql
ALTER TABLE bookings 
ADD COLUMN foto_selesai VARCHAR(255) NULL AFTER foto_sepatu;
```

## API Endpoint

**PUT** `/api/admin/bookings/{id}/status`

### Request (Status Selesai):
```
Content-Type: multipart/form-data

Fields:
- status: "Selesai"
- foto_selesai: (file) foto bukti selesai
```

### Response Success:
```json
{
  "status": "success",
  "message": "Status booking berhasil diubah menjadi 'Selesai'",
  "data": { ...booking detail... }
}
```

### Response Error (Tanpa Foto):
```json
{
  "status": "error",
  "message": "Foto bukti selesai wajib diupload ketika mengubah status menjadi Selesai"
}
```

## Screenshots Folder
- Upload folder: `writable/uploads/selesai/`
- Naming format: `selesai_{booking_id}_{timestamp}.{extension}`
- Example: `selesai_123_1735531200.jpg`

## Testing

### Manual Testing:
1. Buka admin dashboard: `http://localhost:8080/admin/dashboard`
2. Pilih salah satu booking dengan status selain "Selesai"
3. Ubah status dropdown ke "Selesai"
4. Modal akan muncul
5. Upload foto test (JPG/PNG < 5MB)
6. Klik "Konfirmasi Selesai"
7. Verifikasi:
   - Status berubah ke "Selesai"
   - Foto tersimpan di `writable/uploads/selesai/`
   - Database kolom `foto_selesai` terisi dengan nama file

### Error Testing:
1. Coba ubah status ke "Selesai" tanpa upload foto → Harus error
2. Coba upload file > 5MB → Harus error
3. Coba upload file non-image → Harus error

## Future Enhancements
- [ ] Tampilkan foto selesai di detail booking customer
- [ ] Kirim notifikasi WhatsApp dengan foto ke customer
- [ ] Gallery view untuk melihat semua foto selesai
- [ ] Compress image otomatis untuk menghemat storage
