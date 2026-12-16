<?php

$get_id=$_GET['ID'];
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$logout_query=mysql_query("select * from comment_delete where comm_id='$get_id'");
$row=mysql_fetch_array($logout_query);
$id=$row['comm_id'];
$fn=$row['name'];
$mn=$row['email'];
$ad=$row['content'];
$ph=$row['date'];
 $sql="INSERT INTO comment(con_ID,name,email,Content,date) 
 VALUES ('$id','$fn','$mn','$ad','$ph')";
 $get_id=$_GET['ID'];
$sql1="delete from comment_delete where comm_id='$get_id'";$ae1=mysql_query($sql1);
 $ae=mysql_query($sql);
if ($ae)
  {
Print '<script>alert("data restored successfully!!!");</script>'; // Prompts the user
		Print '<script>window.location.assign("commentbackup.php");</script>'; // redirects to register.php
	
  }
else
{
	echo mysql_error().'<script>window.location.assign("commentbackup.php");</script>';
}
		?>