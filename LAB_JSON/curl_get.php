<?php
$dept_no = $_GET['p_dept'];
// Initializing curl
$curl = curl_init();
    
// Sending GET request to reqres.in
// server to get JSON data
curl_setopt($curl, CURLOPT_URL, 
    "http://localhost/php2566/LAB_JSON/json_service3get.php?p_dept=$dept_no");
    
// Telling curl to store JSON
// data in a variable instead
// of dumping on screen
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    
// Executing curl
$response = curl_exec($curl);

// Checking if any error occurs 
// during request or not
if($e = curl_error($curl)) {
    echo $e;
} else {
      
    //echo $response,"<br>";
    // Decoding JSON data
    
    $decodedData = json_decode($response, true); 
    // Outputing JSON data in
    // Decoded form
    //var_dump($decodedData);
    echo "<br>รหัสแผนก :",$decodedData[0]['dept_no'],"<br>" ;
    echo "ชื่อแผนก :",$decodedData[0]['dept_name'],"<br>" ;
}
  
// Closing curl
curl_close($curl);
?>