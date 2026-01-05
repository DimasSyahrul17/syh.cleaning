<?php
$pdo = new PDO('mysql:host=localhost;dbname=syh_cleaning', 'root', '');

echo "=== CEK TIPE KOLOM STATUS ===\n\n";
$stmt = $pdo->query("SHOW COLUMNS FROM bookings WHERE Field = 'status'");
$col = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Type: {$col['Type']}\n\n";

echo "=== PERBAIKI KOLOM STATUS ===\n";
$pdo->exec("ALTER TABLE bookings MODIFY status VARCHAR(50) DEFAULT 'Menunggu Konfirmasi'");
echo "✅ Kolom status diperbesar ke VARCHAR(50)\n\n";

echo "=== SEKARANG REJECT BOOKING ===\n";
$booking = $pdo->query("SELECT id FROM bookings WHERE status = '' OR status IS NULL OR status = 'Menunggu Konfirmasi' ORDER BY id DESC LIMIT 1")->fetch();

if ($booking) {
    $alasan = "Maaf, kami sedang penuh pesanan. Silakan coba lagi besok atau hubungi kami via WhatsApp.";
    $pdo->prepare("UPDATE bookings SET status = 'Ditolak', alasan_reject = ?, updated_at = NOW() WHERE id = ?")
        ->execute([$alasan, $booking['id']]);
    
    echo "✅ Booking ID {$booking['id']} berhasil di-REJECT!\n";
    echo "   Alasan: $alasan\n\n";
    echo "🔔 SEKARANG REFRESH DASHBOARD CUSTOMER!\n";
}
