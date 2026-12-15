<?php
  require_once __DIR__ . "/../../db/connection.php";
  require_role('Admin');

  if(isset($_GET['course_id'])){
   $course_id = (int) $_GET['course_id'];

   $statement = $conn->prepare('DELETE FROM tbl_addexam WHERE course_id = :course_id');
   $statement->execute(['course_id' => $course_id]);
   $statement = $conn->prepare('DELETE FROM tbl_addcourse WHERE course_id = :course_id');
   $statement->execute(['course_id' => $course_id]);

   header('location: ../../Admin/page/course.php');
  }
  
?>
    