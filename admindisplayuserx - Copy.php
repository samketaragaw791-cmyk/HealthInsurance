<?php
           // session_start();
          // if(!isset($_SESSION['username']))
		   //{ 
		   //header("location:bayisa.php");
		   //}
		   //else
		  // {
		   ?>
<html>
<head>
<link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" />
<title>
ManagerPage
</title>
</head>
<body id="contianer">
<div id="bod">
<?php
include "managerheaderx.php";
		?>
				<div id="leftsh">
<?php
		include "managerliftx.php";
		?>
<div id="spaceesh">
<div id="aformsh">
<h3> :</h3>
<form action="adminrespdelproc.php" method="post">
<table border="1"><tr><td>
<tr bgcolor="#85A157"><th>መለያ ቁጥር</th>
<th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;የተጠቃሚ አይነት</th>
<th>የመገልገያ ስም</th>
<th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;የይለፍ ቃል</th>
<th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ኢሜል</th>
<th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ሁኔታ</th>
</tr>
<?php
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$q = "select * from user";
$r=mysql_query($q,$con);
 while($row = mysql_fetch_array($r))
{
$Id=$row['user_id'];
$usertype=$row['User_type'];
$cg=$row['username'];
$q=$row['password'];
$qe=$row['email'];
$stat=$row['status'];
?>
<tr bgcolor="#BADFE8" ><td><strong><?php echo $Id;?></strong></td>
<td><strong><?php echo $usertype;?></strong></td>
<td><strong><?php echo $cg;?></strong></td><td><strong><?php echo $q;?>
</strong></td><td><strong><?php echo $qe;?></strong></td><td><strong>
<a href="status.php?ID=<?php echo $Id;?>"><img src="iterfaceimage/update-icon.png" width="100" height="35"/></a>
<?php echo $stat;?></strong></td></strong></td></tr>
                   <?php
}
?>
</table>
</div>
</form>
</div>
	</div>
<?php
		include "yfootx.php";
		?>
</div>
</div>
</body>
</html>
<?php
//}
?>