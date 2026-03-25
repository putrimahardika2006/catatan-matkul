<?php
require_once("config_pdo.php");

$id = $_GET["id"];

if (isset($_POST["update"])) {
    $sql = "UPDATE student SET name=?, nim=?, phone=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST["name"],
        $_POST["nim"],
        $_POST["phone"],
        $id
    ]);
    header("Location: index.php");
}

$stmt = $pdo->prepare("SELECT * FROM student WHERE id=?");
$stmt->execute([$id]);
$row = $stmt->fetch();
?>

<form method="POST">
Name: <input type="text" name="name" value="<?= $row['name'] ?>"><br><br>
NIM: <input type="text" name="nim" value="<?= $row['nim'] ?>"><br><br>
Phone: <input type="text" name="phone" value="<?= $row['phone'] ?>"><br><br>
<input type="submit" name="update" value="Update">
</form>