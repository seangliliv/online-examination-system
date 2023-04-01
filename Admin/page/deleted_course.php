<?php
  include "../../db/connection.php";

  if(isset($_GET['course_id'])){
   $course_id = $_GET['course_id'];

   $sql_course = "DELETE FROM tbl_addcourse where course_id=$course_id";
   $sql_exam = "DELETE FROM tbl_addexam where course_id=$course_id";
   $conn->query($sql_course);
   $conn->query($sql_exam);

   header('location: ../../Admin/page/course.php');
  }
  
?>
    