<?php
require 'app/Config/Database.php';
require 'system/bootstrap.php';

$userModel = new \App\Models\UserModel();

$adminData = [
    'name' => 'System Admin',
    'email' => 'admin@jobskolar.com',
    'password' => 'Admin@123',
    'role' => 'admin',
    'phone' => '1234567890',
    'email_verified' => 1
];

if($userModel->insert($adminData)) {
    echo "Admin created successfully!\n";
    echo "Email: admin@jobskolar.com\n";
    echo "Password: Admin@123\n";
} else {
    echo "Failed to create admin\n";
    print_r($userModel->errors());
}