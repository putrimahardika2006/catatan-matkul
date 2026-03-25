<!DOCTYPE html>
<html>
<body>

<form method="post">
   <input type="text" name="studentNIM" placeholder="Find student NIM"/>
   <input type="submit" name="submit" value="Search"/>
</form>

<div>
<?php
require_once("database.php");

$db = new DBConnection();
$result = $db->getAllStudents();

if (isset($_POST["submit"]) && !empty($_POST["studentNIM"])) {
   $studentNIM = $_POST["studentNIM"];
   $result = $db->getStudentByNIM($studentNIM);
}

while ($row = $result->fetch()) {
   echo("id: " . $row[0] . ", ");
   echo("name: " . $row[1] . ", ");
   echo("nim: " . $row[2] . ", ");
   echo("phone: " . $row[3] . "<br/>");
}
?>
</div>

</body>
</html>