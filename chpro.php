<?php
session_start();
            if(isset($_SESSION['validuser']))
 {
  $username=$_SESSION['validuser'];
 } else {
  $username="";}
		   ?>

<?php
		include "usrheader.php";
		?>
<form action="adminrespdelproc.php" method="post">



<div class="container">
  <h2>User of the System</h2>
  <table class="table table-bordered">
    <thead>
      <tr ><th>Customer_ID</th>
<th>username</th>
<th>Firstname</th>
<th>Middlename</th>
<th>Lastname</th>
<th>phone_no</th>
<th>Gender</th>
<th>Email</th>
<th>Photo</th>
<th>edit</th>
</tr>
    </thead>


<?php
$con = mysql_connect("localhost","root","") or die(mysql_error());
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
<td><strong><a href="Editpfofile.php?ID=<?php echo $id;?>"><img src="iterfaceimage/update-icon.png" width="40" height="35"/></a>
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
		include "usrfooter.php";
		?>
</div>

</body>
</html>
<?php
//}
?>