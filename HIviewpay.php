<?php
            if(isset($_SESSION['validuser']))
 {
  $username=$_SESSION['validuser'];
 } else {
  $username="";}
		   ?>
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" />
<title>
manager
</title>
</head>
<body id="contianer">
<div id="bod">
<?php
include "hospitahio header.php";
		?>
				<div id="leftsh">
<?php
		include "hopitalHIOleft.php";
		?>
<div id="spacee">
<div id="aformsh">
<form action="#adminrespdelproc.php" method="post">
<table border="1"><tr><td>
<tr bgcolor="#85A157">
<th>Account Number</th>
<th>payment_Status</th>
</tr>
<?php
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$q = "select * from organization where status='paid'";
$r=mysql_query($q,$con);
 while($row = mysql_fetch_array($r))
{
                          $fname=$row['bookNumber'];						                          
						     $stat=$row['status'];
?>
<tr bgcolor="#BADFE8" >
<td><strong><?php echo $fname;?></strong></td>
<td><strong><?php echo $stat;?></strong></td>

<?php //echo $stat;?></tr>
                   <?php
}
?>
</table>
</div>
</form>
</div>
	</div>
<?php
		include "yfoot.php";
		?>
</div>

</body>
</html>
<?php
//}
?>