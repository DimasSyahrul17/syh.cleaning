<?php
$host = 'localhost';
$dbname = 'syh_cleaning';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== CEK STATUS BOOKING ===\n\n";
    
    $stmt = $pdo->query("SELECT id, status FROM bookings ORDER BY id DESC LIMIT 10");
    
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: {$row['id']}, Status: {$row['status']}\n";
    }
    
    echo "\n=== REJECT BOOKING PERTAMA ===\n";
    
    $firstBooking = $pdo->query("SELECT id FROM bookings ORDER BY id DESC LIMIT 1")->fetch();
    
    if ($firstBooking) {
        $alasan = "Maaf, kami sedang penuh pesanan. Silakan coba lagi besok ya!";
        $pdo->prepare("UPDATE bookings SET status = 'Ditolak', alasan_reject = ?, updated_at = NOW() WHERE id = ?")
            ->execute([$alasan, $firstBooking['id']]);
        
        echo "✅ Booking ID {$firstBooking['id']} berhasil di-REJECT!\n";
        echo "   Alasan: $alasan\n";
    }
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
