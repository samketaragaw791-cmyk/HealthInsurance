<?php
            if(isset($_SESSION['validuser']))
 {
  $username=$_SESSION['validuser'];
 } else {
  $username="";}
		   ?>
<html>
<head>
<link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" />
<title>
Customer page
</title>
</head>
<body id="contianer">
<div id="bod">
<?php
include "custheaderx.php";
		?>
				<div id="leftsh">
<?php
		include "customerleft.php";
		?>
<div id="spacee">
<div id="aformsh">
<h3>User of The System:</h3>
<form action="#adminrespdelproc.php" method="post">
<table border="1"><tr><td>
<tr bgcolor="#85A157"><th>መለያ ቁጥር</th>
<th>መገልገያ ስም</th>
<th>ስም</th>
<th>የአባት ስም</th>
<th>የአያት ስም</th>
<th>ስልክ ቁጥር</th>
<th>ፆታ</th>
<th>ኢሜል</th>
<th>ፎቶ ግራፍ</th>
<th>መቀየር</th>
</tr>
<?php
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$q = "select * from customers where username='$username'";
$r=mysql_query($q,$con);
 while($row = mysql_fetch_array($r))
{
                          $id=$row['Customer_ID'];
                          $uname=$row['username'];
                          $fname=$row['Firstname'];
						  $mname=$row['Middlename'];
                          $lname=$row['Lastname'];                     
                          $pho=$row['Phone_no'];
						  $gender=$row['Gender'];
                          $email=$row['Email'];
						     $photo=$row['Photo'];
?>
<tr bgcolor="#BADFE8" ><td><strong><?php echo $id;?></strong></td><td><strong><?php echo $uname;?></strong></td><td><strong><?php echo $fname;?></strong></td><td><strong><?php echo $mname;?></strong></td><td><strong>
<?php echo $lname;?></strong></td><td><strong><?php echo $pho;?></strong></td><td><strong><?php echo $gender;?></strong></td><td><strong><?php echo $email;?></strong></td><td><strong> <img src="image/<?php echo $row['Photo'];?>" style="height: 45px; width: 60px;"/></strong></td>
<td><strong><a href="Editpfofilex.php?ID=<?php echo $id;?>"><img src="iterfaceimage/update-icon.png" width="50" height="35"/></a>
<?php //echo $stat;?></strong></td></strong></td></tr>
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