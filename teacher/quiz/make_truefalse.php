 <?php include '../../teacher/page/t_homepage.php'; ?>
<section class="home-section d-flex justify-content-center align-items-center">
        <div class="quiz shadow p-3 mb-5 mt-5 bg-body rounded">

            <form action="../../teacher/quiz/make_truefalse.php" method="post">
                <div class="form-group">
                      <input value="<?php echo $_SESSION['exam_id'];?>" type="hidden" name="exam_id" required="">
                </div>

                <label for="question">Make True or False question: </label><br>
                <hr>
                <?php
                // echo '<script>alert('.$_SESSION['question_limit'].');</script>';
                        for($i = 0 ; $i < $_SESSION['question_limit']; $i++){
                                            echo 'Question'.($i+1);
                                            echo '  <input type="text" class="input" placeholder="Enter your Question" name="question[]">';
                                            echo '<br/>';
                                            echo '  <div class="form-group">
                                                        <label for="">True:</label>
                                                        <input type="text" name="true" placeholder="True option">
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="">False:</label>
                                                        <input type="text" name="true" placeholder="false option">
                                                    </div>
                                                    ';
                                            echo '<hr>';
                        }
                ?>
                <input type="button" value="Add Option" class="btn add-option">
                <hr>
                <button class="btn btn-primary" type="submit">Add Now</button>
            </form>  
        </div>
     
</section>

<?php
if(isset($_POST['addqiuz'])){
}
?>
