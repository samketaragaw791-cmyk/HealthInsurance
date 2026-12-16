<html>
<head>
<title>OHIIMS</title>
</head>
<body>
<?php 
$uac=$_POST['uaccount'];
$up=$_POST['pass'];
$old_password1=trim(base64_decode($up));
//$nua=$_POST['nuaccount'];
$np=md5($_POST['npass']);
$cnp=md5($_POST['ncpass']);
//$so=$_POST['username'];
if($np!=$cnp)
{
//echo '<script type="text/javascript">alert("the password  is not confirmed!");window.location=\'custchangepass.php\';</script>';
exit();
}
else
{
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$sq = "select * from user where username='$uac'";
$result = mysql_query($sq,$con);
$row = mysql_fetch_array($result);  
if(($uac===$row['username'])&&($up==$row['password'])&&($np==$cnp))
{
$sql = "UPDATE  user SET password='$np' WHERE username='$uac'";
if(!mysql_query($sql,$con))
{
die('Error:'.mysql_error());
}
}
mysql_close($con);
echo '<script type="text/javascript">alert("User Name and password changed successfuly!");window.location=\'custchangepass.php\';</script>';
exit();
}
?>
</body>
</html>
