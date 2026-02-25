<?php

require_once __DIR__ . '/vendor/autoload.php';
// เพื่อเรียกใช้ไฟล์ autoload.php ซึ่งอยู่ในโฟลเดอร์ vendor ของโปรเจกต์ โดย autoload.php เป็นไฟล์ที่ถูกสร้างขึ้นโดย Composer 
// เพื่อช่วยในการโหลดคลาสและไฟล์ที่จำเป็นต่างๆ ในโปรเจกต์โดยอัตโนมัติ ระบุในไฟล์ composer.json ที่ติดตั้งด้วย Composer

$defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'];

// *******อธิบายฟอนต์******
$mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge($fontDirs, [
        __DIR__ . '/tmp',
    ]),
    'fontdata' => $fontData + [
        'sarabun' => [
            'R' => 'THSarabunNew.ttf',
            'I' => 'THSarabunNew Italic.ttf',
            'B' => 'THSarabunNew Bold.ttf',
            'BI'=> 'THSarabunNew BoldItalic.ttf' 
            
        ]
    ],
    'default_font' => 'sarabun'
]);

ob_start();
//  ใช้คำสั่ง... ประกาศเก็บ buffering หรือ เริ่มเก็บข้อมูล ตั้งเเต่ <!DOCTYPE html> จนไปถึงตำแหน่งสุดท้ายที่ต้องการ 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายงานผลการเรียนนักศึกษาสาขาIDTM </title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <link href="https://fonts.googleapis.com/css?family=Sarabun&display=swap" rel="stylesheet">
<style>
    body{
        font-family: 'Sarabun', sans-serif;
      
    }
</style>
</head>
<body>
 <div class="container">
 <h2 align="center">รายงานผลการเรียน</h2>
 <table class="table table-striped">
  <tr>
    <th>เลขที่</th>
    <th>ชื่อ</th>
    <th>นามสกุล</th>
    <th>เกรดเฉลี่ย</th>
  </tr>
  <tr>
    <td>1</td>
    <td>นายณัฐชนน </td>
    <td>มณียม</td>
    <td>3.99</td>
  </tr>
  <tr>
    <td>2</td>
    <td>นายพงศอ์รรถ </td>
    <td>แก่นอิน</td>
    <td>3.58</td>
  </tr>
  <tr>
    <td>3</td>
    <td>นายธรรมสถติย์</td>
    <td>เเสงจันทร์</td>
    <td>3.65</td>
  </tr>
  <tr>
    <td>4</td>
    <td>นายศุทธิพัฒน์</td>
    <td>วัฒนสิน</td>
    <td>3.30</td>
  </tr>
  <tr>
    <td>5</td>
    <td>นาวสาวนูรีน</td>
    <td>อาหมัด</td>
    <td>3.65</td>
  </tr>
  <tr>
    <td>6</td>
    <td>นายอภิรศักดิ์</td>
    <td>แซ่ตั๋น</td>
    <td>3.65</td>
  </tr>
  <tr>
    <td>7</td>
    <td>นายเจตริน</td>
    <td>ซ่อนกลิ่น</td>
    <td>3.21</td>
  </tr>
  <tr>
    <td>8</td>
    <td>นางสาวซารีณา</td>
    <td>ชูจันทร์</td>
    <td>4.00</td>
  </tr>
  <tr>
    <td>9</td>
    <td>นางสาวคณินทรา </td>
    <td>อินทร์ประหยัด</td>
    <td>3.68</td>
  </tr>
  <tr>
    <td>10</td>
    <td>นางสาวสุนิตา </td>
    <td>เรืองนุ้ย</td>
    <td>3.30</td>
  </tr>
  <tr>
    <td>11</td>
    <td>นางสาวกิตติมา </td>
    <td>ช้างขาว</td>
    <td>3.55</td>
  </tr>
  <tr>
    <td>12</td>
    <td>นางสาวสุภาวดี </td>
    <td>เฟื่องระย้า</td>
    <td>3.55</td>
  </tr>
  <tr>
    <td>13</td>
    <td>นางสาวทิวาพร </td>
    <td>แก้วชูเชิด</td>
    <td>3.45</td>
  </tr>
  <tr>
    <td>14</td>
    <td>นายปวิตร </td>
    <td>คงนคร</td>
    <td>3.55</td>
  </tr>
  <tr>
    <td>15</td>
    <td>นายกฤษกร </td>
    <td>ธนาลัทธกุล</td>
    <td>3.50</td>
  </tr>
  <tr>
    <td>16</td>
    <td>นายภควัต </td>
    <td>พรหมเอี่ยม</td>
    <td>3.50</td>
  </tr>
  <tr>
    <td>17</td>
    <td>นายวีรภัทร </td>
    <td>ส่งศรีจันทร์</td>
    <td>3.85</td>
  </tr>
  <tr>
    <td>18</td>
    <td>นายสิทธิศักดิ์ </td>
    <td>ชูเล็ก</td>
    <td>4.00</td>
  </tr>
</table>
<p align="right">ครูที่ปรึกษา : <i>ศุภโชค สุขเกษม</i></p> 
<p align="right">รายวิชา : <i>946-445-Web-Based Business Application Development (2/2566)</i></p> 
<?php
    $html = ob_get_contents(); 
    // ดึงเนื้อหาหรือเก็บเนื้อหาตั้งเเต่บรรทัดแรกที่ประกาศ เก็บลงไปในตัวแปร html เมื่อได้ข้อมูลมาเเล้วใช้คำสั่ง mpdf เพื่อเขียนไฟล์ pdf 
    $mpdf->WriteHTML($html);
    // เอาข้อมูลที่อยู่ใน html มาใส่
    $mpdf->Output("MyReport.pdf");
    // ส่่ง output เป็นไฟล์ pdf 
    ob_end_flush(); 
    // ส่วนสุดท้ายของการสร้างและส่งเนื้อหาของหน้าเว็บ
?>
<a href="MyReport.pdf" class="btn btn-primary">โหลดผลการเรียน (pdf)</a>
 </div>
</body>

<!-- $html เก็บเนื้อหาที่ประกาศ -->