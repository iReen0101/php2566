<?php
require_once './api_1.php';

$myApi = new api();
// $jsonService = array();
// for api_1.php and api_2.php
// $jsonService = $myApi->listDept();

//the JSON message
header('Content-type: application/json; charset=utf-8');
echo json_encode($myApi->listDept(),JSON_PRETTY_PRINT | JSON_FORCE_OBJECT );
?>
