<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Dept</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>

<body>
<?php

include ("heal.php");
?>
    <div class="container">
        <h2>ข้อมูลแผนก</h2>
        <?php
        $deptNo = isset($_GET["dept_no"]) ? $_GET["dept_no"] : '';
        
        include("conn_pdo.php");
        
        try {
            $sql = "SELECT * FROM dept WHERE dept_no = :deptNo";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':deptNo', $deptNo, PDO::PARAM_STR);
            $stmt->execute();
            
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $deptName = isset($row["dept_name"]) ? $row["dept_name"] : '';
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        } finally {
            if (isset($stmt)) {
                $stmt->closeCursor();
            }
        }
        ?>
    </div>

    <div class="container">
        <h2>Update Dept</h2>
        <form action="upd_dept.php" method="post">
            <div class="form-group">
                <label for="dept_no">รหัสแผนก</label>
                <input type="text" class="form-control" name="dept_no" id="dept_no" value="<?php echo $deptNo ?>" readonly>
            </div>
            <div class="form-group">
                <label for="dept_name">ชื่อแผนก</label>
                <input type="text" class="form-control" name="dept_name" id="dept_name" value="<?php echo $deptName ?>">
            </div>
            <button type="submit" class="btn btn-primary" name="update" value="Update">Update</button>
        </form>
    </div>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>

</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $deptNo = $_POST["dept_no"];
    $deptName = $_POST["dept_name"];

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
}
?>
