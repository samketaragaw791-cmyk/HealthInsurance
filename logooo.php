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
<title>የኢትዮጵያ ጤና መድን ድርጅት </title>
<link href="good.css" rel="stylesheet" type="text/css" />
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
<img src="iterfaceimage/sffff.jpg" width="514" height="500"/>
</div>
<img src="iterfaceimage/wel8.gif" width="514" height="207"/>
</div>
<td id="t"width="400px" height="450px" valign="top">
<form action="logooo.php" method="post">
<div id="righ" >
  <div class="container">
    <p><label for="uname"><b>Username</b></label>
    <input type="text" placeholder="Enter Username" name="uname" required><br></p>

   <p> <label for="psw"><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="psw" required><br></p>
        
 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
 <button type="submit"name="Submit" style="background-color:#a2dfd4">Login</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
 <button type="cancel"style="background-color:#a2dfd4">Cancel</button><br>
  </div>
<!--
  <div class="container" style="background-color:#a2dfd4">
    <button type="button" class="cancelbtn">Cancel</button>
    <span class="psw">Forgot <a href="#">password?</a></span>
  </div>-->
</form>
</td>
<td id="td"width="60px" height="30%"valign="top"></td>
</tr>
</table>
<?php
 if(isset($_POST['Submit']))
 {
   $user =$_POST['uname'];
   $password=md5($_POST['psw']);
   // $role=$_POST['role'];
    //$password=md5($_POST['psw']);
// $passde=base64_encode($password);
$query = "SELECT * FROM user WHERE username = '$user' AND password = '$password';";
	$result=mysql_query($query);
	if(!$result){
		die("Login Failed".mysql_error());
	}
	$rowCheck = mysql_num_rows($result);
	$row=mysql_fetch_array($result);
	//if($row['level']==1){ 
			$role=$row['Role'];	
			if($row['status']=='De-Active'){
				echo '<p style="color: red; text-align: center">your account has de-activat by system Admin!</p>';
			}
			else{
		if($role=='Administrator')
		{
			$_SESSION['validuser']=$user;
		 echo "<script>window.location='Adminpage.php';</script>";
			
		}
		else if ($role=='Customer')
		{
			$_SESSION['validuser']=$user;
		 echo "<script>window.location='Registerarpage.php';</script>";
			
		} 
		else if ($role=='Manager')
		{
			$_SESSION['validuser']=$user;
		 echo "<script>window.location='Managerpage.php';</script>";
			
		}
		else if ($role=='Hospital Card Officer')
		{
			$_SESSION['validuser']=$user;
		 echo "<script>window.location='HCOpage.php';</script>";
			
		} 
		else if ($role=='Hospital HI Officer')
		{
			$_SESSION['validuser']=$user;
		 echo "<script>window.location='hospitalHIO.php';</script>";
			
		} 
		else {
		 echo ("Incorrect username and password!".mysql_error());
	// echo'<meta content="2;Amharic hompage.php" http-equiv="refresh"/>';

 
			
		}
			}
   } 

?>
</body>
</html>