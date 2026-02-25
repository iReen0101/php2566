<?php
echo "ค่าที่รับมาคือ ", $_POST["num"], "<br>";
echo "ชนิดข้อมูลเป็น ";
var_dump($_POST["num"]);
echo "", "<br>";
$num = $_POST["num"];
if ($num % 2 == 0) {
    echo "\$getNum%2 = 0";
    echo "<hr>";
    echo "IF ELSE";
    echo "<hr>";
    echo $num, " เป็นเลขคู่ (even)";
} else {
    echo "\$getNum%2 = 1";
    echo "<hr>";
    echo "IF ELSE";
    echo "<hr>";
    echo $num, " เป็นเลขคี่ (odd)"; }