<?php 
//include("connection.php");  
 //session_start();
 if(isset($_SESSION['validuser']))
 {
  $username=$_SESSION['validuser'];
 } else {
  $username="";
  }
 ?>
<html>
<head>
<link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" />
</head>
<body id="contianer">
<div id="bod">
<?php
		include "managerheaderx.php";
		?>
				<div id="left">
<?php
	include "managerliftx.php";
		?>
		</div>
<div id="spacee">
<div id="aformsh">
<h3>Display Backup Customer Information :</h3>
<form action="customerbackup.php" method="post">

<center>
<table border="1"><tr><td>
<tr bgcolor=""><th>የቅሬታው መለያ</th> <th>ስም</th> <th>ኢሜል</th> <th>የቅሬታው መልዕክት</th> <th>ቀን</th><th>መመለስ</th></tr>
<?php
//include('connection.php');

	// get results from database
	$q = "select * from comment_delete";
$r=mysql_query($q);
 while($row = mysql_fetch_array($r))
{
$fn=$row['comm_id'];
$mn=$row['name'];
$tran=$row['email'];
$tran1=$row['content'];
$tran2=$row['date'];
?>
<tr bgcolor="" ></td>
<td><strong><?php echo $fn;?></strong></td>
<td><strong><?php echo $mn;?></strong></td>
<td><strong><?php echo $tran;?></strong></td>
<td><strong><?php echo $tran1;?></strong></td><td><strong><?php echo $tran2;?></strong></td>
<td><strong><a href="commentrestore.php?ID=<?php echo $fn;?>"onclick="return confirm('Are You Want to Restore the file?')">
<img src="image/detaill.jpg" width="30" height="50"/></a></strong></td>
</tr>
                    <?php
}
?>
</table>
</center>
</form>
</td>
</tr>
</div>
</div>
 <?php
 include "yfootx.php";
 ?>
 
</div>
</body>
</html>
