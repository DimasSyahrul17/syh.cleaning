# Sistem Notifikasi Real-time - Admin & Customer

## 📢 Deskripsi
Sistem notifikasi interaktif yang memberitahu admin tentang booking baru dan customer tentang update status booking mereka.

---

## 🔔 ADMIN NOTIFICATIONS

### Fitur Notifikasi Admin:

#### 1. **Badge Counter**
- Menampilkan jumlah booking dengan status **"Menunggu Konfirmasi"**
- Badge merah di pojok icon bell
- Update otomatis berdasarkan data real-time

#### 2. **Dropdown Notifikasi**
Ketika admin klik icon bell, muncul dropdown berisi:
- ✅ List booking baru yang perlu dikonfirmasi
- 📋 Info: Booking ID, Customer, Layanan
- 🕐 Timestamp booking masuk
- 🎯 Klik notifikasi → Auto scroll & highlight ke booking di tabel

#### 3. **Auto Scroll & Highlight**
- Klik notifikasi → Scroll smooth ke row booking
- Row ter-highlight (kuning) selama 2 detik
- Memudahkan admin menemukan booking

### UI Admin:
```
┌─────────────────────────────────────┐
│  Dashboard Admin          🔔 (3)    │
│                                     │
│  Dropdown saat klik:                │
│  ┌───────────────────────────────┐ │
│  │ Notifikasi                    │ │
│  ├───────────────────────────────┤ │
│  │ 👟 Booking Baru #BKG009       │ │
│  │    Dvales - Unyellowing       │ │
│  │    ⏰ 30 Dec 2025 10:30       │ │
│  ├───────────────────────────────┤ │
│  │ 👟 Booking Baru #BKG008       │ │
│  │    Jane - Suede Treatment     │ │
│  │    ⏰ 29 Dec 2025 15:20       │ │
│  └───────────────────────────────┘ │
└─────────────────────────────────────┘
```

### Logic Notifikasi Admin:
```php
// Hitung booking dengan status "Menunggu Konfirmasi"
$newBookings = count(array_filter($bookings, 
    fn($b) => $b['status'] === 'Menunggu Konfirmasi'
));

// Tampilkan badge jika ada booking baru
if($newBookings > 0) {
    // Badge merah dengan angka
}
```

---

## 🔔 CUSTOMER NOTIFICATIONS

### Fitur Notifikasi Customer:

#### 1. **Badge Counter**
- Menampilkan jumlah update booking dalam 24 jam terakhir
- Update status: **Proses** atau **Selesai**
- Badge merah di pojang icon bell

#### 2. **Dropdown Notifikasi**
Ketika customer klik icon bell, muncul:
- ✅ Status "Selesai" → "✅ Sepatu Anda Sudah Selesai!"
- 🔄 Status "Proses" → "🔄 Sepatu Sedang Diproses"
- 📋 Booking ID & Layanan
- 🕐 Waktu update terakhir
- 🖼️ Tombol "Lihat Foto Hasil" (untuk status Selesai)

#### 3. **Quick Action**
- Klik "Lihat Foto Hasil" di notifikasi → Langsung buka modal foto
- Dropdown auto-close setelah action

### UI Customer:
```
┌─────────────────────────────────────┐
│  Dashboard        🔔 (2)   👤 User  │
│                                     │
│  Dropdown saat klik:                │
│  ┌───────────────────────────────┐ │
│  │ Notifikasi                    │ │
│  ├───────────────────────────────┤ │
│  │ ✅ Sepatu Anda Sudah Selesai! │ │
│  │    BKG009 - Unyellowing       │ │
│  │    ⏰ 30 Dec 2025             │ │
│  │    🖼️ Lihat Foto Hasil        │ │
│  ├───────────────────────────────┤ │
│  │ 🔄 Sepatu Sedang Diproses     │ │
│  │    BKG004 - Fast Cleaning     │ │
│  │    ⏰ 29 Dec 2025             │ │
│  └───────────────────────────────┘ │
└─────────────────────────────────────┘
```

### Logic Notifikasi Customer:
```php
// Hitung booking dengan update dalam 24 jam terakhir
$updatedBookings = count(array_filter($bookings, fn($b) => 
    in_array($b['status'], ['Proses', 'Selesai']) && 
    (strtotime($b['updated_at']) > strtotime('-24 hours'))
));

// Tampilkan notifikasi update 7 hari terakhir
$recentUpdates = array_filter($bookings, fn($b) => 
    in_array($b['status'], ['Proses', 'Selesai']) && 
    (strtotime($b['updated_at']) > strtotime('-7 days'))
);
```

---

## 🎯 Use Cases

### Admin:
1. **Customer buat booking baru**
   - Badge counter +1
   - Notifikasi muncul di dropdown
   - Admin klik → Auto scroll ke booking
   - Admin proses booking

2. **Badge update real-time**
   - Setiap refresh halaman
   - Badge update sesuai jumlah booking baru

### Customer:
1. **Admin update status ke "Proses"**
   - Badge counter +1 (dalam 24 jam)
   - Notifikasi: "🔄 Sepatu Sedang Diproses"
   - Customer bisa track progress

2. **Admin update status ke "Selesai"**
   - Badge counter +1
   - Notifikasi: "✅ Sepatu Anda Sudah Selesai!"
   - Tombol "Lihat Foto Hasil" tersedia
   - Customer langsung bisa lihat hasil

