<?php
	include("connection.php");
	//Start session
	session_start();
	//Unset the variables stored in session
	session_destroy();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" />
<!--<link href="css/stylesheet.css" rel="stylesheet" type="text/css" media="screen" />
<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />-->
</head>
<body id="contianer">
<div id="bod">
<div>
<?php
		include "yheader.php";
		?>
</div>
<div id="left">
<?php
		//include "yleft.php";
		?>	
</div>
<form id="form1" name="login" method="POST" action="forgotpass.php" onsubmit="return validateForm()">
<center>
<table style="border:1px solid #3366CC;border-radius:5px " width="700px"height="500">
<tr>
<td valign="top" style="border:1px solid #3366CC;border-radius:5px ">

<?php
 if(isset($_POST['forget']))
  {
   //$firstname=$_POST['fname'];
   //$lname=$_POST['lname'];
    //$username=$_POST['username'];
	$email=$_POST['em'];
   $sql="SELECT * FROM user where email='$email';"; 
   $result_set=mysql_query($sql,$conn);
   if(!$result_set)
   {
   die("Query faill".mysql_error());
   }
if(mysql_num_rows($result_set)>0)
{

//$num=mysql_num_rows($result_set);
while($row=mysql_fetch_array($result_set))
{
$username=$row[2];
$password=$row['password'];
echo"<p class='success'>"."Hi"."&nbsp; &nbsp;".$username."&nbsp; &nbsp;"."your password is:".$password."</p>";
echo'<meta content="10;log.php" http-equiv="refresh" />';

}}
else
{
echo"<p class='wrong'>&nbsp;&nbsp;Incorrect Input</p>";
echo'<meta content="10;forgotpass.php" http-equiv="refresh" />';
}
}
mysql_close($conn);
?>
 <br><br>
 email:<input type="text" name="em" required x-moz-errormessage="Enter Your First name" >
<input type="submit" name="forget" value="Submit" />&nbsp;&nbsp;<input type="reset" value="Clear" />
  </form>	
</td>
</tr>
</div>
<!--<tr>
<td align="center" height="30px" style="border:1px solid #3366CC; background-color:black" colspan="2">
<font color="white" face="arial" size="2px">HOMA&copy;&nbsp;2018&nbsp;Copy Right Reserved</font></td>
</tr>-->
</table>
</center>
<div>
<?php
		include "yfoot.php";
		?>
		</div>
</div>
</div>

</body>
</html>
