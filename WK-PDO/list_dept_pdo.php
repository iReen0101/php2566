<?php
include "./conn_pdo.php";
$sql = "SELECT e.firstname, e.last_name,
e.phone_number,e.salary FROM employees e";


$result = $conn->query($sql);
while($row = $result->fetch()) {
    fputcsv($fpData,$row);
    }
fclose($fpData); 


?>
