<?php
  //include('connection.php');
//session_start();
//if(isSet($_SESSION['id']))
	//{
		//$username=$_SESSION['username'];
		//$id=$_SESSION['Customer_ID'];
		//$department=$_SESSION['department'];
		
	//}
?>
<html>
<head>
<link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="css/forms.css">
</head>
<body id="contianer">
<div id="bod">
 <?php
		include "registerarheader.php";
		?>
				<div id="left">
				 <?php
				include "registerarLeft.php";	
				?>
				
				</div>
<div id="spacee">
<div id="aformsh">
			<form name="per_info" enctype="multipart/form-data" method="post">
			<table cellspacing="180" cellpadding="10"><tr><td>
			    <div class="modal-header">
					
					<div class="modal-title">Online Health Insurance Agency Generate ID card</div>
					
				</div>
				
				<div class="modal-body">
	<div class="table-responsive">
		<table class="table table-striped table-hover table-bordered">
			<thead>
				<tr>
					<th>Customer ID</th>
					<th>First Name</th>
					<th>Middle Name</th>
					<th>Last Name</th>
					<th>Action</th>				
				</tr>
			</thead>
			<?php		 
				$sql="select * from customers where username='$username'";
				$run = mysql_query($sql);
				while($row = mysql_fetch_array($run)){
													 $idnum = $row["Customer_ID"];
													 echo '<tr>';
														 echo '<td>'.$idnum.'</td>';
														 echo '<td>'.$row['Firstname'].'</td>';
														 echo '<td>'.$row['Middlename'].'</td>';
														 echo '<td>'.$row['Lastname'].'</td>';
														 echo '<td>'.$row['Customer_ID'].'</td>';
														//  echo '<td>'.now().'td>';
													//	$date2= date('Y-m-d', strtotime('+2 year'));
														 ?>
														 <td class="hidden-phone"> 
<?php echo "<a rel='facebox' href='printidcard.php?ID=".$row['Customer_ID']."'  class='btn btn-success'>
<i class='fa fa-folder-o'></i>Get ID Card</a>";?></td>
													 </tr>
													 <?php
													 }
													 ?>	
		</table>
	</div>
				</div>
				</table>
			</form>
</div>
</div>	
		<?php
		include "yfoot.php";
		?>
			
		</div>
		</body>
		</html>