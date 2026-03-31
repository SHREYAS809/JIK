<?php
$db = new PDO('mysql:host=127.0.0.1;dbname=jobs_in_kolar', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$queries = [
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS email_verified TINYINT(1) DEFAULT 0 AFTER role",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS verification_token VARCHAR(64) NULL AFTER email_verified",
];

foreach ($queries as $sql) {
    $db->exec($sql);
    echo "OK: $sql\n";
}
echo "Done.\n";
