<?php
class DBConnection {
   private $conn;

   public function __construct() {
       $this->conn = new PDO("mysql:host=localhost;dbname=myssip", "root", "root");
   }

   public function __destruct() {
       $this->conn = null;
   }

   public function getAllStudents() {
       $sql = "SELECT id, name, nim, phone FROM student";
       return $this->conn->query($sql);
   }

   public function getStudentByNIM($studentNIM) {
   $sql = "SELECT id, name, nim, phone FROM student WHERE nim = ?";
   $statement = $this->conn->prepare($sql);
   $statement->execute([$studentNIM]);
   return $statement;
}
}
?>