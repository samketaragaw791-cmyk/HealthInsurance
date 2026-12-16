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
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="css/forms.css">
</head>
<body id="contianer">
<div id="bod">
 <?php
		include "custheaderx.php";
		?>
				<div id="left">
				<?php
		include "customerleft.php";
		?>
				</div>
<div id="spacee">
<div id="aformsh">
			<form name="per_info" enctype="multipart/form-data" method="post">
			<table cellspacing="180" cellpadding="10"><tr><td>
			    <div class="modal-header">
					
					<div class="modal-title">የኢትዮጵያ ጤና መድን ድርጅት የደንበኛ መታወቂያ</div>
					
				</div>
				
				<div class="modal-body">
	<div class="table-responsive">
		<table class="table table-striped table-hover table-bordered">
			<thead>
				<tr>
					<th>መለያ ቁጥር:</th>
					<th>የእርስዎ ስም</th>
					<th>የአባት ስም</th>
					<th>የአያት ስም</th><br>
					<th>አድራሻ</th>					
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
														 echo '<td>'.$row['Address'].'</td>';?>
														 <td class="hidden-phone">
														 
<?php echo "<a rel='facebox' href='print_id_cardx.php?ID=".$row['Customer_ID']."'  class='btn btn-success'>
<i class='fa fa-folder-o'></i>Get ID Card</a>";?></td> </tr>
													 </tr></td>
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