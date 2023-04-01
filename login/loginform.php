<?php 
include "../db/connection.php";
if (isset($_POST['loginbtn'])) {

	function validate($data){
      $data = trim($data);
	  $data = stripslashes($data);
	  $data = htmlspecialchars($data);
	  return $data;
	}

	$email = validate($_POST['email']);
	$password= validate($_POST['pwd']);

	 
		$sql = "SELECT * FROM tbl_register WHERE email='$email' AND pwd='$password'";
 
		$query=mysqli_query($conn,$sql);
		if (!empty($query)) {
			if($row = mysqli_fetch_array($query)) {
				$_SESSION['id'] = $row['id'];
				$_SESSION['name'] = $row['name'];
				$_SESSION['email'] = $row['email'];
				$_SESSION['pwd'] = $row['pwd'];
				$_SESSION['type'] = $row['type'];

				if($_SESSION['type'] == 'Admin'){
					header('location: ../Admin/page/dashboard.php');
				}else if($_SESSION['type'] == "Teacher"){
					header('location: ../teacher/page/t_homepage.php'); 
				}
				else{
					header('location: ../student/page/s_homepage.php'); 
				}

			
            // while($data=$query->fetch_assoc()){

			// 	$type = $data['type'];

			// 	if($type == "Admin"){
			// 		header('location: ../Admin/dashboard.php'); 
			// 	}else if($type == "Teacher"){
			// 		header('location: ../teacher/t_homepage.php'); 
			// 	}
			// 	else{
			// 		header('location: ../student/s_homepage.php'); 
			// 	}
                 
            // }
			 
		}else{
			$error_message= "Incorrect Email or Password!";
		}
    	 
        $conn->close();
}
}
?>

 

<?php include("../Client/c_include/Header.php")?>
 
<body>
    
    <!-- ====login form== -->

    <div class="login-box" style="margin-top:150px">
        <p>Login</p>
        <form action="loginform.php" method="post">
          <div class="user-box">
            <input required name="email" type="text">
            <label class="text-dark">Email</label>
          </div>
          <div class="user-box">
            <input required="" name="pwd" type="password">
            <label class="text-dark">Password</label>
          </div>

          
             <button name="loginbtn" type="submit" class="btn btn-primary">
            <!-- <span></span>
            <span></span>
            <span></span>
            <span></span> -->
             Login
            </button>
          
          
          
        </form>
        <p>Don't have an account? <a href="signup.php" class="a2">Sign up!</a></p>
         <p><a class="a2" href="forgot-password.php">Forgot password?</a></p>
      </div>
    <!-- ===end login form==== -->

</body>
</html>

 