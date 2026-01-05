<?php
// Script untuk test reject booking
$host = 'localhost';
$dbname = 'syh_cleaning';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== TEST REJECT BOOKING ===\n\n";
    
    // Cari booking dengan status "Menunggu Konfirmasi"
    $stmt = $pdo->query("SELECT id, status FROM bookings WHERE status = 'Menunggu Konfirmasi' LIMIT 1");
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$booking) {
        echo "❌ Tidak ada booking dengan status 'Menunggu Konfirmasi'\n";
        exit;
    }
    
    echo "✅ Ditemukan Booking ID: {$booking['id']}\n";
    echo "   Status saat ini: {$booking['status']}\n\n";
    
    // Reject booking dengan alasan
    $alasanReject = "Maaf, kami sedang penuh pesanan. Silakan coba booking lagi besok atau hubungi kami di WhatsApp.";
    
    $updateStmt = $pdo->prepare("
        UPDATE bookings 
        SET status = 'Ditolak', 
            alasan_reject = ?,
            updated_at = NOW()
        WHERE id = ?
    ");
    
    $updateStmt->execute([$alasanReject, $booking['id']]);
    
    echo "✅ Booking ID {$booking['id']} berhasil di-REJECT!\n";
    echo "   Status baru: Ditolak\n";
    echo "   Alasan: $alasanReject\n\n";
    
    echo "=== SEKARANG CEK DI DASHBOARD CUSTOMER ===\n";
    echo "1. Refresh halaman dashboard customer (Ctrl + F5)\n";
    echo "2. Lihat notifikasi lonceng 🔔 (badge bertambah)\n";
    echo "3. Klik lonceng → akan muncul notifikasi 'Booking Ditolak oleh Admin'\n";
    echo "4. Lihat tabel booking → status jadi MERAH 'Ditolak' dengan alasan\n\n";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
