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
            <form class="../../teacher/t_include/addexam.php" id="addExam" method="post">
                <div class="col-md-12">
                  <div class="form-group">
                              <label>Select Course</label>
                              <select name='selectCourse' required>
                                  <option>Select Course</option>
                                  <?php 
                                        $query ="SELECT course_id, course_name FROM tbl_addcourse";
                                        $result = $conn->query($query);
                                        $options = $result->fetchAll();
                                        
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

     $sql=" INSERT INTO tbl_addexam (course_id,time_limit,question_limit,exam_title,exam_description,teacher_id) values (:course_id, :time_limit, :question_limit, :exam_title, :exam_description, :teacher_id)";
        $statement = $conn->prepare($sql);
        if($statement->execute([
            'course_id' => (int) $selectcourse,
            'time_limit' => $time_limit,
            'question_limit' => (int) $question_limit,
            'exam_title' => $examtitle,
            'exam_description' => $examdescription,
            'teacher_id' => (int) $teacher_id,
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
?>
 
