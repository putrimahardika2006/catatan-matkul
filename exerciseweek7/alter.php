<?php
require_once("config_mysqli.php");

$sql = "ALTER TABLE student ADD email VARCHAR(100)";
if ($conn->query($sql)) {
    echo "Column added successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>