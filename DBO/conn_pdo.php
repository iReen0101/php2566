<?php
$host = "localhost";
$dbName = "firstdb";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbName", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully";  
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>