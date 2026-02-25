<?php
if(isset($_GET["dept_no"])) {
    $dept_no = $_GET["dept_no"];

    include "./conn_pdo.php";
    $sql = "DELETE FROM dept
            WHERE dept_no = :p_dept_no";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':p_dept_no', $dept_no);
    $stmt->execute();
    $conn = null;
} else {
    echo "Department number not provided.";
}
?>