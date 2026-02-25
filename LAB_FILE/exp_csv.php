<?php
include "./conn_pdo.php";
$sql = "SELECT e.firstname, e.last_name,
e.phone_number,e.salary FROM employees e";


$myFile ="salary.csv";
$fpData = fopen($myFile,"w");

$result = $conn->query($sql);
while($row = $result->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($fpData,$row);
    }
    
fclose($fpData); 


?>