---

## 📂 File yang Dimodifikasi

### 1. Admin Dashboard
**File:** `app/Views/admin/dashboard.php`

**Perubahan:**
- ✅ Badge counter dinamis (hitung booking baru)
- ✅ Dropdown notifikasi dengan list booking
- ✅ JavaScript `toggleNotification()`
- ✅ JavaScript `scrollToBooking()` untuk auto scroll & highlight
- ✅ Click outside to close dropdown

### 2. Customer Dashboard
**File:** `app/Views/customer/dashboard.php`

**Perubahan:**
- ✅ Badge counter untuk update 24 jam
- ✅ Dropdown notifikasi dengan status icon
- ✅ JavaScript `toggleCustomerNotification()`
- ✅ Integration dengan modal foto selesai
- ✅ Click outside to close dropdown

### 3. Customer Controller
**File:** `app/Controllers/Customer.php`

**Perubahan:**
- ✅ Order by `updated_at` DESC (terbaru dulu)
- ✅ Query include `updated_at` field

### 4. Booking Model
**File:** `app/Models/BookingModel.php`

**Status:** Sudah OK
- ✅ `useTimestamps = true`
- ✅ `updatedField = 'updated_at'`

---

## 🎨 Design Features

### Badge Colors:
- 🔴 Red badge → Ada notifikasi baru
- ⚪ No badge → Tidak ada notifikasi

### Icon Types:
- 🔔 Bell icon → Notification center
- 👟 Shoe icon → Booking notification (admin)
- ✅ Check icon → Status Selesai
- 🔄 Process icon → Status Proses

### Dropdown Styling:
- Width: 96 (admin) / 80 (customer)
- Max height: 96 (scrollable)
- Shadow: xl
- Border: gray-200
- Hover: bg-gray-50

---

## ⚙️ JavaScript Functions

### Admin:
```javascript
// Toggle notification dropdown
function toggleNotification() {
    document.getElementById('notifDropdown').classList.toggle('hidden');
}

// Scroll to booking and highlight
function scrollToBooking(bookingId) {
    // Find row, scroll smooth, highlight yellow 2s
}

// Close on click outside
document.addEventListener('click', ...)
```

### Customer:
```javascript
// Toggle customer notification
function toggleCustomerNotification() {
    document.getElementById('customerNotifDropdown').classList.toggle('hidden');
}

// Integration with foto modal
onclick="showFotoSelesai(...); closeNotifDropdown()"

// Close on click outside
document.addEventListener('click', ...)
```

---

## 🚀 Testing

### Test Admin Notification:

1. **Customer buat booking baru**
   ```
   Expected:
   ✅ Badge muncul dengan angka +1
   ✅ Booking masuk di dropdown notifikasi
   ✅ Klik notifikasi → scroll & highlight
   ```

2. **Admin proses booking**
   ```
   Expected:
   ✅ Badge counter -1
   ✅ Notifikasi hilang dari dropdown
   ```

### Test Customer Notification:

1. **Admin update status ke "Proses"**
   ```
   Expected:
   ✅ Badge customer +1
   ✅ Notifikasi "Sepatu Sedang Diproses"
   ✅ Icon 🔄 biru
   ```

2. **Admin update status ke "Selesai" + upload foto**
   ```
   Expected:
   ✅ Badge customer +1
   ✅ Notifikasi "Sepatu Sudah Selesai"
   ✅ Icon ✅ hijau
   ✅ Tombol "Lihat Foto Hasil" muncul
   ✅ Klik tombol → modal foto terbuka
   ```

3. **Test 24 jam counter**
   ```
   Update > 24 jam lalu:
   ✅ Tidak masuk badge counter
   ✅ Masih tampil di dropdown (7 hari)
   ```

---

## 🔄 Flow Lengkap

### Flow 1: Customer Booking → Admin Notifikasi
```
1. Customer submit booking
   ↓
2. Status: "Menunggu Konfirmasi"
   ↓
3. Admin dashboard: Badge +1
   ↓
4. Admin klik bell → Lihat notifikasi
   ↓
5. Admin klik notifikasi → Scroll ke booking
   ↓
6. Admin proses → Badge -1
```

### Flow 2: Admin Update → Customer Notifikasi
```
1. Admin update status → "Proses"/"Selesai"
   ↓
2. updated_at timestamp update
   ↓
3. Customer dashboard: Badge +1
   ↓
4. Customer klik bell → Lihat update
   ↓
5. Customer klik "Lihat Foto" → Modal
   ↓
6. Customer puas → Ambil sepatu
```

---

## 🎯 Future Enhancements

- [ ] Real-time update dengan WebSocket/Pusher
- [ ] Push notification browser
- [ ] Sound notification
- [ ] Mark as read functionality
- [ ] Notification history page
- [ ] Email notification
- [ ] WhatsApp notification integration
- [ ] Notification preferences settings

---

## ✅ Checklist Implementation

- [x] Admin badge counter
- [x] Admin dropdown notifikasi
- [x] Admin scroll to booking
- [x] Customer badge counter
- [x] Customer dropdown notifikasi
- [x] Customer quick action (lihat foto)
- [x] Click outside to close
- [x] Timestamp logic (24 jam / 7 hari)
- [x] Icon & styling
- [x] Responsive design

**Status: COMPLETED** ✅
