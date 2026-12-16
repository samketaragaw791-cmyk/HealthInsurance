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
	<li><a href="AdminPage.php">Home</a></li>
			<!--<li><a href="#">MANAGE GRADUATE INFORMATION</a>
				<ul>
			<li> <a href="InsertAndupdate.php">INSERT GRADUATE INFORMATION<br></a></li>
	<li><a href="adminUpdate.php">DISPLAY GRADUATED INFORMATION<br></li></a>
				<li><a href="adminsearchrepdel.php">DISPLAY REPORT GENERATED<br></a></li>
			</ul>
			</li>-->&nbsp;&nbsp;
				<li><a href="#">Manage User Account</a>&nbsp;&nbsp;
						<ul>
						<li> <a href="createaccount.php">Create Account<br></a></li>
				</ul>
				</li>
								<ul>
				<li> <a href="#admindeletecompany.php">Activate<br></a></li>
				<li> <a href="#admindisplayemploye.php">Deactivate<br></a></li>
				<!--<li> <a href="admindeleteapprovedreq.php">APPROVES REQUEST<br></a></li>
				<li> <a href="admindeleteverifiedreq.php">VERIFIED EMPLOYE INFORMATION<br></a></li>-->
				</ul></li>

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
							   </span>
							   </li>
							 
<li><img src="image/setting.jpg" width="30px">
							   <ul>	
							   <li> <a href="adminchange.php">Change password<br></a></li>	
	</li><li><a href="logout.php">Logout</font></a></li></ul>  
 </hgroup>
</header>