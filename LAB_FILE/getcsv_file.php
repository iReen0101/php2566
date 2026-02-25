<?php
$myFile = "data.csv";
$fpData = fopen($myFile,"a+");

echo "<table border=1>";
while($row = fgetcsv($fpData)){
    // echo "<tr><td>",$row[0],"</td>";
    // echo "<td>",$row[1],"</td>";
    // echo "<td>",$row[2],"</td></tr>";
    echo "<tr>";
    foreach($row as $value){
        echo "<td>$value</td>";
    }
    echo "</tr>";
}
    echo "</table>";
    fclose($fpData);
?>
