<?php
$hash = '$2y$10$tXhkTAuuhT49qw0JXFwshOrPMRDeI38gJ190HOI/O6y4AIlvVCcDe';
$password = 'admin123';

echo "Testing password_verify:\n";
echo "Password: $password\n";
echo "Hash: $hash\n";
echo "Result: " . (password_verify($password, $hash) ? "✓ MATCH" : "✗ NO MATCH") . "\n";
