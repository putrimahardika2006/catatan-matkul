<?php
require_once("config_pdo.php");

if (isset($_POST["submit"])) {
    $sql = "INSERT INTO student (name, nim, phone) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST["name"], $_POST["nim"], $_POST["phone"]]);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Add Student</h2>

<form method="POST">
Name: <input type="text" name="name"><br><br>
NIM: <input type="text" name="nim"><br><br>
Phone: <input type="text" name="phone"><br><br>
<input type="submit" name="submit" value="Add">
</form>

</body>
</html>