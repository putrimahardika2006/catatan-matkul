<?php

$data = [
    ["name" => "John", "id" => "001", "score" => 100],
    ["name" => "Jane", "id" => "002", "score" => 84.3],
    ["name" => "Bob", "id" => "003", "score" => 70.3],
    ["name" => "Smith", "id" => "004", "score" => 60],
    ["name" => "Tom", "id" => "005", "score" => 90.5],
    ["name" => "Jack", "id" => "006", "score" => 68.9],
];


function getGrade($score) {
    if ($score >= 90) return "A";
    elseif ($score >= 80) return "A-";
    elseif ($score >= 70) return "B";
    elseif ($score >= 65) return "B-";
    else return "C";
}


$total = 0;
foreach ($data as $student) {
    $total += $student["score"];
}
$average = $total / count($data);


echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>ID</th><th>Name</th><th>Score</th><th>Grade</th></tr>";

foreach ($data as $student) {
    echo "<tr>";
    echo "<td>{$student['id']}</td>";
    echo "<td>{$student['name']}</td>";
    echo "<td>{$student['score']}</td>";
    echo "<td>" . getGrade($student['score']) . "</td>";
    echo "</tr>";
}

echo "</table>";
echo "<p>Average: " . round($average, 0) . "</p>";
?>