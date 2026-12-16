<?php 
 session_start(); 
include('connection.php'); 

 if(isset($_SESSION['validuser']))
 {
  $username=$_SESSION['validuser'];
 } 
 
 ?>
<html>
<head>
<link href="good.css" rel="stylesheet" type="text/css" />
<style>
body {
margin-left:120px;
}
nav {
width: 1000px; 
height: 1px; 
margin: 0px;
}
</style>
<script language="javascript">
 function checkForm(form1)
    {
	if(form1.username.value == "") {
      alert("Error: Username cannot be blank!");
      form1.username.focus();
      return false;
    }
	if(form1.password.value == "") {
      alert("Error: password cannot be blank!");
      form1.password.focus();
      return false;
    }
   
	  }
    </script>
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
<div id="cent">
<div id="img">
<img src="iterfaceimage/imlog.jpg" width="514" height="500"/>
</div>
<img src="iterfaceimage/wel8.gif" width="514" height="207"/>
</div>
<div id="righ" >
<td width="600px" hight="60%" valign="top" background="images/49.jpg">
<div class="container">


<form name="forma" method="POST" id ="form" align="center">
<table border=0 cellpadding=5px cellspacing=5px width=290px height=300px bgcolor="#FFCCFF" align="center">
  <tr><td align="center" bgcolor="#FFCCCC">LOGIN HERE</td></tr>
  <tr><td>USER NAME:
<span id="sprytextfield1">
              <label> <input type="text"  name="username" class="user_name_hover" id="span9001" placeholder="User Name" size="30" ></label><span class="textfieldRequiredMsg"><br/></span></span></td></tr><br>
<tr><td>PASSWORD:</td></tr><br>
<tr><td><span id="sprytextfield2">
              <label> <input type="password"  name="password" class="user_name_hover" id="span9001" placeholder="Password" size="30" >     </label><span class="textfieldRequiredMsg"><br/></span></span></td></tr>
 <tr><td> </td></tr>
<tr><td> </td></tr>
<tr><td> </td></tr>
 <tr><td> </td></tr>
 <tr>
<td><input type="submit" name="login" value="LOGIN" class="btn btn-primary" name="gsub"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" value="CLEAR" class="btn btn-primary" name="gsub""/></td>
</tr>
<tr>
<td bgcolor="#bb9955">&nbsp;&nbsp;
</td>
</tr>
<tr><td><a href="forgotpass.php">Forgot Password</a></td></tr>
</table>
</form>

</div>
</td>
   <?php
 //include('connection.php'); 
 if(isset($_POST['login']))
 {
   $user =$_POST['username'];
   $password=($_POST['password']);
  
$query1 = "SELECT * FROM user WHERE username = '$user' AND password = '$password';";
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
			 if($status==="De-Active"){
echo "your account has been deacteveted please contact your Administrator";
}	
		 else{
		 echo "<script>window.location='Managerpage.php';</script>";	
}		 
		}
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
		
		}
		//if($status==="De-Active"){
//echo "your account has been deacteveted please contact your Administrator";
//}	
   } 

mysql_close($conn);
?>

<td width="150px" valign="top" bgcolor="#808080"></br>
</td>
</tr>
</div>
<?php
include "yfoot.php";
?>
</div>
</body>
</html>
