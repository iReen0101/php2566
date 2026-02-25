<?php
require_once './api_2.php';


$api = new api();
$jsonService = array();
// for api_1.php and api_2.php
$jsonService = $api->listDept();

//the JSON message
header('Content-type: application/json; charset=utf-8');
echo json_encode($jsonService);
?>
