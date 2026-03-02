<?php
// Simple script to test auth logic independently
$password = 'admin123';
$hash = '$2y$10$vdw9F7rruyIdKrpJtzhvLe0arRZEuPEunyo70XUxDa5r08CIr3amS';

echo "Testing Password: " . $password . "\n";
echo "Testing Hash: " . $hash . "\n";
echo "Verify Result: " . (password_verify($password, $hash) ? "SUCCESS" : "FAILURE") . "\n";
