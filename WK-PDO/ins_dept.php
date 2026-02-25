<?php 
$deptNo = $_POST["dept_no"];
$deptName = $_POST["dept_name"];
include "./conn_pdo.php";
$sql = "INSERT INTO dept(dept_no,dept_name)
        VALUES(:bp_deptNo,:bp_deptName)";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':bp_deptNo',$deptNo);
$stmt->bindParam(':bp_deptName',$deptName);
$stmt->execute();
$conn = null;

?>