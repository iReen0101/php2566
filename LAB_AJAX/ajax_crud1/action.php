<?php
//Database connection by using PHP PDO
$username = 'root';
$password = '';
// Create Object of PDO class by connecting to Mysql database
// กำหนด charset=utf8 เพื่อให้แสดงภาษาได้ แทนที่จะเป็น ?????
$connection = new PDO('mysql:host=localhost;dbname=ajax;charset=utf8', $username, $password ); 
//PHP เวอร์ชั่นตั้งแต่ 5.3.6 ลงมา
//$connection = new PDO('mysql:host=localhost;dbname=firstdb', $username, $password,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));

if(isset($_POST["action"])) //Check value of $_POST["action"] variable value is set to not
{
 //For Load All Data
 if($_POST["action"] == "Load") 
 {
  $stmt = $connection->prepare("SELECT * FROM customers ORDER BY id DESC");
  $stmt->execute();
  $result = $stmt->fetchAll();
  $output = '';
  $output .= '
   <table class="table table-bordered">
    <tr>
     <th width="40%">First Name</th>
     <th width="40%">Last Name</th>
     <th width="10%">Update</th>
     <th width="10%">Delete</th>
    </tr>
  ';
  if($stmt->rowCount() > 0)
  {
   foreach($result as $row)
   {
    $output .= '
    <tr>
     <td>'.$row["first_name"].'</td>
     <td>'.$row["last_name"].'</td>
     <td><button type="button" id="'.$row["id"].'" class="btn btn-warning btn-xs update">Update</button></td>
     <td><button type="button" id="'.$row["id"].'" class="btn btn-danger btn-xs delete">Delete</button></td>
    </tr>
    ';
   }
  }
  else
  {
   $output .= '
    <tr>
     <td align="center">Data not Found</td>
    </tr>
   ';
  }
  $output .= '</table>';
  echo $output;
 }

 //This code for Create new Records
 if($_POST["action"] == "Create")
 {
  $stmt = $connection->prepare("
   INSERT INTO customers (first_name, last_name) 
   VALUES (:bp_first_name, :bp_last_name)
  ");
  $stmt->bindParam(':bp_first_name', $_POST["firstName"]);
  $stmt->bindParam(':bp_last_name', $_POST["lastName"]);
  
  $result = $stmt->execute();
  if(!empty($result))
  {
   echo 'Data Inserted';
  }
 }

 //This Code is for fetch single customer data for display on Modal
 if($_POST["action"] == "Select")
 {
  $output = array();
  $stmt = $connection->prepare(
   "SELECT * FROM customers 
   WHERE id = :bp_id LIMIT 1"
  );
  $stmt->bindParam(':bp_id', $_POST["id"]);
  
  $stmt->execute();
  $result = $stmt->fetchAll();
  foreach($result as $row)
  {
   $output["first_name"] = $row["first_name"];
   $output["last_name"] = $row["last_name"];
  }
  echo json_encode($output);
 }

 if($_POST["action"] == "Update")
 {
  $stmt = $connection->prepare(
   "UPDATE customers 
   SET first_name = :bp_first_name, last_name = :bp_last_name 
   WHERE id = :bp_id
   "
  );

  $stmt->bindParam(':bp_first_name', $_POST["firstName"]);
  $stmt->bindParam(':bp_last_name', $_POST["lastName"]);
  $stmt->bindParam(':bp_id', $_POST["id"]);
  $result = $stmt->execute();
  if(!empty($result))
  {
   echo 'Data Updated';
  }
 }

 if($_POST["action"] == "Delete")
 {
  $stmt = $connection->prepare(
   "DELETE FROM customers WHERE id = :bp_id"
  );
  $stmt->bindParam(':bp_id', $_POST["id"]);
  $result = $stmt->execute();
  if(!empty($result))
  {
   echo 'Data Deleted';
  }
 }

}

?>