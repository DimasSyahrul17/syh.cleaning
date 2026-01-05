<?php
// Update admin password
$host = 'localhost';
$dbname = 'syh_cleaning';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Generate password hash for admin123
    $newPassword = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Update admin password
    $stmt = $pdo->prepare("UPDATE users SET password = :password WHERE email = 'admin@syhcleaning.com'");
    $stmt->execute(['password' => $newPassword]);
    
    echo "✓ Password admin berhasil di-update!\n";
    echo "Email: admin@syhcleaning.com\n";
    echo "Password: admin123\n";
    echo "Hash: $newPassword\n";
    
    // Verify
    $stmt = $pdo->prepare("SELECT password FROM users WHERE email = 'admin@syhcleaning.com'");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (password_verify('admin123', $result['password'])) {
        echo "\n✓ Password verified successfully!\n";
    } else {
        echo "\n✗ Password verification failed!\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
