<?php 
session_start();
		//require("utility.php");			
if($_SESSION['validuser'])
{ 
if(isset($_POST['sacc'] ))
{
$uac=$_POST['uaccount'];
$old_password1=($_POST['pass']);
$old_password1=trim(base64_decode($old_password1));
$new_password=md5($_POST['npass']);
 $repeat_new_password=md5($_POST['ncpass']);
if($_SESSION['Passs'] == $old_password)
{
if($new_password == $repeat_new_password)
{
echo 'true';
$con=mysql_connect("localhost","root","");
mysql_select_db("gcvs_db_success",$con);
 $aa=$_SESSION['validuser'];
$getpro="UPDATE user SET password='$new_password' WHERE username='$uac'";
$run_cats=mysql_query($getpro) or die(mysql_error());
if($run_cats)
{
echo "<script>Alert.render('PASSWORD CHANGED SUCCESSFULLY ')</script>";
echo "<script>setInterval(function(){window.location='customerPage.php' });</script>";  
}
 }
else
{
echo "<script>Alert.render('NEW PASSWORD DOESNOT MATCH')</script>";
 //echo "<script>setInterval(function(){window.location='changepass.php' });</script>"; 
}
}
else
{ echo "<script>Alert.render('YOUR OLD PASSWORD IS NOT CORRECT')</script>";
echo "<script>setInterval(function(){window.location='custchangepassx.php' });</script>";  
}
}
else
{                     				
}
//echo 'ccccc';
						 }
 else{
echo "<script>Alert.render('PASSWORD CHANGED SUCCESSFULLY ')</script>";                       	 
  header("location:custchangepassx.php");}					
?>
      
	  