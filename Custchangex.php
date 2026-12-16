<html>
<head>
<title>OHIIMS</title>
</head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<body>
<?php 
$uac=$_POST['uaccount'];
$up=($_POST['pass']);
$np=md5($_POST['npass']);
$cnp=md5($_POST['ncpass']);
if($np!=$cnp)
{
echo '<script type="text/javascript">alert("the password  is not confirmed!");window.location=\'custchangx.php\';</script>';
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
echo '<script type="text/javascript">alert("በትክክል ተቀይሯል!");window.location=\'custchangx.php\';</script>';
exit();
}
?>
</body>
</html>
