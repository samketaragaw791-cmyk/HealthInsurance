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
<img src="iterfaceimage/age.png" width="1000" height="120" alt="logo image">
</div>
<header>
        <hgroup>
		<div>
	<ul id="nav">
	<li><a href="customerpage.php">ዋና ገጽ</a></li>			  	
      <li><a href="commentx.php?con2=">ቅሬታ</a></li>	
				<li><a href="paymentpagex.php">ክፍያ</a></li>
			 <li class='has-sub'><a href='#'><span>
			 <li><a href="xx.php">
<div style="position:absolute; left:25%; top:10%;"> <img src="image/note.png" image="color:white;" height="30" width="30"> </div>
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<div style="position:absolute; left:35%; top:12%;">    </div>
	<div style="position:absolute; left:35%; top:30%;">	</a>	</div>
			</li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
           <?php
$r=$_SESSION['validuser'];
$logout_query=mysql_query("select * from customers where username='$r'");
$row=mysql_fetch_array($logout_query);
 $pic=$row["Photo"];
		  //echo $row['user_name'];
?>
			<li>
			  <img alt="" style="width:25px;" class="img-circle" src="image//<?php echo $pic;?>" />
                               <span class="username username-hide-on-mobile"> <?php echo $row['Firstname']//." ".$row['m_name']; ?>
							   </span>
							   </span></li>
				 <li><img src="image/setting.jpg" width="30px">
							   <ul>	
				 <li><a href="chprox.php">መገለጫ ይቀይሩ </a></li>
				  <li><a href="Change_profilex.php">መገለጫ ፎቶ ይቀይሩ</a></li>
	  <li class='last'><li><a href="custchangepassx.php">የይለፍ ቃል ይቀይሩ</a></li></li>
	 		
		</li><li><a href="logoutx.php">ዉጣ</font></a></li></ul>	
<!--<p align="center">			
<?php //echo $row['Firstname'] ;?>
<!--echo '<img src="../Image/man.PNG" width="50" height="50">';
 <img src="image/<?php //echo $row['Photo'];?>" style="height: 45px; width: 60px;"/>
 <li><a href="logout.php">Logout</font></a></li></p>-->
		   
			</div>
			
 </hgroup>
</header>

			
				
				
				
				
