<?php
// Mark all EXISTING users as already verified so they don't get locked out
$db = new PDO('mysql:host=127.0.0.1;dbname=jobs_in_kolar', 'root', '');
$stmt = $db->exec("UPDATE users SET email_verified = 1 WHERE email_verified = 0 OR email_verified IS NULL");
echo "Updated $stmt existing users to verified.\n";
