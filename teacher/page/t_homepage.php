<?php
require_once __DIR__ . '/../../db/connection.php';
require_role('Teacher');
?>
<?php include '../../teacher/t_include/t_header.php'; ?>
<?php include '../../teacher/t_include/addexam.php'; ?>
<body>
  <div class="sidebar close">
    <div class="logo-details"> 
        <img src="../../images/i.jpg" alt="profileImg">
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
            <i class='bx bx-book-alt' ></i>
            <span class="link_name">Exam</span>
          </a>
          <i class='bx bxs-chevron-down arrow' ></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="#">Exam</a></li>
          <li><a href="../../teacher/page/exam.php">Manage Exam</a></li>
          <li><a href="#">Quiz & Exam</a></li>
        </ul>
      </li>

      <li>
        <div class="iocn-link">
          <a href="#">
            <i class='bx bx-pie-chart-alt-2' ></i>
            <span class="link_name">Examinee</span>
          </a>
          <i class='bx bxs-chevron-down arrow' ></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="#">Examinee</a></li>
          <li><a href="#">Rank</a></li>
          <li><a href="#">Result</a></li>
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
  <section class="home-section" >
    <div class="home-content">
      <i class='bx bx-menu'></i>

      <?php

      ?>

    </div>
  </section>
 
  <script src="../../Assets/JS/slidebar.js"></script>
</body>
</html>
