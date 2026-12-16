<?php

$get_id=$_GET['ID'];
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$logout_query=mysql_query("select * from customer_delete where customer_id='$get_id'");
$row=mysql_fetch_array($logout_query);
$id=$row['customer_id'];
$fn=$row['firstname'];
$mn=$row['middlename'];
$ad=$row['address'];
$ph=$row['phone_no'];
$em=$row['email'];
$ge=$row['gender'];
$ye=$row['photo'];
 $sql="INSERT INTO customers(Customer_ID,Firstname,Middlename,Address,Phone_no,Email,Gender,Photo) 
 VALUES ('$id','$fn','$mn','$ad','$ph','$em','$ge',$ye)";
 $get_id=$_GET['ID'];
$sql1="delete from customer_delete where customer_id='$get_id'";$ae1=mysql_query($sql1);
 $ae=mysql_query($sql);
if ($ae)
  {
Print '<script>alert("data restored successfully!!!");</script>'; // Prompts the user
		Print '<script>window.location.assign("customerbackup.php");</script>'; // redirects to register.php
	
  }
else
{
	echo mysql_error().'<script>window.location.assign("customerbackup.php");</script>';
}
		?>