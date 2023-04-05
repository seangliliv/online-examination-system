<?php include '../../db/connection.php'; ?>
<?php include '../../student/s_include/s_header.php'; ?>
<div class="container">
    <form action="">
        <h2 class='text-center'>Start Quiz </h2>
        <?php
            $exam_id = $_GET['exam_id'];
            $sql = "SELECT * FROM tbl_question WHERE exam_id = '$exam_id' ";
            $result = $conn->query($sql);
            $i = 0;
            while ($data = mysqli_fetch_assoc($result)) {
                $i++;
                $_SESSION['question'] = $data['question'];
                $_SESSION['question_id'] = $data['question_id'];
                $_SESSION['score'] = $data['score'];
                $_SESSION['question_text'] = $data['question_text'];
                echo '  <div class="d-flex justify-content-between"
                            <h6> '.($i).'.'.$_SESSION['question_text'].'</h6>
                            <h6> Score: '.$_SESSION['score'].'</h6> 
                        </div>';
                echo '<br>';
                echo '  <div class="form-group">
                            <textarea class="form-control" type="text" name="answer[]"
                            placeholder="Input your answer" rows="3" required></textarea>
                            </div>';
                echo ' <input type="hidden" name="question[]" value="'.$_SESSION['question_id'].'">';
                echo '<br>';
            }  
        ?>
        
        <button class='btn btn-primary' type="submit" name="submit_answer">SUBMIT</button>
    </form> 
</div>
