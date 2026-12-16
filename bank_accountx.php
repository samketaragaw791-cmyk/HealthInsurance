<?php
include ("connection.php");
?>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" href="css/forms.css">
</head>		
<div class="modal-content">	
			<form name="per_info" enctype="multipart/form-data" method="post">			
			    <div class="modal-header">					
					<div class="modal-title">የባንክ ሂሳብ ቁጥር ይክፈቱ</div>					
				</div>			
				<div class="modal-body">					
						<?php
						
				             $error = 0;
				            if (isset($_POST['submit_form'])){		
						                $id = $_POST['id'];
										$fname = $_POST['fname'];
										$mname = $_POST['mname'];
										$lname = $_POST['lname'];
										$deposit = $_POST['deposit'];
										$phone = $_POST['phone'];																			
										$Account_number =rand();
										$session_username=trim($_SESSION['validuser']);
										$check_username = "select * from gcvs_db_success.bank where id = '$id' ";
												$run = mysql_query($check_username);
											if(mysql_num_rows($run) >0 && $error ==0) {
													echo '<div class="alert alert-dismissable alert-danger">';
													echo '</strong>'.$id . " " . "is already in use. !!<br>".'</strong>';
													echo '</div>';
													$error=1;
											}
											else{
												$connect = mysql_connect("localhost","root",""); //database connection

mysql_select_db("gcvs_db_success",$connect); 
mysql_select_db("banking",$connect); 
$sql = mysql_query("INSERT INTO banking.bank (id,f_name, m_name,l_name,deposit,phone,Account_number) values('$id','$fname','$mname','$lname','$deposit','$phone','$Account_number')"); //insert record to first table
$kalo2 =mysql_query("INSERT INTO gcvs_db_success.bank (id,f_name, m_name,l_name,deposit,phone,Account_number) values('$id','$fname','$mname','$lname','$deposit','$phone','$Account_number')");
$result2 = mysql_query("UPDATE gcvs_db_success.customers set Account_Number='$Account_number'  where username='$session_username'")
				or die("Un able to update customers");
				$result3 = mysql_query("UPDATE gcvs_db_success.customers set amount='$deposit'  where username='$session_username'")
				or die("Un able to update customers");
											//echo '<div class="alert alert-dismissable alert-success" style="margin-top:-20px;">';
												//echo '<strong>'.'<center>'."New $select Created successfully! ".'</center>'.'<strong>';
												$message = "bank account created succesfully  !";
											echo ' <center>	<div class="alert alert-dismissable alert-success">';
											echo '<button type="button" class="close" data-dismiss="alert">X</button>';
											echo '<strong>'.$message.'</strong>';
											echo '</div></center>';
											
											$message = "your bank account number is $Account_number";
											echo ' <center>	<div class="alert alert-dismissable alert-danger" style="margin-top:-20px;">';
											echo '<button type="button" class="close" data-dismiss="alert">X</button>';
											echo '<strong>'.$message.'</strong>';
											echo '</div></center>';
										}}?>
										<?php
				$check = "SELECT * FROM gcvs_db_success.customers where username='$username'";
									$run = mysql_query($check);
									$row = mysql_fetch_array($run);
									//$f=$row['user_name'];
									?>
					<table border="0" cellpadding="5" cellspacing="0" width="100%">
							<tbody>
							<th><label for="id">መለያ ቁጥር:</label></th>							
							<th><input type="text" name="id" readonly value="<?php echo $row['Customer_ID']//." ".$row['m_name']; ?>" required/></th>
							
						</tbody>
						<tbody>
							<th><label for="fname">የመጠሪያ ስም:</label></th>							
							<th><input type="text" name="fname" readonly value="<?php echo $row['Firstname']//." ".$row['m_name']; ?>" required/></th>							
						</tbody>
						<tbody>
							<th><label for="mname">የአባት ስም:</label></th>							
							<th><input type="text" name="mname" readonly value="<?php echo $row['Middlename']//." ".$row['m_name']; ?>" required/></th>
							
						</tbody>
						<tbody>		
							<th><label for="lname">የአያት ስም:</label></th>
							<th><input type="text" name="lname"readonly value="<?php echo $row['Lastname']//." ".$row['m_name']; ?>" required/></th>
						</tbody>
			
						<tbody>
							<th><label for="phone">ስልክ ቁጥር:</label></th>
							<th><input type="number" name="phone" readonly value="<?php echo $row['Phone_no']//." ".$row['m_name']; ?>" required/></th>
						</tbody>
						<tbody>
							
						<tbody>
							<th><label for="email">የብር መጠን:</label></th>
							<th><input type="number" name="deposit" placeholder="Your deposit amount" required/></th>
						</tbody>
					</table>			
				</div>
				<div class="modal-footer">
							<button type="submit" name="submit_form" class="btn btn-primary btn-lg">የሂሳብ ቁጥር ይክፈቱ</button>
							<a class="btn btn-default btn-lg" href="Paymentpage.php">አጥፋ</a>
						</div>	
			</form>
		</div>
			
	