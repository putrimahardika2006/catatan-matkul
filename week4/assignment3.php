<?php
function findMaxMin(...$numbers) {

    if (count($numbers) == 0) {
        echo "Max is 0<br>";
        echo "Min is 0";
        return;
    }

    $max = $numbers[0];
    $min = $numbers[0];

    foreach ($numbers as $num) {
        if ($num > $max) {
            $max = $num;
        }
        if ($num < $min) {
            $min = $num;
        }
    }

    echo "Max is $max<br>";
    echo "Min is $min";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="result-box">
    <?php findMaxMin(9, 4, 2, 1, 5, 6, 3, 8, 7); ?>
</div>

<div class="result-box">
    <?php findMaxMin(84.3, 100, 40.2); ?>
</div>

<div class="result-box">
    <?php findMaxMin(); ?>
</div>

</body>
</html>