# FITUR EXPRESS DELIVERY & REJECT BOOKING

## 📋 RINGKASAN FITUR

Fitur baru yang ditambahkan:
1. **Express Delivery** - Customer dapat memilih deadline pengerjaan (1, 2, atau 3 hari)
2. **Biaya Express** - Tambahan Rp 7.000 per pasang untuk pengerjaan 1 hari
3. **Reject Booking** - Admin dapat menolak booking dengan memberikan alasan
4. **Notifikasi Reject** - Customer dapat melihat alasan penolakan booking

---

## 🗄️ DATABASE CHANGES

### Tabel: `bookings`

Ditambahkan 3 kolom baru:

```sql
ALTER TABLE bookings 
ADD COLUMN deadline_hari TINYINT DEFAULT 3 COMMENT 'Deadline pengerjaan dalam hari (1=express, 2=fast, 3=normal)' AFTER tanggal_masuk,
ADD COLUMN biaya_express INT DEFAULT 0 COMMENT 'Biaya tambahan express delivery' AFTER total_harga,
ADD COLUMN alasan_reject TEXT NULL COMMENT 'Alasan admin menolak booking' AFTER status;
```

**Kolom Baru:**
- `deadline_hari` (TINYINT): 1 = Express (1 hari), 2 = Fast (2 hari), 3 = Normal (3 hari)
- `biaya_express` (INT): Biaya tambahan untuk express (Rp 7.000 per pasang untuk 1 hari)
- `alasan_reject` (TEXT): Alasan penolakan dari admin (NULL jika tidak ditolak)

---

## 🔧 PERUBAHAN KODE

### 1. Model - BookingModel.php
**File:** `app/Models/BookingModel.php`

```php
// Tambahan di $allowedFields
protected $allowedFields = [
    // ... existing fields ...
    'deadline_hari',      // BARU
    'biaya_express',      // BARU
    'alasan_reject'       // BARU
];

// Tambahan di validationRules
'deadline_hari' => 'required|integer|in_list[1,2,3]',
```

---

### 2. Controller - CustomerController.php
**File:** `app/Controllers/CustomerController.php`

**Method `createBooking()`** - Tambahan validasi dan hitung biaya express:

```php
// Validasi deadline
$rules = [
    'deadline_hari' => 'required|integer|in_list[1,2,3]',
    // ... existing rules ...
];

// Hitung biaya express
$deadlineHari = $this->request->getPost('deadline_hari');
$biayaExpress = 0;
if ($deadlineHari == 1) {
    $biayaExpress = 7000 * $jumlahSepatu;
    $totalHarga += $biayaExpress;
}

// Insert data
$data = [
    'deadline_hari' => $deadlineHari,
    'biaya_express' => $biayaExpress,
    // ... existing fields ...
];
```

---

### 3. Controller - Admin.php
**File:** `app/Controllers/Admin.php`

**Method Baru: `rejectBooking($id)`**

```php
public function rejectBooking($id)
{
    // Cek admin authentication
    // Validasi booking status = "Menunggu Konfirmasi"
    // Get alasan_reject dari request
    // Update status = "Ditolak" dan alasan_reject
    
    return $this->respond([
        'status' => 'success',
        'message' => 'Booking berhasil ditolak'
    ]);
}
```

**Endpoint:** `POST /api/admin/bookings/{id}/reject`

**Request Body:**
```json
{
    "alasan_reject": "Maaf, kami sedang penuh pesanan. Silakan coba lagi minggu depan."
}
```

---

### 4. View - Customer Booking Form
**File:** `app/Views/customer/booking.php`

**Tambahan Pilihan Deadline:**

```html
<!-- Pilih Deadline -->
<div class="mb-6">
    <label>Waktu Pengerjaan *</label>
    <div class="grid grid-cols-3 gap-4">
        <!-- 3 Hari - Normal (Gratis) -->
        <div onclick="selectDeadline(3, 0)">
            ⏱️ 3 Hari - Gratis
        </div>
        
        <!-- 2 Hari - Fast (Gratis) -->
        <div onclick="selectDeadline(2, 0)">
            🚀 2 Hari - Gratis
        </div>
        
        <!-- 1 Hari - Express (+Rp 7.000) -->
        <div onclick="selectDeadline(1, 7000)">
            ⚡ 1 Hari - +Rp 7.000
        </div>
    </div>
</div>
```

