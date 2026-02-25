<!DOCTYPE html>
<html lang="en">

<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แสดงข้อมูลแผนก_PDO</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    
</head>

<body>
<?php

    include ("heal.php");
?>
     <!-- Navbar
     <nav class="navbar navbar-inverse navbar-fixed-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="http://localhost/php2566/PDO/">Mobb</a>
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
        </div> </nav> -->
    <div class="container">
        <?php
        
        ?>

        <form method="post" accept-charset="UTF-8">
            <div class="search-box">
                <div class="form-group">
                    <label for="field">ระบุฟิล:</label>
                    <select id="field" name="field" class="form-control">
                        <option value="dept_no">รหัสแผนก</option>
                        <option value="dept_name">ชื่อแผนก</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="textSearch">ที่ต้องการค้นหา:</label> 
                    <div class="input-group">
                        <input type="text" name="textSearch" id="textSearch" class="form-control">
                        <div class="input-group-btn">
                            <button type="submit" name="btnSearch" class="btn btn-primary">
                                Search
                            </button>
                            <button type="submit" name="btnInsert" class="btn btn-success" formaction="ins_dept_PDO.html">
                                Insert
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <?php
       
       
       include("conn_pdo.php");
       //้เช็ดการกดปุ่มค้น หาข้อมูล 
       
       try {
           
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
                       <th>Department ID</th>
                       <th>Department name</th>
                      <th colspan='2'>Edit information</th>
                   </tr>
               </thead>
               <tbody>";
       
               while ($row = $stmt->fetch()) {
                echo "<tr>";
                echo "<td>" . $row["dept_no"] . "</td>";
                echo "<td>" . $row["dept_name"] . "</td>";
                echo "<td><a href='upd_dept_form.php?dept_no=" . $row["dept_no"] . "' class='btn btn-warning btn-sm'>Edit</a></td>";
                echo "<td><a href='dlt_dept.php?dept_no=" . $row["dept_no"] . "' class='btn btn-danger btn-sm' onclick='return confirmDelete()'>Delete</a></td>";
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
