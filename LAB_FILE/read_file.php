<?php
$myFile = "data.csv";
$fpData = fopen($myFile,"r");
if($fpData){
    while(!feof($fpData)){
        //echo fread($fpData,10),"<br>";
        //echo fgetc($fpData),"<br>";
        echo fgets($fpData),"<br>";
}

}
else {
    echo "Can not open file",$myFile;
}
?>
