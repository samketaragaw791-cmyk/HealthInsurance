<html>
<head>
<title>OHIIMS</title>
</head>
<body>
<?php 
//$uac=$_POST['uaccount'];
$up=$_POST['pass'];
$nua=$_POST['nuaccount'];
$np=$_POST['npass'];
$cnp=$_POST['ncpass'];
$so=$_POST['uaccount'];
if($np!=$cnp)
{
echo '<script type="text/javascript">alert("the password  is not confirmed!");window.location=\'custchangepass.php\';</script>';
exit();
}
else
{
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database"); 
if(mysqli_connect_errno())
  {
    echo('could not connect to database :'. mysqli_connect_errno());
  }
  $ncpass=$_POST['cnp'];
  $npass=$_POST['np'];

    if ($ncpass=="")
    {
      echo "please enter current password";
    }
else
{
$sql="update customer_reg set Password='$npass'  WHERE UserName='$UserName'";
        if(!mysqli_query($con,$sql))
        {
          die('ERROR:'. mysqli_error($con));
        }
 echo "
$sq = "select * from user where username='".$so."'";
$result = mysql_query($sq,$con);
$row = mysql_fetch_array($result);  
if(($so===$row['username'])&&($up==$row['password'])&&($np==$cnp))
{
$sql = "UPDATE  user SET username='$nua' where password='$np'";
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
