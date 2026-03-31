<?php
$host = '127.0.0.1';
$db = 'jobs_in_kolar';
$user = 'root';
$pass = '';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_error) {
    die('Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}

$sqlFile = 'database_update.sql';
if (!file_exists($sqlFile)) {
    die("Error: $sqlFile not found.\n");
}

$sql = file_get_contents($sqlFile);

// Remove comments and multi-line comments
$sql = preg_replace('/--.*?\n/', '', $sql);
$sql = preg_replace('/\/\*.*?\*\//s', '', $sql);

// Split by semicolon (crude but usually works for simple SQL)
$queries = explode(';', $sql);

$success = 0;
$errors = 0;

foreach ($queries as $query) {
    $query = trim($query);
    if (empty($query))
        continue;

    if ($mysqli->query($query)) {
        $success++;
    } else {
        echo "Error in query: " . substr($query, 0, 100) . "...\n";
        echo "MySQL Error: " . $mysqli->error . "\n\n";
        $errors++;
    }
}

echo "Migration finished: $success queries successful, $errors errors.\n";
$mysqli->close();
