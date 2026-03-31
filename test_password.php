<?php
// To run this, go to portal directory and run: php spark test_password.php (or just call it from web)
// But for simplicity, we use manual script
require 'vendor/autoload.php';

// Mocking minimal CI4 env
$password = '123456';
$hash = password_hash($password, PASSWORD_BCRYPT);
echo "Password: $password\n";
echo "Hash: $hash\n";
echo "Verify Correct: " . (password_verify($password, $hash) ? 'YES' : 'NO') . "\n";

// Now check if hashing it again works differently
$hash2 = password_hash($hash, PASSWORD_BCRYPT);
echo "Double Hash: $hash2\n";
echo "Verify Double Hash: " . (password_verify($password, $hash2) ? 'YES' : 'NO') . "\n";
