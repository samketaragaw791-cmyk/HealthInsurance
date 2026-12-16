<?php
$name=$_POST['Name'];
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$q="delete from comment where Name='$name'";
mysql_query($q);
?>