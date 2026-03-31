<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=jobs_in_kolar", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT * FROM categories");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Current Categories:\n";
    foreach ($categories as $cat) {
        echo "ID: " . $cat['id'] . " | Name: " . $cat['name'] . " | Icon: " . $cat['icon'] . "\n";
    }

    $stmt = $pdo->prepare("SELECT * FROM categories WHERE name LIKE :name");
    $name = '%Government%';
    $stmt->execute(['name' => $name]);
    $governmentCat = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($governmentCat) {
        echo "\nFound Government Category: ID " . $governmentCat['id'] . "\n";
    } else {
        echo "\nGovernment Category not found.\n";
    }

    $stmt = $pdo->prepare("SELECT * FROM categories WHERE name = :name");
    $stmt->execute(['name' => 'Manufacturing Industries']);
    $manufacturingCat = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($manufacturingCat) {
        echo "Found Manufacturing Industries Category: ID " . $manufacturingCat['id'] . "\n";
    } else {
        echo "Manufacturing Industries Category not found.\n";
    }

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
