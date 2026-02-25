<?php
// เพิ่มข้อมูล 0003,Somsak,15000
$myFile = "data.csv";
$fpData = fopen($myFile,"a");
$id = "0003";
$name = "Somsak";
$salary = 15000;
$data2write = $id.",".$name. ",".$salary.PHP_EOL;
echo $data2write;
fwrite($fpData,$data2write);
fclose($fpData);

?>