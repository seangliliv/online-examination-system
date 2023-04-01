<?php
    include '../../teacher/page/t_homepage.php';
?>

<!-- ==section add exam=== -->
 
<!-- Modal For Add Exam -->
<div class="modal fade" id="myModal2">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Add Exam</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
            <form class="../../teacher/page/exam.php" id="addExam" method="post">
                <div class="col-md-12">
                  <div class="form-group">
                              <label>Select Course</label>
                              <select name='selectCourse' required>
                                  <option>Select Course</option>
                                  <?php 
                                        $query ="SELECT course_id, course_name FROM tbl_addcourse";
                                        $result = $conn->query($query);
                                        if($result->num_rows> 0){
                                        $options= mysqli_fetch_all($result, MYSQLI_ASSOC);
                                        }
                                        
                                        foreach ($options as $option) {
                                      ?>
                                  <option value="<?php echo $option['course_id']; ?>"><?php echo $option['course_name']; ?></option>
                                  <?php 
                                          }
                                    ?>
                              </select>
                  </div>

                  
                  <div class="form-group">
                      <label> Exam Time Limit</label>
                      <input type="" name="time_limit" class="form-control" placeholder="Input time limit to display in exam" required="">
                  </div>

                  <div class="form-group">
                      <label>Question Limit to Display</label>
                      <input type="" name="question_limit" class="form-control" placeholder="Input question limit to display" required="">
                  </div>

                  <div class="form-group">
                      <label>Exam Title</label>
                      <input type="" name="examtitle" class="form-control" placeholder="Input Exam Title" required="">
                  </div>

                  <div class="form-group">
                      <label>Exam Description</label>
                      <textarea name="examdescription" class="form-control" rows="4" placeholder="Input Exam Description" required=""></textarea>
                  </div>

                  <div class="form-group">
                      <input value="<?php echo $_SESSION['id'];?>" type="hidden" name="teacher_id" required="">
                  </div>


                  </div>
                  
                  <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="addexambtn" class="btn btn-primary">Add Now</button>
                  </div>
            </div> 
        </form>
      

    </div>
  </div>
</div>
<?php
 
  if (isset($_POST['addexambtn'])) {
      
    $selectcourse= $_POST['selectCourse'];
    $time_limit= $_POST['time_limit'];
    $question_limit=$_POST['question_limit'];
    $examtitle= $_POST['examtitle'];
    $examdescription= $_POST['examdescription'];
    $teacher_id=$_POST['teacher_id'];

     $sql=" INSERT INTO tbl_addexam (exam_id,course_id,time_limit,question_limit,exam_title,exam_description,teacher_id) values (NULL,'$selectcourse', '$time_limit','$question_limit', '$examtitle','$examdescription','$teacher_id');";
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
?>
 
<!-- ===end section add exam== -->

<!-- ====section show exam lists== -->
<section class="home-section">
    <div class="ms-5 mt-5">
        <h2>Manage Exam Lists</h2>
        <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#myModal2"><i class='bx bx-plus-medical'></i>Add Exam</button>
    </div>
    
        
     <table class="table"  >
                <thead>
                <tr>
                    <th>Exam ID</th>
                    <th>Course ID</th>
                    <th>Time Limit</th>
                    <th>Question Limit</th>
                    <th>Exam Title</th>
                    <th>Exam Description>
                 </tr> 
                 </thead>
                <tbody>
                    <?php
                        $exam= $_SESSION['id'];
                        $sql = "SELECT exam_id,course_id,time_limit,question_limit,exam_title,exam_description
                         FROM tbl_addexam where teacher_id = $exam";
                            $query=mysqli_query($conn,$sql);     
                            while($data=mysqli_fetch_array($query)){
                                $_SESSION['exam_id'] = $data['exam_id'];
                                $_SESSION['course_id'] = $data['course_id'];
                                $_SESSION['time_limit'] = $data['time_limit'];
                                $_SESSION['question_limit']= $data['question_limit'];
                                $_SESSION['exam_title'] = $data['exam_title'];
                                $_SESSION['exam_description'] = $data['exam_description'];
                                echo "<tr>
                                    <td>$data[exam_id]</td>
                                    <td>$data[course_id]</td>
                                    <td>$data[time_limit]</td>
                                    <td>$data[question_limit]</td>
                                    <td>$data[exam_title]</td>
                                    <td>$data[exam_description]</td>
                                    <td class='ms-5'>
                                    <button class='btn btn-primary'><a class='all__a' href='../../teacher/page/option_create_exam.php?exam_id=$_SESSION[exam_id]'>Manage</a></button>
                                    <button class='btn btn-primary'>Edit</button>
                                    <button class='btn btn-danger'><a class='all__a' href='./delete.php?exam_id=$data[exam_id]'>DELETE</button>
                                    </td>
                                    </tr>";
                            }
                        
                    ?>
                </tbody>
        </table>
    <!-- </div> -->
</section>