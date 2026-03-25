<?php
$students = [
    array("id" => "001", "name" => "John Doe", "score" => 90.3),
    array("id" => "002", "name" => "Jane Doe", "score" => 80.5),
    array("id" => "003", "name" => "Bob Smith", "score" => 82.3),
    array("id" => "004", "name" => "Tom Hudson", "score" => 91.7),
];

// hitung total score
$total = 0;

foreach ($students as $student) {
    $total += $student["score"];
}

// hitung average
$average = $total / count($students);

// tampilkan hasil
echo "Average score: " . $average;
?>
