<?php
$students = [
    array("id" => "001", "name" => "John Doe", "major" => "CIT"),
    array("id" => "002", "name" => "Jane Doe", "major" => "CIS"),
    array("id" => "003", "name" => "Bob Smith", "major" => "CIS"),
    array("id" => "004", "name" => "Tom Hudson", "major" => "CIT"),
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Table</title>
</head>
<body>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Major</th>
    </tr>

    <?php foreach ($students as $student) { ?>
    <tr>
        <td><?php echo $student["id"]; ?></td>
        <td><?php echo $student["name"]; ?></td>
        <td><?php echo $student["major"]; ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
>