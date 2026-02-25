<?php
$host = "localhost";
$user = "root";
$passwd = "";
$dbname = "ajax";
try {
      $conn = new PDO("mysql:host=$host; dbname=$dbname;charset=utf8;", $user, $passwd);
      //echo "Connected successfully";

} catch(PDOException $e) {
	//echo "Connection failed: " . $e->getMessage();
}

?>