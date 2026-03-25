<?php
$data = [
    "John;Male;CIT",
    "Jane;Female;CIT",
    "Jack;Male;CIS",
    "Claudia;Female;CIT",
    "Vera;Female;CIS",
    "Fransisca;Female;CIT",
    "Smith;Male;CIS",
    "Lyana;Female;CIT"
];

$maleCount = 0;
$femaleCount = 0;
$citCount = 0;
$cisCount = 0;

$maleStudents = [];
$femaleStudents = [];

foreach ($data as $student) {
    list($name, $gender, $program) = explode(";", $student);

    if ($gender == "Male") {
        $maleCount++;
        $maleStudents[] = $name;
    } else {
        $femaleCount++;
        $femaleStudents[] = $name;
    }

    if ($program == "CIT") {
        $citCount++;
    } else {
        $cisCount++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Statistics Result</title>
    <style>
        .box {
            border: 2px solid black;
            padding: 15px;
            width: 420px;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="box">
    Male: <?= $maleCount; ?><br>
    Female: <?= $femaleCount; ?><br><br>

    CIT: <?= $citCount; ?><br>
    CIS: <?= $cisCount; ?><br><br>

    Male students: <?= implode(", ", $maleStudents); ?><br>
    Female students: <?= implode(", ", $femaleStudents); ?>
</div>

</body>
</html>
?>