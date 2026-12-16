<html>
<head>
<title>Delete customer</title>
</head>
<body>
<?php
$Id=$_GET['Com_ID'];
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
	$sql = "delete from comment where con_ID='$Id'";
	mysql_query ($sql,$con);
	mysql_close ($con);
	echo '<script type="text/javascript">alert("comment File Deleted Succesfully");window.location=\'commetview.php\';</script>';

?>
</body>
</html>
<?php 
//include('connection.php');
//$did=$_GET['Name'];
//$sql = "DELETE FROM comment WHERE con_ID=$did";
//if(!mysql_query($sql,$conn))
//{
//die('Error:'.mysql_error());
//} else {
//	echo '<script type="text/javascript">alert("successfully deleted");window.location=\'commetview.php\';</script>';
//}

//mysql_close($conn);

?>