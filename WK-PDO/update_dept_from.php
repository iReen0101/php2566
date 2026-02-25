<?php
$deptNo = $_GET["dept_no"];
include "./conn_pdo.php";

$sql = "SELECT * FROM dept WHERE dept_no = :bp_dept_no";
$stmt = $conn->prepare($sql);
$stmt->bindParam(":bp_dept_no", $deptNo);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
$dept_name = $row["dept_name"];
$conn = null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Department</title>
</head>
<body>

<form action="upd_dept_pdo.php" method="post">
    <label for="dept_no">รหัสแผนก</label> 
    <input type="text" name="dept_no" id="dept_no" value="<?php echo $deptNo ?>" readonly><br>
    <label for="dept_name">ชื่อแผนก</label> 
    <input type="text" name="dept_name" id="dept_name" value="<?php echo $dept_name ?>"><br>
    <input type="submit" value="Update">
</form>

</body>
</html>
