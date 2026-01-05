<?php
// Simple test without CodeIgniter
$host = 'localhost';
$dbname = 'syh_cleaning';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== Testing Admin Login ===\n\n";
    
    // Get admin user
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute(['admin@syhcleaning.com']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "User found:\n";
        echo "  ID: {$user['id']}\n";
        echo "  Email: {$user['email']}\n";
        echo "  Role: {$user['role']}\n";
        echo "  Hash: {$user['password']}\n\n";
        
        // Test password
        $testPassword = 'admin123';
        $verified = password_verify($testPassword, $user['password']);
        
        echo "Testing password: $testPassword\n";
        echo "Result: " . ($verified ? "✓ MATCH - Login should work!" : "✗ NO MATCH - Login will fail!") . "\n\n";
        
        if ($verified) {
            echo "=== Login would succeed with: ===\n";
            echo "Email: admin@syhcleaning.com\n";
            echo "Password: admin123\n";
        }
    } else {
        echo "✗ User not found!\n";
    }
    
    echo "\n=== Testing Customer Login ===\n\n";
    
    // Get customer
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute(['john@email.com']);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($customer) {
        echo "Customer found:\n";
        echo "  ID: {$customer['id']}\n";
        echo "  Email: {$customer['email']}\n";
        echo "  Hash: {$customer['password']}\n\n";
        
        $testPassword = 'customer123';
        $verified = password_verify($testPassword, $customer['password']);
        
        echo "Testing password: $testPassword\n";
        echo "Result: " . ($verified ? "✓ MATCH" : "✗ NO MATCH") . "\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
