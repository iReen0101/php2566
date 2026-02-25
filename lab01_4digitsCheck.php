<?php
echo "ค่าที่รับมาคือ ", $_POST["num"], "<br>";
echo "ชนิดข้อมูลเป็น ";
var_dump($_POST["num"]);
echo "", "<br>";
echo "<hr>";
echo "IF ELSEIF ELSE";
echo "<hr>";
$num = $_POST["num"];

if ($num >= 0 && $num < 10) 
{ echo $num, " เป็นตัวเลขหลักหน่วย";}
 elseif ($num < 100) 
 { echo $num, " เป็นตัวเลขหลักสิบ";}
 elseif ($num < 1000) 
 { echo $num, " เป็นตัวเลขหลักร้อย";} 
elseif ($num < 10000) 
{ echo $num, " เป็นตัวเลขหลักพัน";} 
elseif ($num < 100000) 
{ echo $num, " เป็นตัวเลขหลักหมื่น";} 
elseif ($num < 1000000) 
{ echo $num, " เป็นตัวเลขหลักแสน";} 
elseif ($num < 10000000) 
{ echo $num, " เป็นตัวเลขหลักล้าน";}
 else  { echo "ผิดพลาด โปรดระบุเลขที่ไม่ใช่เลขติดลบ และเลขเกินหลักล้าน";}

 ?>