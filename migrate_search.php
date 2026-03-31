<?php
try {
    $db = new PDO('mysql:host=localhost;dbname=jobs_in_kolar', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $cols = [
        'gender' => "ENUM('male', 'female', 'other') DEFAULT NULL AFTER qualification",
        'years_of_experience' => "INT DEFAULT 0 AFTER profile_pic",
        'current_salary' => "DECIMAL(10,2) DEFAULT NULL AFTER years_of_experience",
        'expected_salary' => "DECIMAL(10,2) DEFAULT NULL AFTER current_salary",
    ];

    foreach ($cols as $col => $definition) {
        $stmt = $db->query("SHOW COLUMNS FROM users LIKE '$col'");
        if (!$stmt->fetch()) {
            $db->exec("ALTER TABLE users ADD COLUMN $col $definition");
            echo "Added $col column.\n";
        }
    }

    echo "Migration completed successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
