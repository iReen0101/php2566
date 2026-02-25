<?php
function Mydata(){
    echo "Student Code : 6450110007<br>";
    echo "Name : Nureen Armad<br>";
    echo "major : IDTM<br>";
}
function printStars($num){
    for($i=1;$i<=$num;$i++){
        echo "*";
    }
    echo"<br>";
}
function triangle($base, $height=10){
    $area = 0.5*$base*$height;
    return $area;   
}
printStars(50);
Mydata();
printStars(50);
echo "พื้นที่สามเหลี่ยม 10*5 = ",triangle(10);
?>