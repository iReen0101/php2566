<?php
// Takes raw data from the request
$json = file_get_contents('http://localhost/php2566/LAB_JSON/json_service1.php');

echo $json;

// Converts it into a PHP array
$data = json_decode($json,true);

echo "<hr>";
print_r($data);

?>
