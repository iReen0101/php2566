<?php
$deptNo = $_POST["dept_no"];
$deptName = $_POST["dept_name"];

include("conn_pdo.php");

try {
    $sql = "INSERT INTO dept (dept_no, dept_name) 
            VALUES (:deptNo, :deptName)";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':deptNo', $deptNo);
    $stmt->bindParam(':deptName', $deptName);
    $stmt->execute();

    echo "Insert Successful";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
} finally {
    if (isset($stmt)) {
        $stmt->closeCursor();
    }
    if (isset($pdo)) {
        $pdo = null;
    }
}
?>
