<?php
$myFile = "data.csv";
$fpData = fopen($myFile,"a+");
$id = "0004";
$name = "Somchai";
$salary = 17000;
$data2write = array($id,$name,$salary);
fputcsv($fpData,$data2write);
fclose($fpData);
?>