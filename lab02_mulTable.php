<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiple Table</title>
    <style>
        table {
            border-collapse: collapse;
            width: 12%;
        }
        td {
            text-align: center;
            padding: 8px;
        }
        tr:nth-child(odd) {
            background-color: #b8d1f3;
        }
        tr:nth-child(even) {
            background-color: #dae5f4;
        }
    </style>
</head>


<body>


<?php
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    echo "<h1>". "Multiplication Table ($num1 X $num2)". "</h1>";
    echo "<table>";


    $bg_color='#b8d1f3';
   
    for ($i = 1; $i <= $num2; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= $num1; $j++) {
            echo "<td>", ($i * $j), "</td>";
        }
       
        echo "</tr>";
    }

    echo "</table>";
    ?>

</body>

</html>