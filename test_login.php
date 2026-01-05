<?php
// Test login logic
require_once __DIR__ . '/vendor/autoload.php';

// Load CodeIgniter
$pathsConfig = __DIR__ . '/app/Config/Paths.php';
require_once $pathsConfig;

$paths = new Config\Paths();
$app = new \CodeIgniter\CodeIgniter($paths);
$app->initialize();

// Load UserModel
$userModel = new \App\Models\UserModel();

// Test login dengan admin email
$identifier = 'admin@syhcleaning.com';
$password = 'admin123';

echo "=== Testing Login ===\n";
echo "Identifier: $identifier\n";
echo "Password: $password\n\n";

// Cari user dulu
$user = $userModel->where('email', $identifier)->first();

if ($user) {
    echo "User found in database:\n";
    echo "  ID: {$user['id']}\n";
    echo "  Email: {$user['email']}\n";
    echo "  Role: {$user['role']}\n";
    echo "  Password Hash: {$user['password']}\n\n";
    
    // Test password_verify
    echo "Testing password_verify...\n";
    $verified = password_verify($password, $user['password']);
    echo "Result: " . ($verified ? "✓ MATCH" : "✗ NO MATCH") . "\n\n";
    
    // Test loginByEmailOrPhone method
    echo "Testing loginByEmailOrPhone method...\n";
    $loginResult = $userModel->loginByEmailOrPhone($identifier, $password);
    
    if ($loginResult) {
        echo "✓ Login SUCCESS!\n";
        echo "User data returned:\n";
        print_r($loginResult);
    } else {
        echo "✗ Login FAILED!\n";
    }
} else {
    echo "✗ User NOT found in database!\n";
}
