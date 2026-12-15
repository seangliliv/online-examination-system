<?php include '../../Admin/page/dashboard.php'; ?>
 <section class="home-section">
    <div class="ms-5 mt-5">
        <h2>Manage Course Lists</h2>
        <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#myModal1"><i class='bx bx-plus-medical'></i>Add course</button>
    </div>
 

        <!-- Modal For Add Course -->
    <div class="modal fade" id="myModal1">
        <div class="modal-dialog">
            <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Add Course</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                
                    <form action="../../Admin/page/course.php" class="addcourse" id="addCourseFrm" method="post">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Course</label>
                                <input name="course_name" id="course_name" class="form-control" placeholder="Input Course" required="" autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label>Course</label>
                                <input name="course_code" id="course_code" class="form-control" placeholder="Input Course Code" required="" autocomplete="off">
                            </div>
                        </div>
                    
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="addcoursebtn" class="btn btn-primary">Add Now</button>
                        </div>
                    </form>
                    
            </div>

            </div>
        </div>
    </div>

<?php 
if (isset($_POST['addcoursebtn'])) {
    $course_name = trim($_POST['course_name']);
    $course_code = (int) $_POST['course_code'];

    $statement = $conn->prepare(
        'INSERT INTO tbl_addcourse (course_name, course_code) VALUES (:course_name, :course_code)'
    );
    if ($statement->execute(['course_name' => $course_name, 'course_code' => $course_code])) {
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
?>
<!-- ====end modal======= -->

<!-- ==retrieve course==== -->
        <table class="table">
                <thead>
                    <tr>
                        <th>Course ID</th>
                        <th>Course Name</th>
                        <th>Course Create</th>
                        <th>Course Code</th>
                    </tr> 
                </thead>
                <tbody>
                    <?php
                     
                        $sql = "SELECT course_id,course_name,course_time_create,course_code FROM tbl_addcourse";
                        $query = $conn->query($sql);
                        while($data = $query->fetch()){
                            $_SESSION['course_id'] = $data['course_id'];
                            $_SESSION['course_name'] = $data['course_name'];
                            $_SESSION['course_time_create'] = $data['course_time_create'];
                            echo "<tr>
                            <td>$data[course_id]</td>
                            <td>$data[course_name]</td>
                            <td>$data[course_time_create]</td>
                 
                            <td>
                            <button class='btn btn-primary' data-bs-toggle='modal' data-bs-target='#modal_update'>Update</button>
                             

                            <!-- ===modal update course=== -->
                                <!-- Modal For Add Course -->
                            <div class='modal fade' id='modal_update'>
                                <div class='modal-dialog'>
                                    <div class='modal-content'>

                                        <div class='modal-header'>
                                            <h4 class='modal-title'>Update Course</h4>
                                            <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
                                        </div>

                                        <div class='modal-body'>
                                            
                                                <form action='../../Admin/page/course.php' class='updatecourse' id='updateCourseFrm' method='post'>

                                                            <div class='col-md-12'>
                                                                <div class='form-group'>
                                                                    <label>Course</label>
                                                                    <input name='course_name' id='course_name' class='form-control' placeholder='Input Course' required autocomplete='off'>
                                                                </div>

                                                                <div class='form-group'>
                                                                    <label>Course</label>
                                                                    <input name='course_code' id='course_code' class='form-control' placeholder='Input Course Code' required autocomplete='off'>
                                                                </div>
                                                            </div>
                                                        
                                                        <div class='modal-footer'>
                                                            <button type='button' class='btn btn-danger' data-bs-dismiss='modal'>Close</button>
                                                            <button type='submit' name='update_coursebtn' class='btn btn-primary'><a class='all_a text-white' href='../../Admin/page/deleted_course.php?course_id=$data[course_id]'>Update Now</button>
                                                        </div>
                                                </form>
                                        </div>
                                    </div>    
                                </div>
                            </div>
                       
                            </td> 

                            <td>
                            <button class='btn btn-danger' data-bs-toggle='modal' data-bs-target='#modal_delete'>DELETE</button>
                            <!-- ==modal deleted course=== -->
                                <!-- Modal -->
                                  <!-- Modal For Add Course -->
                                <div class='modal fade' id='modal_delete'>
                                    <div class='modal-dialog'>
                                        <div class='modal-content'>

                                            <!-- Modal Header -->
                                            <div class='modal-header'>
                                                <h4 class='modal-title'>Delete Course</h4>
                                                <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
                                            </div>

                                            <div class='modal-body'>
                                                Are you sure that you want to delete? 
                                            </div>

                                            <div class='modal-footer'>
                                                <button type='button' class='btn btn-danger' data-bs-dismiss='modal'>Close</button>
                                                <button type='button' class='btn btn-warning'><a class='all_a' href='../../Admin/page/deleted_course.php?course_id=$data[course_id]'>Yes</button>
                                            </div>
                                         
                                        </div>

                                    </div>
                                </div>
                            </td>
                            </tr>";
                            
                        }
                    ?>
                </tbody>
        </table>
</section>


 