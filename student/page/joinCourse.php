<?php 
    include '../../student/page/s_homepage.php'
?>
<div class="container">
    <!-- <div class="d-flex justify-content-between mb-5">
        <h3 class="course">Course List</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#join_course">Join Course</button>
    </div> -->
 
 

<!-- ==modal join course=== -->
 
     <!-- Modal For Add Course -->
    <div class="modal fade" id="join_course">
        <div class="modal-dialog">
            <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Join Course</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                
                    <form action="../../student/page/joinCourse.php" method="post">
                        
                            <input type="hidden" name="student_id" value="<?php echo $_SESSION['id'];?>">
                            <input type="text" name="code" class="form-control" placeholder="Input course code" required>
                            <input type="hidden" name="course_id">
 
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="join_btn" class="btn btn-primary">Join</button>
                        </div>

                    </form>
                    
             

            </div>
        </div>
    </div>
</body>

<?php
if (isset($_POST['join_btn'])) {
    $course_code = (int) $_POST['code'];
    $student_id = (int) $_POST['student_id'];
    $courseStatement = $conn->prepare('SELECT course_id FROM tbl_addcourse WHERE course_code = :course_code');
    $courseStatement->execute(['course_code' => $course_code]);
    $course = $courseStatement->fetch();

        if($course){
                    $statement = $conn->prepare(
                        'INSERT INTO tbl_examiner (student_id, course_id) VALUES (:student_id, :course_id)'
                    );
                                if($statement->execute([
                                    'student_id' => $student_id,
                                    'course_id' => (int) $course['course_id'],
                                ])){
                                          echo"
                                            <script>
                                                Swal.fire({
                                                title: 'Done!',
                                                text: 'Successfully added course',
                                                icon: 'success',
                                                confirmButtonColor: '#3085d6',
                                                confirmButtonText: 'OK'
                                                });
                                            </script>
                                            ";
                                          
                                      }
        }   
}
                    
             
?>

<!-- ==select course== -->
