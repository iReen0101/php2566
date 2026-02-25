<?php
include "./../WK-PDO/conn_pdo.php";
header("Content-Type: application/json; charset=UTF-8");
$sql = "SELECT * FROM dept";
$stmt = $conn->prepare($sql);
 $stmt->execute();
$resultArray = array();
while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    //array_push($resultArray,$row["dept_name"]);

    $resultArray[] = array('ID'=>$row["dept_name"]);
}
echo json_encode($resultArray,JSON_PRETTY_PRINT);
?>