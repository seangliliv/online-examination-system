 <?php include '../../teacher/page/t_homepage.php'; ?>
<section class="home-section d-flex justify-content-center align-items-center">
        <div class="quiz shadow p-3 mb-5 mt-5 bg-body rounded">
            
            <form action="make_question.php" method="post">
                <div class="form-group">
                      <input value="<?php echo $_SESSION['exam_id'];?>" type="hidden" name="exam_id" required>
                      <input value="<?php echo $_SESSION['id'];?>" type="hidden" name="teacher_id" required>
                </div>

                <h3 class="text-center" for="question">Make Question</h3><br>
                <hr>
                <div class="options-container">
                    <div class="form-group">
                       
                    <?php
                        for($i = 0 ; $i < $_SESSION['question_limit']; $i++){
                                            echo '
                                                     
                                                        <div class="question d-flex justify-content-between"
                                                            <h5>Question '.($i+1).'</h5>
                                                            <h6>Score: <input class="py-2" type="number" style="width:5rem;" name="score" required></h6>
                                                        </div>' .'
                                                     
                                                    <div class="form-group">
                                                                <textarea class="form-control" type="text" name="question[]"
                                                                placeholder="Enter your question" rows="3" required></textarea>
                                                    </div>';
                                            echo '<br/><br/>';
                        }
                    ?>
                </div>
                <hr>
                <button name="addquestion" class="btn btn-primary" type="submit">Add Now</button>
            </form>  
        </div>
     
</section>

<?php
if (isset($_POST['addquestion'])){
    $exam_id = $_POST['exam_id'];
    $teacher_id= $_POST['teacher_id'];
    $score=$_POST['score'];
    
      for($i = 0 ;$_SESSION['question_limit'] > $i; $i++){
        $question = $_POST['question'][$i];
        $sql = "INSERT INTO tbl_question (exam_id, teacher_id, question_text, score) VALUES (:exam_id, :teacher_id, :question, :score)";
        $statement = $conn->prepare($sql);
        $result = $statement->execute([
            'exam_id' => (int) $exam_id,
            'teacher_id' => (int) $teacher_id,
            'question' => $question,
            'score' => (int) $score,
        ]);
        if($result){
             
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
