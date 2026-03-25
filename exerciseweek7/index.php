<?php
require_once("config_pdo.php");

$order = "ASC";
if (isset($_GET['order']) && $_GET['order'] == "DESC") {
    $order = "DESC";
}

$sql = "SELECT * FROM student ORDER BY nim $order";
$stmt = $pdo->query($sql);
?>

<!DOCTYPE html>
<html>
<body>

<h2>Student Data</h2>

<a href="index.php?order=ASC">Order NIM ASC</a> |
<a href="index.php?order=DESC">Order NIM DESC</a>

<br><br>

<a href="add.php">Add Student</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>NIM</th>
    <th>Phone</th>
    <th>Action</th>
</tr>

<?php while ($row = $stmt->fetch()) { ?>
<tr>
    <td><?= $row["id"] ?></td>
    <td><?= $row["name"] ?></td>
    <td><?= $row["nim"] ?></td>
    <td><?= $row["phone"] ?></td>
    <td>
        <a href="update.php?id=<?= $row["id"] ?>">Edit</a> |
        <a href="delete.php?id=<?= $row["id"] ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>