**JavaScript:**
```javascript
let selectedDeadline = 3;
let biayaExpress = 0;

function selectDeadline(hari, biaya) {
    selectedDeadline = hari;
    biayaExpress = biaya;
    updateSummary();
}

// Di form submit
formData.append('deadline_hari', selectedDeadline);
formData.append('biaya_express', biayaExpress * jumlah);
```

---

### 5. View - Admin Dashboard
**File:** `app/Views/admin/dashboard.php`

**Tombol Reject (hanya untuk status "Menunggu Konfirmasi"):**

```html
<?php if($booking['status'] == 'Menunggu Konfirmasi'): ?>
    <button onclick="openRejectModal(<?= $booking['booking_id'] ?>, '<?= $booking['customer_name'] ?>')">
        <i class="fas fa-times-circle"></i> Tolak
    </button>
<?php endif; ?>
```

**Modal Reject:**

```html
<div id="modalRejectBooking">
    <form id="formRejectBooking">
        <textarea id="alasan_reject" required></textarea>
        <button type="submit">Tolak Booking</button>
    </form>
</div>
```

**JavaScript:**
```javascript
document.getElementById('formRejectBooking').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const response = await fetch(base_url + '/api/admin/bookings/' + bookingId + '/reject', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            alasan_reject: document.getElementById('alasan_reject').value
        })
    });
    
    if (response.ok) {
        alert('✅ Booking berhasil ditolak');
        location.reload();
    }
});
```

---

### 6. View - Customer Dashboard
**File:** `app/Views/customer/dashboard.php`

**Tampilkan Alasan Reject:**

```html
<span class="status-badge <?= $booking['status'] === 'Ditolak' ? 'bg-red-100 text-red-800' : '' ?>">
    <?= $booking['status'] ?>
</span>

<?php if($booking['status'] === 'Ditolak' && !empty($booking['alasan_reject'])): ?>
    <button onclick="showAlasanReject('<?= esc($booking['alasan_reject']) ?>')">
        <i class="fas fa-info-circle"></i>
    </button>
<?php endif; ?>
```

**JavaScript:**
```javascript
function showAlasanReject(alasan) {
    alert('❌ Booking Ditolak\n\nAlasan:\n' + alasan);
}
```

---

## 📊 FLOW FITUR

### Express Delivery Flow:

```
Customer Booking
├─ Pilih Layanan (Fast Cleaning, Deep Cleaning, etc.)
├─ Pilih Deadline:
│  ├─ 3 Hari (Normal) - Gratis
│  ├─ 2 Hari (Fast) - Gratis
│  └─ 1 Hari (Express) - +Rp 7.000/pasang ⚡
├─ Hitung Total:
│  └─ Total = (Harga Layanan × Jumlah) + Biaya Express
└─ Submit Booking
```

### Reject Booking Flow:

```
Admin Dashboard
├─ Lihat Booking dengan status "Menunggu Konfirmasi"
├─ Klik Tombol "Tolak" ❌
├─ Modal Muncul:
│  └─ Input alasan penolakan (required)
├─ Submit Reject
├─ Status berubah menjadi "Ditolak"
└─ Alasan disimpan di database

Customer Dashboard
├─ Booking ditampilkan dengan status "Ditolak" 🔴
├─ Tombol info (ℹ️) muncul di samping status
├─ Klik info
└─ Tampil popup alasan penolakan
```

---

## 🔗 API ENDPOINTS

### 1. Create Booking dengan Express Delivery
**Endpoint:** `POST /api/customer/bookings`

**Request:**
```json
{
    "service_id": 1,
    "jumlah_sepatu": 2,
    "deadline_hari": 1,
    "tanggal_masuk": "2025-12-31",
    "catatan": "Sepatu putih, butuh cepat",
    "total_harga": 94000,
    "biaya_express": 14000,
    "foto_sepatu": (file)
}
```

