<?php
require_once './api_3.php';

//variable for api_3.php METHOD POST
$getDept = $_POST["p_dept"];

$api = new api();
$jsonService = array();

// for api_3.php
$jsonService = $api->listDept($getDept);

//the JSON message
header('Content-type: application/json; charset=utf-8');
echo json_encode($jsonService);
?>
