<?php
$host = '127.0.0.1';
$db = 'jobs_in_kolar';
$user = 'root';
$pass = '';
$port = 3306;

echo "Connecting to $host:$port with user $user and db $db...\n";

try {
    $mysqli = @new mysqli($host, $user, $pass, $db, $port);
    if ($mysqli->connect_error) {
        die('Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
    }
    echo "SUCCESS: Connected to database!\n";
    $mysqli->close();
} catch (Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
}

echo "\nTrying with 'localhost'...\n";
try {
    $mysqli = @new mysqli('localhost', $user, $pass, $db, $port);
    if ($mysqli->connect_error) {
        echo 'Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error . "\n";
    } else {
        echo "SUCCESS: Connected with 'localhost'!\n";
        $mysqli->close();
    }
} catch (Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
}
