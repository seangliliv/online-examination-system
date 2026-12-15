<?php include '../../teacher/page/t_homepage.php'; ?>
<section class="home-section">

<div class="contaniner">
    <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-12">
            <form action="../../teacher/quiz/make_question.php" method="post">
        
                    <div class="card" style="width:30rem; height:15rem">
                        <div class="card-body">
                            <h5 class="card-title">Question and Answer</h5>
                            <p class="card-text">You can create Question for students and 
                            Version rate by yourself</p>
                            <button name="ques_btn" type="submit" class="btn btn-primary">Create </button>
                        </div>
                    </div> 
            </form>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-12">
            <form action="../../teacher/quiz/make_multiple.php" method="post">
                <div class="card" style="width:30rem;height:15rem">
                    <div class="card-body">
                        <h5 class="card-title">Multiple choice</h5>
                        <p class="card-text">You can create Multiple choice and make option for students</p>
                        <button name="multi_btn" type="submit" class="btn btn-primary">Create</button>
                    </div>
                </div>
            </form> 
        </div>

        <div class="col-lg-4 col-md-6 col-sm-12">
            
            <form action="../../teacher/quiz/make_truefalse.php" method="post">
                <div class="card" style="width:30rem;height:15rem">
                    <div class="card-body">
                        <h5 class="card-title">True or False</h5>
                        <p class="card-text">You can create true or false question for students</p>
                        <button name="tf_btn" type="submit" class="btn btn-primary">Create</button>
                    </div>
                </div>

            </form> 

        </div>
        
    </div>
</div>

</section>

<?php
$exam_id = (int) $_GET['exam_id'];
$sql = "SELECT question_limit FROM tbl_addexam WHERE exam_id = :exam_id";
$quary = $conn->prepare($sql);
$quary->execute(['exam_id' => $exam_id]);
$data = $quary->fetch();
$exam_limited = $data['question_limit'];
// echo '<script>alert('.$exam_limited.');</script>';
$_SESSION['question_limit'] = $exam_limited;
 
?>