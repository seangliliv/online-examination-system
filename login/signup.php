<?php
include "../db/connection.php";
if (isset($_POST['signup'])) {
    function validate($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
      }
      
      $name = validate($_POST['name']);
      $email = validate($_POST['email']);
      $pwd = validate($_POST['pwd']);
      $con_pwd = validate($_POST['con_pwd']);
      $type= ($_POST['type']);
      
      $sql= "INSERT INTO tbl_register (name,email,pwd,con_pwd,type) values ('$name','$email','$pwd','$con_pwd','$type')";
      if(mysqli_query($conn,$sql)){
        
        $sql = "SELECT * FROM tbl_register WHERE name='$name'";
        $query=mysqli_query($conn,$sql);
        if (!empty($query)) {
        if($row = mysqli_fetch_array($query)) {
   
          $_SESSION['id'] = $row['id'];
          $_SESSION['name'] = $row['name'];
          $_SESSION['email'] = $row['email'];
          $_SESSION['pwd'] = $row['pwd'];
          $_SESSION['type'] = $row['type'];
          if($_SESSION['type'] == "Teacher"){
              header('location: ../teacher/page/t_homepage.php'); 
          }
          else if($_SESSION['type'] == "Student"){
              header('location: ../student/page/s_homepage.php'); 
          }
          }
          else{
              echo "Error:" .$sql.":-" .mysqli_error($conn);
          }
          mysqli_close($conn);
        }
      }
      }
?>



<?php include("../Client/c_include/Header.php")?>
<?php include("../Client/c_include/menu.php")?>
<body>
    
    <!-- ====sign up form== -->

    <div class="login-box" style="margin-top:200px">
        <p>Sign Up</p>
        <form action="signup.php" method="POST" >
          <div class="user-box">
            <input required="" name="name" type="text">
            <label class="text-dark">Full Name</label>
          </div>
          <div class="user-box">
            <input required="" name="email" type="email">
            <label class="text-dark">Email Address</label>
          </div>
          <div class="user-box">
            <input required="" name="pwd" type="password">
            <label class="text-dark">Password</label>
          </div>
          <div class="user-box">
            <input required="" name="con_pwd" type="password">
            <label class="text-dark">Confirm Password</label>
          </div>
            <div class="form-check">
              <input class="form-check-input" name="type" id="radio1" type="radio" value="Teacher">
              <label class="form-check-label" id="radio1">
                Teacher
              </label>
            </div>

            <div class="form-check">
              <input class="form-check-input" name="type" id="radio1" type="radio" value="Student">
              <label class="form-check-label" id="radio1">
                Student
              </label>
            </div>
        
           <button type="submit" name="signup" class="btn btn-primary">Sign up</button>
        </form>
        <h6>Don't have an account? <a href="loginform.php" class="a2">Login!</a></h6>
      </div>
    <!-- ===end sign up form==== -->

</body>
</html>


 