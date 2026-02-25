<?php
$host = "localhost";
$user = "root";
$passwd = "";
$db = "googlemap";

$conn = new mysqli($host, $user, $passwd, $db);

// Check connection
if ($conn->connect_error) {
    die("ติดต่อฐานข้อมูลไม่ได้ เพราะว่า ".$conn->connect_error);
}

?>