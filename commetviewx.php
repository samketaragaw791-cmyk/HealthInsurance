<?php
           // session_start();
           //if(!isset($_SESSION['username']))
		  // { 
		   //header("location:bayisa.php");
		  // }
		   //else
		   //{
		   ?>
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" />
<title> 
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
		
<div id="spacee">
<div id="aformsh">
<h3></h3>
<form action="#" method="post">
<table border="1"><tr><td>
<tr bgcolor="#85A157">
<th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;የቅሬታ መገለጫ</th><th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ስም</th>
<th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ኢሜል</th>
<th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;መልዕክት</th>
<th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ቀን</th>
<th>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;አጥፋ</th></tr>
<?php
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$q = "select * from comment";
$r=mysql_query($q,$con);
 while($row = mysql_fetch_array($r))
{
$id=$row['con_ID'];
$name=$row['name'];
$email=$row['email'];
$msg=$row['Content'];
$da=$row['date'];
?>
<tr bgcolor="#BADFE8" >
<td><strong><?php echo $id;?></strong></td><td><strong><?php echo $name;?></strong></td><td><strong>
<?php echo $email;?></strong></td><td><strong><?php echo $msg;?></strong></td><td><strong><?php echo $da;?></strong></td><td><strong><a href="commentdelete.php?Com_ID=<?php echo $id;?>">
<img src="iterfaceimage/delete-icon.jpg" width="50" height="30"/></a></strong></strong></td></tr>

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