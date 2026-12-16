<html>
<head>
<title>Health Insurance</title>
</head>
<body>
<?php 

if(isset($_POST['gsub'])){
$roles=$_POST['role'];
$name=$_POST['uname'];
$pas=$_POST['pass'];
$ema=$_POST['em'];
$image = $_FILES['image']['name'];
  	// Get text
  	// image file directory
  	$target = "image/".basename($image);
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$sql = "insert into user(User_type,username,password,email,Photo) values ('$roles','$name','$pas','$ema','$image')";
if(!mysql_query($sql,$con))
{
die('Error:'.mysql_error());
}
echo '<script type="text/javascript">("በትክክል ተመዝግቧል");window.location=\'createaccountx.php\';</script>';
exit();
die(header("location:createaccountx.php"));
mysql_close($con);
}
/*else
{
echo '<script type="text/javascript">alert("The image is to big!");window.location=\'createaccount.php\';</script>';
exit();
}*/
?>
</body>
</html>
