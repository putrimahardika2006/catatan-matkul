<?php
$conn = mysqli_connect("localhost", "root", "root", "myssip", 8889);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "INSERT INTO student (name, nim, phone)
VALUES ('Putri Mahardika', '001202000001', '08123456789')";

if (mysqli_query($conn, $sql)) {
    echo "Data inserted successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>