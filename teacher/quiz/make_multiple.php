 <?php include '../../teacher/page/t_homepage.php'; ?>

<section class="home-section d-flex justify-content-center align-items-center">
        <div class="quiz shadow p-3 mb-5 mt-5 bg-body rounded">
            
            <form action="make_multiple.php" method="post">
                <div class="form-group">
 
                      <input value="<?php echo $_SESSION['exam_id'];?>" type="hidden" name="exam_id" required>
                      <input value="<?php echo $_SESSION['id'];?>" type="hidden" name="teacher_id" required>
                </div>
                
                <h3 class="text-center" for="question">Make multiple choose</h3><br>
                <hr>
                <?php
                // echo '<script>alert('.$_SESSION['question_limit'].');</script>';
                for($i = 0 ; $i < $_SESSION['question_limit']; $i++){
                        echo '
                        <div class="question d-flex justify-content-between">
                                                            <h5>Question '.($i+1).'</h5>
                                                            <h6>Score: 
                                                            <input class="py-2" type="number" style="width:5rem;" name="score[]" required>
                                                            </h6>
                        </div>' .'
                                <div class="form-group">
                                    <textarea class="form-control" type="text" name="question[]"
                                    placeholder="Enter your question" rows="2" required></textarea>
                                </div>';
                        echo '<br>';
                         
                        echo '  <div class="form-group d-flex mt-3">
                                    <lable>Option1:</lable>
                                    <input class="form-control"  type="text" name="option_1[]" placeholder="Option" required ><br>
                                </div>
                                
                                <div class="form-group d-flex mt-3">
                                    <lable>Option2:</lable>
                                    <input class="form-control"  type="text" name="option_2[]" placeholder="Option" required ><br>
                                </div>

                                <div class="form-group d-flex mt-3">
                                    <lable>Option3: </lable>
                                    <input class="form-control"  type="text" name="option_3[]" placeholder="Option" required ><br>
                                </div>

                                <div class="form-group d-flex mt-3">
                                    <lable>Option4:</lable>
                                    <input class="form-control"  type="text" name="option_4[]" placeholder="Option" required ><br>
                                </div>
                                ';
                        
                        
                        echo '<div class="form-group d-flex mt-3">
                                <lable>Answer: </lable>
                                <input class="form-control" type="text" name="is_correct[]" placeholder="Correct Answer" required>
                            </div>';
                        echo '<hr>';
                        
                    }
                ?>
               
                <button name="addmultiple" class="btn btn-primary" type="submit">Add Now</button>
            </form>  
        </div>
</section>

<?php
 
if(isset($_POST['addmultiple'])){
    $exam_id = $_POST['exam_id'];
    $teacher_id= $_POST['teacher_id'];
    
      for($i = 0 ;$_SESSION['question_limit'] > $i; $i++){
        $multi_question = $_POST['question'][$i];
        $option_1 = $_POST['option_1'][$i];
        $option_2 = $_POST['option_2'][$i];
        $option_3 = $_POST['option_3'][$i];
        $option_4 = $_POST['option_4'][$i];
        $is_correct = $_POST['is_correct'][$i];
        $score=$_POST['score'][$i];
        $sql = "INSERT INTO tbl_multiple (exam_id,multiple_question
        ,option_1,option_2,option_3,option_4,correct_answer, teacher_id,score) VALUES
        (:exam_id,:question,:option_1,:option_2,:option_3,:option_4,:correct_answer,:teacher_id,:score)";
        $statement = $conn->prepare($sql);
        $result = $statement->execute([
            'exam_id' => (int) $exam_id,
            'question' => $multi_question,
            'option_1' => $option_1,
            'option_2' => $option_2,
            'option_3' => $option_3,
            'option_4' => $option_4,
            'correct_answer' => $is_correct,
            'teacher_id' => (int) $teacher_id,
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
