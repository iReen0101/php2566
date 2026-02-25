<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แสดงข้อมูลแผนก</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        body {
            background-color: Yellow; 
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white; 
        }

        th,
        td {
            padding: 8px;
            text-align: center;
            border-bottom: 2px solid #f9bdbb;
        }

        th {
            background-color: #444; 
            color: white;
        }

       
        .search-box {
            margin-top: 20px;
            display: flex;
            align-items: center;
        }

        .search-box .form-group {
            margin-right: 10px;
        }

        .container {
            background-color: blanchedalmond; 
            border-radius: 10px; 
            padding: 20px; 
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); 
            margin-top: 30px; 
        }
    </style>
</head>



<body>
     <!-- Navbar -->
     <nav class="navbar navbar-inverse navbar-fixed-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="http://localhost/php2566/PDO/">PDO</a>
            </div>
            <div class="collapse navbar-collapse" id="myNavbar">
                <ul class="nav navbar-nav">
                    <li class="active"><a href="#"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="ins_dept_form.html"><i class="fas fa-plus"></i> Insert</a></li>
                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fas fa-database"></i> Data
                            <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="#">Option 1</a></li>
                            <li><a href="#">Option 2</a></li>
                            <li><a href="#">Option 3</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php
        
        ?>

        <form method="post" accept-charset="UTF-8">
            <div class="search-box">
                <div class="form-group">
                    <label for="field">ระบุฟิลที่ต้องการค้นหา:</label>
                    <select id="field" name="field" class="form-control">
                        <option value="dept_no">รหัสแผนก</option>
                        <option value="dept_name">ชื่อแผนก</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="textSearch">ระบุข้อมูลที่ต้องการค้นหา:</label>
                    <div class="input-group">
                        <input type="text" name="textSearch" id="textSearch" class="form-control">
                        <div class="input-group-btn">
                            <button type="submit" name="btnSearch" class="btn btn-primary">
                                ค้นหา
                            </button>
                            <button type="submit" name="btnInsert" class="btn btn-success" formaction="ins_dept_PDO.html">
                                เพิ่มข้อมูล
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <?php
        $dsn = "mysql:host=localhost;dbname=firstdb";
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
                        <th colspan='2'>แก้ไขข้อมูล</th>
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

</html>
