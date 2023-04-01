 <?php include '../../teacher/page/t_homepage.php'; ?>

<section class="home-section d-flex justify-content-center align-items-center">
        <div class="quiz shadow p-3 mb-5 mt-5 bg-body rounded">
            
            <form action="make_multiple.php" method="post">
                <div class="form-group">
                      <input value="<?php echo $_SESSION['exam_id'];?>" type="hidden" name="exam_id" required="">
                </div>
                
                <label for="question">Make multiple choose</label><br>
                <hr>
                <?php
                // echo '<script>alert('.$_SESSION['question_limit'].');</script>';
                for($i = 0 ; $i < $_SESSION['question_limit']; $i++){
                        echo 'Question'.($i+1);
                        echo '  <input type="text" class="input" placeholder="Enter your Question" name="question[]" required>';
                        echo '<br/>';
                        for ($j = 0 ; $j <4; $j++){
                        echo '  <div class="form-group">
                                    <label for="">Option:</label>
                                    <input type="text" name="option1" placeholder="Option" required>
                                </div>';
                        }
                        echo '<hr>';

                    }
                ?>
                <input type="button" value="Add Option" class="btn add-option">
                <hr>
                <button name="addmultiple" class="btn btn-primary" type="submit">Add Now</button>
            </form>  
        </div>
     
</section>

<?php
if(isset($_POST['addmultiple'])){
    $exam_id = $_POST['exam_id'];
    $teacher_id= $_POST['teacher_id'];
    
      for($i = 0 ;$_SESSION['question_limit'] > $i; $i++){
        $question = $_POST['question'][$i];
        $mysql = "INSERT INTO tbl_question (question_id, exam_id, teacher_id, question_text) VALUES (NULL,'$exam_id','$teacher_id','$question');";
        $result = (mysqli_query($conn,$mysql));
        if($result==true){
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
