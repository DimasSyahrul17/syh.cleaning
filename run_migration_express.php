<?php
// Script untuk menjalankan migration express delivery & reject
$host = 'localhost';
$dbname = 'syh_cleaning';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== Migration: Express Delivery & Reject Feature ===\n\n";
    
    // Check if columns already exist
    $checkStmt = $pdo->query("SHOW COLUMNS FROM bookings LIKE 'deadline_hari'");
    if ($checkStmt->rowCount() > 0) {
        echo "❌ Kolom sudah ada! Migration sudah pernah dijalankan.\n";
        exit;
    }
    
    // Add columns
    $sql = "ALTER TABLE bookings 
            ADD COLUMN deadline_hari TINYINT DEFAULT 3 COMMENT 'Deadline pengerjaan dalam hari (1=express, 2=fast, 3=normal)' AFTER tanggal_masuk,
            ADD COLUMN biaya_express INT DEFAULT 0 COMMENT 'Biaya tambahan express delivery' AFTER total_harga,
            ADD COLUMN alasan_reject TEXT NULL COMMENT 'Alasan admin menolak booking' AFTER status";
    
    $pdo->exec($sql);
    echo "✅ Kolom deadline_hari ditambahkan\n";
    echo "✅ Kolom biaya_express ditambahkan\n";
    echo "✅ Kolom alasan_reject ditambahkan\n\n";
    
    // Update existing data
    $pdo->exec("UPDATE bookings SET deadline_hari = 3 WHERE deadline_hari IS NULL");
    echo "✅ Data existing diupdate dengan default 3 hari\n\n";
    
    // Show structure
    echo "=== Struktur Tabel Bookings (Kolom Baru) ===\n";
    $stmt = $pdo->query("SHOW COLUMNS FROM bookings WHERE Field IN ('deadline_hari', 'biaya_express', 'alasan_reject')");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- {$row['Field']} ({$row['Type']}) - {$row['Comment']}\n";
    }
    
    echo "\n✅ Migration berhasil!\n";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
