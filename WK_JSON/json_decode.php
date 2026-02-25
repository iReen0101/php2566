<?php
$jsonStr ='{ "ID": "6450110007", "Name": "Nureen",
     "surname": "Armad", "Major": "IDTM" }';
$jsonObj = json_decode($jsonStr);
//echo $jsonObj->ID;


$jsonArray = json_decode($jsonStr,true);
echo $jsonArray["Name"];
foreach($jsonArray as $k=>$v) {
    echo "$k= $v</br>";
}
?>