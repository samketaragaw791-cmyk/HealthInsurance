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
		include "yleft.php";
		?>	
</div>

<form id="form1" name="login" method="POST" action="forget.php" onsubmit="return validateForm()">
<center>
<tr>
<td valign="top" style="border:1px solid #3366CC;border-radius:5px ">
	  <?php
 if(isset($_POST['change_password']))
  {  
    $email=$_POST['kk'];
	 $username=$_POST['username'];
	$password=mysql_real_escape_string($_POST['password']); 
    $new_password=md5($password);
	 $confpass=$_POST['gg'];
 	$con=mysql_connect("localhost","root","");
mysql_select_db("gcvs_db_success",$con);
$result=mysql_query("select * from user where username='$username' AND 
email='$email'");
$row=mysql_fetch_array($result);
$username1=$row['username'];
$email1=$row['email'];
if(($username==$username1)&& ($email==$email1))
 {
        $updateqry = mysql_query("Update user set password ='$new_password' where 
		username='$username1' AND email ='$email1'") or die(mysql_error());
        if($updateqry > 0){
       	echo '<script language="javascript">';
    echo 'alert("Your password successfully recovered you may login now!"); location.href="log.php"';
    echo '</script>';
		}
		else
		{		
	echo '<script language="javascript">';
    echo 'alert("Wrong input ! please try once unless contact to system admin"); location.href="forget.php"';
    echo '</script>';	
		}
    }
  }
?>
<table bgcolor="#F0F8FF"  style="border:1px solid #336699;width:820px;height:400px;border-radius:15px;box-shadow:1px 10px 10px green" align="center"><tr><td>	
			<h1><center>Forgot password</center></h1>  
	   <td></td>	  <tr><td style="text-align: center;font-size: 20px"> User  name: </td><td><input type="text" name="username" required x-moz-errormessage="Enter Your username"  onDrag="return false" onDrop="return false"  size="20px;"> </td></tr>
	  <td></td>	  <tr><td style="text-align: center;font-size: 20px"> Email: </td><td><input type="text" name="kk" required x-moz-errormessage="Enter Your email"  onDrag="return false" onDrop="return false"  size="20px;"> </td></tr>	  
	  <tr><td style="text-align: center;font-size: 20px"> New password: </td><td><input type="password" name="password" required x-moz-errormessage="Enter Your new password" onDrag="return false" onDrop="return false" size="20px;"> </td></tr>
     <tr><td style="text-align: center;font-size: 20px"> Confirm password:</td><td ><input type="password" name="gg" required x-moz-errormessage="Enter Your new retiry new  password"  onDrag="return false" onDrop="return false"  size="20px;"> </td>
	  </tr>      
       <tr>  <td style="text-align: center;font-size: 40px"> </td>      
                <td style="color:black;font-size: 20px;"><input type="submit" name="change_password" value="Change Password"  align="center"/> </td>
				
</td><tr><td><input type="reset"  value="resent" align="center" /></td><td></td></tr>        
		 </tr>
		 </table>
  </form>
		</td>
</tr>
</table>
</center>
<div id="cent">
<img src="iterfaceimage/wel8.gif" width="820" height="310"/>
</div>
		<?php
    include "yfoot.php"	;
	?> 
	</div>  
</body>
</html>