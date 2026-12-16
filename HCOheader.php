<?php 
include("connection.php");  
//include("session.php");
 session_start();
 if(isset($_SESSION['validuser']))
 {
  $username=$_SESSION['validuser'];
 } else {
  $username="";}
 ?>
<div id="mheader">
<img src="iterfaceimage/age.png" width="1000" height="120" alt="logo image">
</div>
<header>
        <hgroup>
		<div>
	<ul id="nav">
	<li><a href="HCOPage.php">Home</a></li>
			<li><a href="verifycustomerInfo.php">Verify Customer Info</a></li>				
    <?php
$r=$_SESSION['validuser'];
$logout_query=mysql_query("select * from user where username='$r'");
$row=mysql_fetch_array($logout_query);
 $pic=$row["Photo"];
		  //echo $row['user_name'];
?>
			<li>
			  <img alt="" style="width:40px;" class="img-circle" src="image//<?php echo $pic;?>" />
                               <span class="username username-hide-on-mobile"> <?php echo $row['username']//." ".$row['m_name']; ?>
							   </span>
							  </li>
							  <li><img src="image/setting.jpg" width="30px">
							   <ul>	
							   <li> <a href="HCOchange.php">Change Password<br></a></li>
		</li><li><a href="logout.php">Logout</font></a></li></ul>&nbsp;&nbsp;</ul></div>
 </hgroup>
</header>