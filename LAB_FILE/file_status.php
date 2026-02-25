<?php
$myFile = "data.csv";
if(file_exists($myFile)) {
    echo $myFile, " size = ",filesize($myFile),"<br>";
    echo $myFile, " is ",
    is_readable ($myFile)?"readable":"not readable";

}
else {
    echo $myFile, " does not exitence";
}
?>