<?php
$stdArray = array("ID"=>"6450110007","Name"=>"Nureen","surname"=>"Armad","Major"=>"IDTM");
echo json_encode($stdArray,JSON_PRETTY_PRINT); 
echo "<hr>";
$phpStdObj = new stdClass;
$phpStdObj ->id = "6450110007";
$phpStdObj ->name = "Nureen";
$phpStdObj ->major = "IDTM";
$jsonStd = json_encode($phpStdObj );
echo $jsonStd;

?>