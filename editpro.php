<?php
            //session_start();
          // if(!isset($_SESSION['username']))
		 //  { 
		  // header("location:bayisa.php");
		  // }
		  // else
		  // {
		   ?><html>
<head>
<link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" />
<title>
</title>
</head>
<body id="contianer">
<div id="bod">
<?php
		include "managerheader.php";
		?>
				<div id="leftsh">
<?php
	include "managerlift.php";
		?>
<div id="spaceesh">
<div id="aformsh">
<h3>Display Customer Information :</h3>
<form action="regupdatepro.php" method="post">
<table  border="1">
<tr bgcolor="#85A157"><th>customer_ID:</th><th>F_Name</th><th>M_Name</th><th>Address</th><th>Phone_no</th><th>Email</th><th>Gender</th><th>Photo</th><th>Delete</th><th>Print</th></tr>
<?php
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$q = "select * from customers";
$r=mysql_query($q,$con);
 while($row = mysql_fetch_array($r))
{
$Id=$row['Customer_ID'];
$fname=$row['Firstname'];
$mname=$row['Middlename'];
$lname=$row['Lastname'];
$add=$row['Address'];
$pn=$row['Phone_no'];
$email=$row['Email'];
$gender=$row['Gender'];
$ph=$row['Photo'];
?>
<tr bgcolor="#BADFE8" ><td><strong><?php echo $Id;?></strong></td><td><strong><?php echo $fname;?></strong></td><td><strong><?php echo $mname;?></strong></td>
<td><strong>
<?php echo $add;?></strong></td><td><strong><?php echo $pn;?></strong></td><td><strong><?php echo $email;?></strong></td><td><strong><?php echo $gender;?></strong></td>
<td><strong> <img src="image/<?php echo $row['Photo'];?>" style="height: 45px; width: 60px;"/></strong></td>
<td><strong><a href="redeletestudent.php?Customer_ID=<?php echo $Id;?>">
Delete</a></strong></strong><td><img src="image/printer.jpg""width="50" height="50"onClick="javascript:window.print();"</tr>
                    <?php
}
?>
</table>
<h2 align="right"><a href="export-csv/export.php">DOWNLOAD</a></h2>
<h1 align="center">There are <?php
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$UserName = $_SESSION['username'];
$result = mysql_query("SELECT * FROM customers where username='$UserName'");
	$numberOfRows = MYSQL_NUMROWS($result);	 
				if ($numberOfRows > 0 )
				  echo '<font size="6" color="#FF0000" bgcolor="#003366">' . $numberOfRows .'</font>' ;
				else
    			 echo " ";	
				?> Customer!</h1>
<!--<input type="button" onClick="window.location.href='export-csv/export.php' " value="DOWNLOAD" style="background-color:#FF0000"/>-->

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
