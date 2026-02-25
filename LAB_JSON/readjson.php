<?php
$data[] = array('stud_id'=>"6350110005",'stud_name'=>"Sunny");
echo json_encode($data,JSON_PRETTY_PRINT);

$datajson = file_get_contents('./dbConfig.json');
echo "<hr>",$datajson;

$datajson2 = file_get_contents('http://localhost/php2566/WK_JSON/json_db.php');
echo "<hr>",$datajson2;

$datajsonphp = json_decode($datajson,true);
echo "<hr>";
var_dump($datajsonphp);

//$dbInfo = json_decode(file_get_contents('dbConfig.json'), TRUE);

?>