
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Dept</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
   table {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

 td,  th {
  border: 1px solid #ddd;
  padding: 8px;
}

 tr:nth-child(even){background-color: #f2f2f2;}

 tr:hover {background-color: #ddd;}

 th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #04AA6D;
  color: white;
}
      </style>
  <div class="container-fluid">
    <a class="navbar-brand" href="#">WORKSHOP</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      
    </div>
  </div>
</nav>
</head>

<body>


<div class="container">
<form action ="" method = "post">
<div class="form-group">
        <select class="form-control" name ="field" id="field">
            <option value="dept_no">รหัสแผนก</option>
            <option value="dept_name">ชื่อแผนก</option>
        </select><br>
        <input type="text" class="form-control" name="textSearch" id="textSearch"><br>
        <input type="submit" class="btn btn-primary" value="Search" name="btn" formaction="<?php $_SERVER["PHP_SELF"];?>">
        <input type="submit" class="btn btn-success" value="Insert" name="btnInsert" formaction ="ins_dept_pdo.html">
</div>
</form>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php
include "./conn_pdo.php";

if (isset($_POST["btnSearch"])) { 
    $field = $_POST["field"];
    $textSearch = $_POST["textSearch"] . "%";

    if ($field == "dept_no"){
        $sql = "SELECT dept_no, dept_name FROM DEPT
        WHERE dept_no LIKE :p_textSearch";
    } elseif  ($field == "dept_name"){
        $sql = "SELECT dept_no, dept_name FROM DEPT
        WHERE dept_name LIKE :p_textSearch";
    }
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':p_textSearch', $textSearch);
} else {
    $sql ="SELECT * FROM dept ";
    $stmt = $conn->prepare($sql);
}

$stmt->execute();

if ($stmt) {
    echo "<table border='1'>";
    echo "<tr><th>รหัสแผนก</th><th>ชื่อแผนก</th><th>Edit</th><th>Delete</th></tr>";

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
        echo "<tr><td>", $row['dept_no'], "</td><td>", $row['dept_name'], "</td>",
            "<td><a href='update_dept_form.php?dept_no=", $row["dept_no"], 
            "'>Edit -- </a></td>",
            "<td><a href='del_dept_pdo.php?dept_no=", $row["dept_no"],
             "' onclick=\"return confirm('Confirm Delete data?')\">Delete</a></td></tr>";
    }

    echo "</table>";
    echo "จำนวน = ", $stmt->rowCount(), " รายการ";
} else {
    echo "Error executing the statement.";
}
?>
</body>
</html>

      