<!DOCTYPE html>
<html>
<head>
    <title>3x3 Grid</title>
    <style>
        table {
            border-collapse: collapse;
        }
        td {
            border: 1px solid black;
            padding: 0px;
            text-align: center;
        }
    </style>
</head>
<body>

<table>
<?php
$numbers = range(1, 9);
$count = 0;

foreach ($numbers as $num) {

    if ($count % 3 == 0) {
        echo "<tr>";
    }

    echo "<td>$num</td>";
    $count++;

    if ($count % 3 == 0) {
        echo "</tr>";
    }
}
?>
</table>

</body>
</html>