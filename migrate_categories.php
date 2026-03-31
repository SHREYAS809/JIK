<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=jobs_in_kolar", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $oldId = 982; // Government
    $newId = 1;   // Manufacturing Industries

    // 1. Update jobs table
    $stmt = $pdo->prepare("UPDATE jobs SET category_id = :newId WHERE category_id = :oldId");
    $stmt->execute(['newId' => $newId, 'oldId' => $oldId]);
    echo "Updated " . $stmt->rowCount() . " jobs from ID $oldId to ID $newId.\n";

    // Update string-based category column if it exists
    $stmt = $pdo->prepare("UPDATE jobs SET category = 'manufacturing' WHERE category = 'government'");
    $stmt->execute();
    echo "Updated " . $stmt->rowCount() . " jobs category strings.\n";

    // 2. Delete old category
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = :oldId");
    $stmt->execute(['oldId' => $oldId]);
    echo "Deleted category ID $oldId.\n";

    // 3. Ensure "Manufacturing Industries" has the correct icon
    $stmt = $pdo->prepare("UPDATE categories SET name = 'Manufacturing Industries', icon = 'bi-factory' WHERE id = :newId");
    $stmt->execute(['newId' => $newId]);
    echo "Verified Manufacturing Industries metadata.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
