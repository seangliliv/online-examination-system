<?php
require_once __DIR__ . '/../../db/connection.php';
require_role('Student');
?>
<?php include '../../student/s_include/s_header.php'; ?>
 
<body style="background-color:rgb(227, 237, 247) ;">

<div class="wrapper">
    <div class="sidebar">
      <div class="bg_shadow">hi</div>
        <div class="sidebar__inner">
           <div class="close">
          <i class="fas fa-times"></i>
        </div>
        <div class="profile_info">
            <div class="profile_img">
              <i class="fa-solid fa-user"></i>
              <!-- <img src="profile.png" alt="profile_img"> -->
            </div>
            <div class="profile_data">
                <p class="name text-white"><?php echo htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8');?></p>
                <p class="role"><?php echo htmlspecialchars($_SESSION['type'], ENT_QUOTES, 'UTF-8');?></p>
                <div class="btn">Update Profile</div>
            </div>
        </div>
        <ul class="siderbar_menu">
            <li><a href="#">
              <div class="icon"><i class="fas fa-laptop"></i></div>
              <div class="title">Dashboard</div>
              </a></li>  
          <li><a href="#">
              <div class="icon"><i class="fas fa-newspaper"></i></div>
              <div class="title">Testing</div>
              </a></li>  
          <li><a href="#">
              <div class="icon"><i class="fas fa-file-alt"></i></div>
              <div class="title">Documents</div>
              </a></li>  
          <li><a href="#">
              <div class="icon"><i class="fas fa-cog"></i></div>
              <div class="title">Settings</div>
              </a></li>  
          <li><a href="#">
              <div class="icon"><i class="fas fa-question-circle"></i></div>
              <div class="title">Help</div>
              </a></li>  
        </ul>
      </div>
    </div>
    <div class="main_container">
      <div class="top_navbar">
          <div class="hamburger">
              <div class="hamburger__inner">
                  <i class="fas fa-bars"></i>  
              </div>  
          </div>
         <ul class="menu">
            <li><a href="../page/joinCourse.php" class="active">Course</a></li>
            <li><a href="#"></a></li>
            <li><a href="#">About</a></li>
         </ul>
         <ul class="right_bar">
            <li><i class="fas fa-search"></i></li>
            <li><i class="fas fa-sign-out-alt"></i></li> 
         </ul>
      </div>
      
      <div class="container">
        <!-- ===connect modal join course=== -->
        <div class="d-flex justify-content-between mb-5">
            <h3 class="course">Course List</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#join_course">Join Course</button>
        </div>
            <div class="row">
           <?php
            $exmaminer=$_SESSION['id'];
            $sql = "SELECT course_name,exam_id,time_limit,question_limit,exam_title,exam_description,join_date,student_id 
            FROM tbl_addcourse c inner join tbl_addexam e on c.course_id=e.course_id inner join tbl_examiner s on s.course_id =e.course_id  where student_id=:student_id";
            $query = $conn->prepare($sql);
            $query->execute(['student_id' => $exmaminer]);
            while($data = $query->fetch()){
                                  
                                echo "
                                <div class='col-lg-3 col-md-6 col-sm-12 mb-5'>
                                    <div class='quiz__item shadow p-4 mb-5 bg-body-tertiary rounded' style='width: 18rem;'>
                                    <div class='first d-flex justify-content-between'>
                                            <div class='icon'>
                                                <script src='https://cdn.lordicon.com/ritcuqlt.js'></script>
                                                <lord-icon
                                                    src='https://cdn.lordicon.com/iiixgoqp.json'
                                                    trigger='hover'
                                                    >
                                                </lord-icon>
                                            </div>
                                            <div class='title'>
                                                <h3 class='mt-4 mb-5'>$data[exam_title]</h3></div>
                                            <div class='join_date'>23-12-2023</div>
                                        </div>
                                        <div class='description'>$data[exam_description]</div>
                                        <div class='question_list mt-2'>Question:$data[question_limit]</div>
                                        <hr>
                                        <div class='foot d-flex justify-content-between'>
                                            <div class='time'>Time: $data[time_limit] minutes</div>
                                            <button type='submit' class='btn btn-primary'><a class='all__a text-white' href='../../student/s_quiz/qAnda.php?exam_id=$data[exam_id]'>START</a></button>
                                        </div>
                                    </div>
                                </div>
                                ";  

                            }     
           ?>
           </div>
      </div>


 
 

 