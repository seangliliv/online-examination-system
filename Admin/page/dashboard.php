<?php
require_once __DIR__ . '/../../db/connection.php';
require_role('Admin');
?>
<?php include '../../Admin/a_include/header.php'; ?>
<body>
  <div class="sidebar close">
    <div class="logo-details">
        <img src="../../images/logo.jpg" alt="profileImg">
      <span class="logo_name">
        <div class="profile_name"><?php echo htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8'); ?></div>
        <div class="job"><?php echo htmlspecialchars($_SESSION['type'], ENT_QUOTES, 'UTF-8'); ?></div>
      </span>
    </div>
    <ul class="nav-links">
      <li>
        <a href="#">
          <i class='bx bx-grid-alt' ></i>
          <span class="link_name">Dashboard</span>
        </a>
        <ul class="sub-menu blank">
          <li><a class="link_name" href="#">Category</a></li>
        </ul>
      </li>
      <li>
        <div class="iocn-link">
          <a href="#">
            <i class='bx bx-collection' ></i>
            <span class="link_name">Master Data</span>
          </a>
          <i class='bx bxs-chevron-down arrow' ></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="#">Master Data</a></li>
          <li><a href="../../Admin/page/course.php">Course</a></li>
          <li><a href="../../Admin/page/teacher.php">Teacher</a></li>
          <li><a href="../../Admin/page/students.php">Student</a></li>
         </ul>
      </li>

      <li>
        <div class="iocn-link">
          <a href="#">
            <i class='bx bx-plug' ></i>
            <span class="link_name">Relation</span>
          </a>
          <i class='bx bxs-chevron-down arrow' ></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="#">Relation</a></li>
          <li><a href="#">Class-Lecturer</a></li>
          <li><a href="#">Department-Course </a></li>
          <li><a href="#">Box Icons</a></li>
        </ul>
      </li>

      <li>
        <a href="#">
          <i class='bx bx-pie-chart-alt-2' ></i>
          <span class="link_name">Exam Results</span>
        </a>
        <ul class="sub-menu blank">
          <li><a class="link_name" href="#">Exam Results</a></li>
        </ul>
      </li>
      <li>
        <a href="#">
          <i class='bx bx-line-chart' ></i>
          <span class="link_name">Chart</span>
        </a>
        <ul class="sub-menu blank">
          <li><a class="link_name" href="#">Chart</a></li>
        </ul>
      </li>

       

      <li>
        <a href="#">
          <i class='bx bx-compass' ></i>
          <span class="link_name">Explore</span>
        </a>
        <ul class="sub-menu blank">
          <li><a class="link_name" href="#">Explore</a></li>
        </ul>
      </li>
      <li>
        <a href="#">
          <i class='bx bx-history'></i>
          <span class="link_name">History</span>
        </a>
        <ul class="sub-menu blank">
          <li><a class="link_name" href="#">History</a></li>
        </ul>
      </li>
   
      <li>
        <div class="iocn-link">
          <a href="#">
            <i class='bx bx-cog' ></i>
            <span class="link_name">Setting</span>
          </a>
          <i class='bx bxs-chevron-down arrow' ></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="#">Setting</a></li>
          <li><a href="#">Change Profile</a></li>
          <li><a href="#">Change Password</a></li>
          <li><a href="#">Change Name</a></li>
        </ul>
      </li>

      <li>
        <a href="#">
          <i class='bx bx-arrow-from-left'></i>
          <span class="link_name">Logout</span>
        </a>
        <ul class="sub-menu blank">
          <li><a class="link_name" href="#">Logout</a></li>
        </ul>
      </li>
       
</ul>
  </div>
 
  <section class="home-section">

    <div class="home-content">
      <i class='bx bx-menu'></i>
    </div>
    
  </section>

  <section class="home-section2 contaniner">
    <h3 class="ms-5 mb-5" >Quick Access</h3>
    <div class="row">
      <div class="col-lg-2 col-md-3 col-sm-6">
        <a class="all_a" href="../page/course.php">
          <div class="items">
                <div class="item-style d-flex">
                  <div class="item-style1"></div>
                  <div class="item-style2"></div>
                </div>
                <div class="item">
                   Courses
                </div>
            </div>
        </a>
      </div>
      <div class="col-lg-2 col-md-3 col-sm-6">
        <a class="all_a" href="../page/teacher.php">
          <div class="items">
                <div class="item-style d-flex">
                  <div class="item-style1"></div>
                  <div class="item-style2"></div>
                </div>
                <div class="item">
                   Teacher
                </div>
            </div>
        </a>
      </div>
      <div class="col-lg-2 col-md-3 col-sm-6">
        <a class="all_a" href="../page/students.php">
          <div class="items">
                <div class="item-style d-flex">
                  <div class="item-style1"></div>
                  <div class="item-style2"></div>
                </div>
                <div class="item">
                   Students
                </div>
            </div>
        </a>
      </div>
      <div class="col-lg-2 col-md-3 col-sm-6">
        <a class="all_a" href="../page/feedback.php">
          <div class="items">
                <div class="item-style d-flex">
                  <div class="item-style1"></div>
                  <div class="item-style2"></div>
                </div>
                <div class="item">
                   Feedback
                </div>
            </div>
        </a>
      </div>
    </div>

     
    
  </section>
  
<?php include '../../Admin/a_include/footer.php'; ?>
