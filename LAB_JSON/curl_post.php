<?php
$deptno = $_POST['p_dept'];

// set post fields
$postdata = array(
    'p_dept' => $deptno
);
// Initializing curl
$curl = curl_init('http://localhost/php2566/LAB_JSON/json_service3post.php');
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata);

// Executing curl
$response = curl_exec($curl);

// Closing curl
curl_close($curl);

echo $response;

// Decoding JSON data
$decodedData = json_decode($response, true);
//var_dump($decodedData);

?>