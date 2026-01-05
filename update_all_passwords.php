<?php
// Update customer passwords
$host = 'localhost';
$dbname = 'syh_cleaning';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Update John Doe - password: customer123
    $hashJohn = password_hash('customer123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = :password WHERE email = 'john@email.com'");
    $stmt->execute(['password' => $hashJohn]);
    echo "✓ John Doe password updated (customer123)\n";
    
    // Update Jane Smith - password: customer123
    $hashJane = password_hash('customer123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = :password WHERE email = 'jane@email.com'");
    $stmt->execute(['password' => $hashJane]);
    echo "✓ Jane Smith password updated (customer123)\n";
    
    echo "\n=== AKUN DEMO ===\n";
    echo "Admin:\n";
    echo "  Email: admin@syhcleaning.com\n";
    echo "  Password: admin123\n\n";
    echo "Customer 1:\n";
    echo "  Email: john@email.com\n";
    echo "  Password: customer123\n\n";
    echo "Customer 2:\n";
    echo "  Email: jane@email.com\n";
    echo "  Password: customer123\n\n";
    echo "Customer (Bambang):\n";
    echo "  Email: bambang17@gmail.com\n";
    echo "  Password: bambang17\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
