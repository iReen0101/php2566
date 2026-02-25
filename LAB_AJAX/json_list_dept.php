<?php
//1 create connection & 2. select db
require('mysql_conn.php');

//3. Prepare sql statement
$stmt = $conn->prepare("SELECT * FROM dept order by dept_no"); 

//4. Send SQL statement to execute 
$stmt->execute();

if ($stmt !== false) {
   //echo "There are ".  $stmt->rowCount(). " departments: <br>";
   //Initialize array variable
   $json_list_all = array();
   
   //$counter = 0;

   while ($row = $stmt ->fetch(PDO::FETCH_ASSOC)) {   
       //++$counter;
       //echo "Counter: " . $counter . "<br>";
       $json_list_all[] = $row;
       /*
       $json_list_all[] = array(
        'dept_no' => $row['dept_no'],
        'dept_name' => $row['dept_name']
        );
        */
   }
   header('Content-type: application/json; charset=utf-8');
   echo json_encode($json_list_all);
   
   /* TEST
   $json = json_encode($json_list_all);
   $json_get = json_decode($json, TRUE);
   echo "hr <br>";
   echo "test <br>";
   var_dump($json_get);
   */
} else {
  echo "Nothing to display";
}

$conn = null;
?>