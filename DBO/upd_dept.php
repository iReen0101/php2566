<?php
$deptNo = $_POST["dept_no"];
$deptName = $_POST["dept_name"];

include ("conn_pdo.php");

try {
    $sql = "UPDATE dept
            SET dept_name = :deptName
            WHERE dept_no = :deptNo";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':deptName', $deptName, PDO::PARAM_STR);
    $stmt->bindParam(':deptNo', $deptNo, PDO::PARAM_STR);

    if ($stmt->execute()) {
        echo "Update Successful";
    } else {
        echo "Error executing statement: " . $stmt->errorInfo()[2];
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
} finally {
    if (isset($stmt)) {
        $stmt->closeCursor();
    }
}
?>
