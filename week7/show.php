<?php
$conn = mysqli_connect("localhost", "root", "root", "myssip", 8889);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM student";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>

<h2>Student Data</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>NIM</th>
        <th>Phone</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row["id"]; ?></td>
            <td><?php echo $row["name"]; ?></td>
            <td><?php echo $row["nim"]; ?></td>
            <td><?php echo $row["phone"]; ?></td>
            <td>
                <a href="delete.php?id=<?php echo $row["id"]; ?>">
                    Delete
                </a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>

<?php mysqli_close($conn); ?>