<html>
<head>
<title>Health Insurance</title>
</head>
<body>
<?php 
if(isset($_POST['gsub'])){
$cid=$_POST['cid'];
$role=$_POST['role'];
$uname=$_POST['username'];
$pass=md5($_POST['password']);
//$pas=md5($pass);
$fname=$_POST['fname'];
$mname=$_POST['mname'];
$lname=$_POST['lname'];
$add=$_POST['add'];
$pno=$_POST['pno'];
$em=$_POST['em'];
$gender=$_POST['gender'];
$image = $_FILES['image']['name'];
$year=$_POST['selectop'];
  	// Get text
  	// image file directory
  	$target = "image/".basename($image);
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$query="INSERT INTO user(User_type,username,password,Email,Photo)
		VALUES ('$role','$uname','$pass','$em','$image')";
		$query1="INSERT INTO customers(username,Customer_ID,Firstname,Middlename,Lastname,Address,Phone_no,Email,Gender,Photo,year,Issue_date)
		VALUES ('$uname','$cid','$fname','$mname','$lname','$add','$pno','$em','$gender','$image','$year',now())";
if(!mysql_query($query,$con))
{
die('Error:'.mysql_error());
}
if(!mysql_query($query1,$con))
{
die('Error:'.mysql_error());
}
if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
  		 echo"you registered successfully!";
	 Print '<script>window.location.assign("log.php");</script>'; // redirects to register.php
  	}else{
  		$msg = "Failed to register";
  	}
mysql_close($con);
}
?>
</body>
</html>
