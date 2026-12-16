<?php 
 session_start(); 
include('connection.php'); 
 if(isset($_SESSION['validuser']))
 {
  $username=$_SESSION['validuser'];
 } 
 ?>


<!DOCTYPE html>
<html lang="en">
<head>
	<title>Health Insurance</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="http://localhost/healthinsurance/assets/images/icons/favicon.ico"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="http://localhost/healthinsurance/assets/vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="http://localhost/healthinsurance/assets/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="http://localhost/healthinsurance/assets/fonts/iconic/css/material-design-iconic-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="http://localhost/healthinsurance/assets/vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="http://localhost/healthinsurance/assets/vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="http://localhost/healthinsurance/assets/vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="http://localhost/healthinsurance/assets/vendor/select2/select2.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="http://localhost/healthinsurance/assets/vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="http://localhost/healthinsurance/assets/css/util.css">
	<link rel="stylesheet" type="text/css" href="http://localhost/healthinsurance/assets/css/main.css">
<!--===============================================================================================-->
</head>
<body>
	
	<div class="limiter">
		<div class="container-login100" style="background-image: url('images/bg-01.jpg');">
			<div class="wrap-login100">
				<form class="login100-form validate-form" method="post">
					<span class="login100-form-logo">
						<i class="zmdi zmdi-landscape"></i>
					</span>

					<span class="login100-form-title p-b-34 p-t-27">
						Log in
					</span>

					<div class="wrap-input100 validate-input" data-validate = "Enter username">
						<input class="input100" type="text" name="username" placeholder="Username">
						<span class="focus-input100" data-placeholder="&#xf207;"></span>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Enter password">
						<input class="input100" type="password" name="password" placeholder="Password">
						<span class="focus-input100" data-placeholder="&#xf191;"></span>
					</div>

					<div class="contact100-form-checkbox">
						<input class="input-checkbox100" id="ckb1" type="checkbox" name="remember-me">
						<label class="label-checkbox100" for="ckb1">
							Remember me
						</label>
					</div>

					<div class="container-login100-form-btn">
						<button class="login100-form-btn" type="submit" name="login">
							
						</button>
					</div>

					<div class="text-center p-t-90">
						<a class="txt1" href="forget1.php">
								
						</a>
					</div>
				</form>
			</div>
		</div>
	</div>
	

	<div id="dropDownSelect1"></div>
	
<!--===============================================================================================-->
	<script src="http://localhost/healthinsurance/assets/vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="http://localhost/healthinsurance/assets/vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script src="http://localhost/healthinsurance/assets/vendor/bootstrap/js/popper.js"></script>
	<script src="http://localhost/healthinsurance/assets/vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="http://localhost/healthinsurance/assets/vendor/select2/select2.min.js"></script>
<!--===============================================================================================-->
	<script src="http://localhost/healthinsurance/assets/vendor/daterangepicker/moment.min.js"></script>
	<script src="http://localhost/healthinsurance/assets/vendor/daterangepicker/daterangepicker.js"></script>
<!--===============================================================================================-->
	<script src="http://localhost/healthinsurance/assets/vendor/countdowntime/countdowntime.js"></script>
<!--===============================================================================================-->
	<script src="http://localhost/healthinsurance/assets/js/main.js"></script>

</body>
</html>

<?php
 //include('connection.php'); 
 if(isset($_POST['login']))
 {
   $user =$_POST['username'];
   $password=md5($_POST['password']);
    //$password=trim(base64_decode($password1));
   //$old_password1=trim(base64_decode($old_password1));
   //$pas=md5($password);
  //$password=(md5($_POST['pass']));
$query1 = "SELECT * FROM user WHERE username='$user' AND password = '$password';";
	$result=mysql_query($query1);
	if(!$result){
		die("Login Failed".mysql_error());
	}
	$rowCheck = mysql_num_rows($result);
	$row=mysql_fetch_array($result);
$role=$row['User_type'];	
  $status=$row['status'];	
	//if($row['level']==1){
		//if($status==="De-Active"){
//echo "your account has been deacteveted please contact your Administrator";
//}	
		if($role=='Administrator')
		{
			$_SESSION['validuser']=$user;
		 echo "<script>window.location='AdminPage.php';</script>";		
}			
				if($role=='Customer')
		{
			$_SESSION['validuser']=$user;
			 if($status==="De-Active"){
echo "your account has been deacteveted please contact your Administrator";
}	else{
		 echo "<script>window.location='Registerarpage.php';</script>";
		 }
		}	
			if($role=='Manager')
		{
			$_SESSION['validuser']=$user;
			$_SESSION['validuser']=$user;
			// if($status==="De-Active"){
			 echo "<script>window.location='Managerpage.php';</script>";
//echo "your account has been deacteveted please contact your Administrator";
}	
		 //else{
		 //echo "<script>window.location='Managerpage.php';</script>";	
//}		 
		
				if($role=='Hospital HI Officer')
		{
			$_SESSION['validuser']=$user;
		 echo "<script>window.location='hospitalHIO.php';</script>";			
		}		
		 if ($role=='Hospital Card Officer')
		{
			$_SESSION['validuser']=$user;
		 echo "<script>window.location='HCOpage.php';</script>";
		}
		else {
		 echo ("Incorrect username and password!".mysql_error());
		}}
		//if($status==="De-Active"){
//echo "your account has been deacteveted please contact your Administrator";
//}	
   //} 
mysql_close($conn);
?>