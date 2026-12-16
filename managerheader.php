<?php 
include("connection.php");  
//include("session.php");
 session_start();
 if(isset($_SESSION['validuser']))
 {
  $username=$_SESSION['validuser'];
 } else {
  $username="";}
 /* $noid=$row['Notify_id'];
$sid=$row['sender_id'];
$rid=$row['reciver_id'];
$mid=$row['content'];
$stid=$row['status'];*/
 ?>
<div id="mheader">
<LINK REL="SHORTCUT ICON" HREF="image/agency.jpg" />
<img src="iterfaceimage/age.png" width="1000" height="120" alt="logo image">
</div>
<header>
        <hgroup>
		<div>
	<ul id="nav">
	<li><a href="managerPage.php">Home</a></li>
			<li><a href="#">View</a>
				<ul>
	<li> <a href="regupdate.php">Customer Info<br></a></li>
	<!--<li><a href="commetview.php">view complaint<br></li></a>-->
	    <li><a href="commetview.php"> Complain</a></li>
	<li><a href="managerviewpay.php">payment</a></li>
			</ul>
			</li>				
    <li><a href="managerpay.php">Payment</a></li>
		<!--	<li><a href="#sendmessearch.php"> <img src="image/message.png" height="50" width="50"> </div></a>			
			</li>	-->
			<li><a href="#">Send</a>
				<ul>
				<li><a href="mess1.php"> Notification</a></li></ul></li>
				<li><a href="#">Backup</a>
				<ul>
				<li><a href="customerbackup.php"> Customer</a></li>
				<li><a href="commentbackup.php"> Complain</a></li>
				</ul></li>
			<li><a href="viewnotiman.php">
	<div style="position:absolute; left:25%; top:10%;"> <img src="image/note.png" image="color:white;" height="30" width="30"> </div>
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<div style="position:absolute; left:35%; top:12%;">    </div>
	<div style="position:absolute; left:35%; top:30%;">	</a>	</div>
			</li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
           <?php
$r=$_SESSION['validuser'];
$logout_query=mysql_query("select * from user where username='$r'");
$row=mysql_fetch_array($logout_query);
 $pic=$row["Photo"];
		  //echo $row['user_name'];
?>
			<li>
			  <img alt="" style="width:30px;" class="img-circle" src="image//<?php echo $pic;?>" />
                               <span class="username username-hide-on-mobile"> <?php echo $row['username']//." ".$row['m_name']; ?>
							   </span>
							   </li>
		  <li><img src="image/setting.jpg" width="30px">
							   <ul>	
							   <li> <a href="admindisplayuser.php">Display Account<br></a></li>
							   <li> <a href="manchange.php">Change Password<br></a></li>
		</li><li><a href="logout.php">Logout</font></a></li></ul>
		    </ul>
			
 </hgroup>
</header>
		
				
				
				
				
				
				
				
