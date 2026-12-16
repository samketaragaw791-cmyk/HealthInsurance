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
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<LINK REL="SHORTCUT ICON" HREF="image/agency.jpg" />
<img src="iterfaceimage/age.png" width="1000" height="120" alt="logo image">
</div>
<header>
        <hgroup>
		<div>
	<ul id="nav">
	<li><a href="managerPagex.php">ዋና ገጽ</a></li>
			<li><a href="#">ማየት</a>
				<ul>
	<li> <a href="regupdatex.php">የደንበኞች ሁኔታ<br></a></li>
	<!--<li><a href="commetview.php">view complaint<br></li></a>-->
	    <li><a href="commetviewx.php"> ቅሬታ</a></li>
	<li><a href="managerviewpayxx.php">ክፍያ</a></li>
			</ul>
			</li>				
    <li><a href="managerpayx.php">ክፍያ</a></li>
		<!--	<li><a href="#sendmessearch.php"> <img src="image/message.png" height="50" width="50"> </div></a>			
			</li>	-->
			<li><a href="#">መላክ</a>
				<ul>
				<li><a href="mess1x.php"> አዲስ ነገር</a></li></ul></li>
				<li><a href="#">ባክ አፕ</a>
				<ul>
				<li><a href="customerbackupx.php">ደንበኛ</a></li>
				<li><a href="commentbackupx.php"> ቅሬታ</a></li>
				</ul></li>
			<li><a href="viewnotimanx.php">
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
							   <li> <a href="admindisplayuserx.php">ተጠቃሚወችን ማየት<br></a></li>
							   <li> <a href="manchangex.php">የይለፍ ቃል ይቀይሩ<br></a></li>
		</li><li><a href="logoutx.php">ዉጣ</font></a></li></ul>
		    </ul>
			
 </hgroup>
</header>
		
				
				
				
				
				
				
				
