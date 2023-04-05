<?php
    include '../../teacher/page/t_homepage.php';
?>
 
<!-- ====section show exam lists== -->
<section class="home-section">
    <div class="ms-5 mt-5">
        <h2>Manage Exam Lists</h2>
        <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#myModal2"><i class='bx bx-plus-medical'></i>Add Exam</button>
    </div>
    
        
    <div class="container mt-5">
                <div class="row">
                    <?php
                    $conn = mysqli_connect($servername, $username, $password, $dbName);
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
                                echo "
                                <div class='col-lg-3 col-md-6 col-sm-12 mb-5'>
                                    <div class='shadow p-4 mb-5 bg-body-tertiary rounded' style='width: 18rem;'>
                                        <div class='card-body'>
                                            <h5 class='card-title'>$data[exam_title]</h5>
                                            <h6 class='card-subtitle mb-2 text-body-secondary'>Course Code:$data[course_id]</h6>
                                            <p class='card-text'>$data[exam_description]</p>
                                            <h6>Question Limit:$data[question_limit]</h6>
                                            <h6>Time Limit:$data[time_limit]</h6>
                                            <button class='btn btn-primary'><a class='all__a' href='../../teacher/page/option_create_exam.php?exam_id=$_SESSION[exam_id]'>Manage</a></button>
                                            <button class='btn btn-primary'>Edit</button>
                                            <button class='btn btn-danger'><a class='all__a' href='./delete.php?exam_id=$data[exam_id]'>DELETE</a></button>
                                        </div>
                                    </div>
                                </div>
                                ";
                            }
                        
                    ?>
                </div>
            </div>
            
</section>