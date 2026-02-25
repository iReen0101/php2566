<?php
$host = "localhost";
$user = "root";
$passwd = "";
$dbname = "hrdb";
try {
      $conn = new PDO("mysql:host=$host; dbname=$dbname", $user, $passwd);
      $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      //Read: https://www.php.net/manual/en/pdo.error-handling.php
      //echo "Connected successfully";

} catch(PDOException $e) {
	//echo "Connection failed: " . $e->getMessage();
}

$query = "SELECT id, name, email FROM customers"; 
	try {
		$stmt = $conn->prepare($query);
		$stmt->execute();

        $array = $stmt->fetchAll();

	} catch (PDOException $ex) {
		echo 'ขออภัย ไม่สามารถดึงข้อมูลจากฐานข้อมูลได้ <br>';
		echo $ex->getMessage();
	} // try sql execute

$conn = null;


$dataset = array(
    "draw" => 1,
    "totalrecords" => $stmt->rowCount(),
    "totaldisplayrecords" => $stmt->rowCount(),
    "data" => $array
);

echo json_encode($dataset);
?>