<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แสดงข้อมูลแผนก</title>
</head>

        <li><a href="./ins_emp_from.php"><i class="fas fa-plus"></i>เพิ่มข้อมูล</a></li>


       <body>
     

    <div class="container">
        

        <?php
        $dsn = "mysql:host=localhost;dbname=quizz";
        $username = "root";
        $password = "";

        try {
            $pdo = new PDO($dsn, $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            if (isset($_POST["btnSearch"])) {
                $field = $_POST["field"];
                $textSearch = $_POST["textSearch"];
                $sql = "SELECT * FROM dept WHERE $field LIKE :textSearch";
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':textSearch', $textSearch, PDO::PARAM_STR);
                $stmt->execute();
            } else {
                $sql = "SELECT * FROM dept";
                $stmt = $pdo->query($sql);
            }

            echo "<table class='table table-hover table-striped table-bordered'>
                <thead>
                    <tr>
                        <th>รหัสแผนก</th>
                        <th>ชื่อแผนก</th>
                        <th>ตำแหน่ง</th>
                        <th>เงืนเดือน</th>
                        <th>วันที่เข้าทำงาน</th>
                        <th>แผนก</th>
                        
                    </tr>
                </thead>
                <tbody>";

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . $row["dept_no"] . "</td>";
                echo "<td>" . $row["dept_name"] . "</td>";
                
                echo "<td><a href='upd_dept_form.php?dept_no=" . $row["dept_no"] . "' class='btn btn-warning btn-sm'>Edit</a></td>";
                echo "<td><a href='dlt_dept.php?dept_no=" . $row["dept_no"] . "' class='btn btn-danger btn-sm'>Delete</a></td>";
                echo "</tr>";
            }

            echo "</tbody></table>";

            echo "จำนวนข้อมูล : ", $stmt->rowCount(), " รายการ<br>";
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
    </div>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>

</body>
</html>