**Calculation:**
- Harga Layanan: Rp 40.000
- Jumlah: 2 pasang
- Subtotal: Rp 80.000
- Biaya Express (1 hari): Rp 7.000 × 2 = Rp 14.000
- **Total: Rp 94.000**

---

### 2. Reject Booking
**Endpoint:** `POST /api/admin/bookings/{id}/reject`

**Request:**
```json
{
    "alasan_reject": "Maaf, kami sedang penuh pesanan. Silakan coba lagi minggu depan."
}
```

**Response Success:**
```json
{
    "status": "success",
    "message": "Booking berhasil ditolak",
    "data": {
        "id": 15,
        "status": "Ditolak",
        "alasan_reject": "Maaf, kami sedang penuh pesanan..."
    }
}
```

**Response Error:**
```json
{
    "status": "error",
    "message": "Hanya booking dengan status 'Menunggu Konfirmasi' yang dapat ditolak"
}
```

---

## 🧪 TESTING

### Test Express Delivery:

1. **Login sebagai Customer**
2. **Buat Booking Baru**
3. **Pilih deadline 1 hari (Express)**
4. **Verifikasi:**
   - Biaya express ditambahkan (Rp 7.000 × jumlah pasang)
   - Total harga benar
   - Data tersimpan di database

### Test Reject Booking:

1. **Login sebagai Admin**
2. **Lihat booking dengan status "Menunggu Konfirmasi"**
3. **Klik tombol Tolak**
4. **Input alasan: "Maaf, sedang penuh pesanan"**
5. **Submit**
6. **Verifikasi:**
   - Status berubah menjadi "Ditolak"
   - Alasan tersimpan di database
7. **Login sebagai Customer**
8. **Lihat booking yang ditolak**
9. **Verifikasi:**
   - Status "Ditolak" tampil dengan warna merah
   - Tombol info (ℹ️) muncul
   - Klik info, alasan ditampilkan

---

## 📝 NOTES

### Business Rules:

1. **Express Delivery:**
   - Biaya express hanya berlaku untuk deadline 1 hari
   - Biaya: **Rp 7.000 per pasang**
   - Biaya dikalikan dengan jumlah sepatu
   - Ditambahkan ke total_harga

2. **Reject Booking:**
   - Hanya booking dengan status **"Menunggu Konfirmasi"** yang bisa ditolak
   - Alasan penolakan **wajib diisi**
   - Setelah ditolak, status tidak bisa diubah lagi
   - Customer dapat melihat alasan penolakan

3. **Status Flow:**
   ```
   Menunggu Konfirmasi ──> Proses ──> Selesai
                       └──> Ditolak (Final)
   ```

---

## 🚀 DEPLOYMENT

File yang perlu di-update di server:

1. **Database:** Jalankan migration
   ```bash
   php run_migration_express.php
   ```

2. **Upload files:**
   - `app/Models/BookingModel.php`
   - `app/Controllers/CustomerController.php`
   - `app/Controllers/Admin.php`
   - `app/Views/customer/booking.php`
   - `app/Views/admin/dashboard.php`
   - `app/Views/customer/dashboard.php`
   - `app/Config/Routes.php`

3. **Clear cache:**
   ```bash
   php spark cache:clear
   ```

---

## ✅ CHECKLIST IMPLEMENTASI

- [x] Update database schema (3 kolom baru)
- [x] Update BookingModel (allowedFields + validation)
- [x] Update CustomerController (handle deadline + biaya express)
- [x] Update form booking customer (pilihan deadline)
- [x] Update JavaScript (calculate express fee)
- [x] Tambah method rejectBooking di Admin controller
- [x] Tambah route API reject booking
- [x] Tambah tombol & modal reject di admin dashboard
- [x] Tambah tampilan alasan reject di customer dashboard
- [x] Testing flow lengkap

---

## 📞 SUPPORT

Jika ada pertanyaan atau bug, hubungi developer! 🚀
