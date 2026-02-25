<?php
 
/*
 * Following code will get single employees details
 * An employee is identified by employee id (emp_id)
 */
 
// array for JSON response
header("Content-type: application/json; charset=utf-8");
$response = array();
include("mysql_conn.php");	
 
// retrieve an employee record from employees table    
$stmt = $conn->prepare("SELECT * FROM employees ORDER BY emp_id");     
$stmt->execute();

if ($stmt !== false) {   
    // check for row count
    if ($stmt->rowCount() > 0) {
        
        $response["employee"] = array();

        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $employee = array();
            $employee["empid"]  = $row["emp_id"];
            $employee["fname"]  = $row["firstname"];
            $employee["lname"]  = $row["lastname"];
            $employee["age"]    = $row["age"];
            $employee["hometown"] = $row["hometown"];
            $employee["deptno"] = $row["dept_no"];

            array_push($response["employee"], $employee);   
        }
        // success
        $response["success"] = 1;

        // echoing JSON response
        echo json_encode($response);
    } else {
        // no employee found
        $response["success"] = 0;
        $response["message"] = "No Employee found";

        // echo no users JSON
        echo json_encode($response);
    }
} else {
    // no employee found
    $response["success"] = 0;
    $response["message"] = "No Employee found";

    // echo no users JSON
    echo json_encode($response);
}
?>