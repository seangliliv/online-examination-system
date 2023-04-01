<?php 
    include '../../student/page/s_homepage.php'
?>
        <div class="container">
            <div class="d-flex justify-content-between mb-5">
                <h3 class="course">Course List</h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#join_course">Join Course</button>
            </div>
            

            <div class="item">
                  
            </div>

        </div>

    </div>
</div>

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
    $course_code=$_POST['code'];
    $student_id=$_POST['student_id'];
    $query ="SELECT course_code FROM tbl_addcourse";
    $result = $conn->query($query);     
    if($data=mysqli_fetch_array($result)){
        if($course_code==$data['course_code']){ 
                    $course_id="SELECT tbl_addcourse.course_id from tbl_addcourse inner join tbl_addexaminer on tbl_addcourse.course_id=tbl_examiner.course_id";
                    $exam_id=" SELECT tbl_addexam.exam_id, tbl_examiner.exam_id from tbl_addexam inner join tbl_addexaminer on tbl_addexam.exam_id==tbl_examiner.exam_id";        
                    $sql=" INSERT INTO tbl_examiner (id,student_id,exam_id,course_id) values (NULL,'$student_id','$exam_id','$course_id');";
                                if(mysqli_query($conn,$sql)){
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
                                      else{
                                          echo "Error:" .$sql.":-" .mysqli_error($conn);
                                      }
                                          mysqli_close($conn);
                                }
                            }
                        }
                    
?>