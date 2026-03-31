<?php
require 'app/Config/Database.php';
$config = new \Config\Database();
$db = \Config\Database::connect();
$query = $db->query("DESCRIBE users");
echo "<pre>";
print_r($query->getResultArray());
echo "</pre>";
