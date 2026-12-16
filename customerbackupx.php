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
<h3>የደንበኞች ባክአፕ :</h3>
<form action="customerbackup.php" method="post">

<center>
<table border="1"><tr><td>
<tr bgcolor=""><th>መለያ ቁጥር</th> <th>ስም</th> <th>የአባት ስም</th> <th>አድራሻ</th> <th>ስልክ ቁጥር</th><th>ኢሜል</th><th>ፆታ</th><th>ፍቶ ግራፍ</th><th>መመለስ</th></tr>
<?php
//include('connection.php');

	// get results from database
	$q = "select * from customer_delete";
$r=mysql_query($q);
 while($row = mysql_fetch_array($r))
{
$fn=$row['customer_id'];
$mn=$row['firstname'];
$ln=$row['middlename'];
$cg=$row['address'];
$yog=$row['phone_no'];
$tran=$row['email'];
$tran1=$row['gender'];
$tran2=$row['photo'];
?>
<tr bgcolor="" ></td>
<td><strong><?php echo $fn;?></strong></td>
<td><strong><?php echo $mn;?></strong></td>
<td><strong><?php echo $ln;?></strong></td><td><strong><?php echo $cg;?></strong></td>
<td><strong><?php echo $yog;?></strong></td><td><strong><?php echo $tran;?></strong></td>
<td><strong><?php echo $tran1;?></strong></td><td><strong> <img src="image/<?php echo $row['photo'];?>" style="height: 45px; width: 60px;"/></strong></td>
<td><strong><a href="customerrestor.php?ID=<?php echo $fn;?>"onclick="return confirm('Are You Want to Restore the file?')">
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
