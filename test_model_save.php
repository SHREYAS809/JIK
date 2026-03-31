<?php
// To be executed from the command line in the portal directory
// php spark test_model_save.php

namespace App\Controllers;

require dirname(__DIR__) . '/app/Config/Constants.php';
require dirname(__DIR__) . '/system/bootstrap.php';

use App\Models\UserModel;

$userModel = new UserModel();
$email = 'test_hash@test.com';

// Clean old tests
$userModel->where('email', $email)->delete();

$data = [
    'name' => 'Hash Tester',
    'email' => $email,
    'password' => 'secret123',
    'role' => 'seeker'
];

if (!$userModel->insert($data)) {
    echo "Insert Fail: " . print_r($userModel->errors(), true) . "\n";
    exit;
}

$user = $userModel->where('email', $email)->first();
echo "Inserted Hash: " . $user['password'] . "\n";

$verify = password_verify('secret123', $user['password']);
echo "Verify Test User: " . ($verify ? 'SUCCESS' : 'FAILURE') . "\n";

// Now test Update
$userModel->update($user['id'], ['password' => 'newSecret123']);
$userUpdated = $userModel->where('email', $email)->first();
echo "Updated Hash: " . $userUpdated['password'] . "\n";
echo "Verify Updated User: " . (password_verify('newSecret123', $userUpdated['password']) ? 'SUCCESS' : 'FAILURE') . "\n";

// Cleanup
$userModel->where('email', $email)->delete();
