<?php
$host = "localhost";
$dbName = "quizz";
$userName = "root";
$password = '';


try {
    $conn = new PDO("mysql:host=$host;dbname=$dbName", $userName, $password);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>