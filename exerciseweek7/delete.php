<?php
require_once("config_mysqli.php");

$id = $_GET["id"];

$stmt = $conn->prepare("DELETE FROM student WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php");
?>