<?php
$fac = $_POST["num"];
function facRecursive($facNum) {
if($facNum==0 or $facNum ==1){
    return 1;
}
else {
    return $facNum*facRecursive($facNum-1);
}

}

function facNoRecursive($facNum) {
$sum =1;
for($i=1;$i<=$facNum;$i++){
    $sum *=$i;
}
    return $sum;

}
for($j=1;$j<=$fac;$j++){
    echo "$j! =",facNoRecursive($j),"<br>";
}

?>