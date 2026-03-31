<?php
$db = new PDO('mysql:host=localhost;dbname=jobs_in_kolar', 'root', '');
$stmt = $db->query('DESCRIBE users');
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    echo $row['Field'] . " (" . $row['Type'] . ")\n";
}
