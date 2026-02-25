<?php
$deptNO = $_GET["dept_no"];

include ("conn_pdo.php");

$sql = "DELETE FROM dept 
        WHERE dept_no = :deptNO";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':deptNO', $deptNO, PDO::PARAM_STR);
    $stmt->execute();
    $pdo = null;
    echo $sql;
    echo "Delete Successful";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
