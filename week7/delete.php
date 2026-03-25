<?php
$conn = mysqli_connect("localhost", "root", "root", "myssip", 8889);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = $_GET["id"];

$sql = "DELETE FROM student WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: show.php");
    exit();
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}

mysqli_close($conn);
?>