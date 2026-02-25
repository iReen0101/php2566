<?php
$jsonArray = json_decode(file_get_contents(
        "http://localhost/php2566/WK_JSON/json_db1.php"),true);
echo $jsonArray[0]["ID"];
echo $jsonArray[1]["ID"];

$jsonObj = json_decode(file_get_contents(
    "http://localhost/php2566/WK_JSON/json_db1.php"));
    
?>

curl