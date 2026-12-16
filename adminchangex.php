<html>
<head>
<title>OHIIMS</title>
</head>
<body>
<?php 
$uac=$_POST['uaccount'];
$up=$_POST['pass'];
//$nua=$_POST['nuaccount'];
$np=$_POST['npass'];
$cnp=$_POST['ncpass'];
//$so=$_POST['username'];
if($np!=$cnp)
{
echo '<script type="text/javascript">alert("the password  is not confirmed!");window.location=\'manchangex.php\';</script>';
exit();
}
else
{
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$sq = "select * from auser where username='$uac'";
$result = mysql_query($sq,$con);
$row = mysql_fetch_array($result);  
if(($uac===$row['username'])&&($up==$row['password'])&&($np==$cnp))
{
$sql = "UPDATE  auser SET password='$np' WHERE username='$uac'";
if(!mysql_query($sql,$con))
{
die('Error:'.mysql_error());
}
}
mysql_close($con);
echo '<script type="text/javascript">alert("User Name and password changed successfuly!");window.location=\'manchangex.php\';</script>';
exit();
}
?>
</body>
</html>
