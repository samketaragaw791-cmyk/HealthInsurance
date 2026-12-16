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
					
					<div class="modal-title">ብር ያስገቡ</div>
					
				</div>	
				
				<div class="modal-body">					
						<?php
						
				             $error = 0;
				            if (isset($_POST['submit_form'])){		
						                $id = $_POST['id'];
										$deposit = $_POST['depo'];
										
												$connect = mysql_connect("localhost","root",""); //database connection

  $run=  mysql_query("SELECT * FROM customers WHERE username='$username'") or die(mysql_error());
   if(mysql_num_rows($run)>0){
   if($coupon_data=  mysql_fetch_assoc($run)){
   //$account_number=$account_number['Account_number'];
   $coupon_amount=$coupon_data['amount'];
   $session_username=$_SESSION['validuser'];
   $id=$_SESSION['validuser'];
    $number=$_POST['id'];
       $left=  mysql_query("SELECT Account_Number FROM gcvs_db_success.customers WHERE username='$session_username'");
       if($left_data=  mysql_fetch_assoc($left)){
         // $left_birr=$left_data['amount'];
       $total_coupon=$coupon_amount + $deposit;
$result2 = mysql_query("UPDATE gcvs_db_success.customers set amount='$total_coupon'  where username='$session_username'")
				or die("Un able to update customers");
$result3 = mysql_query("UPDATE gcvs_db_success.bank set deposit='$total_coupon'where Account_Number='$number' ")
				or die("Un able to update bank");
												$message = "በትክክል አስገብተዋል $deposit ብር ";
											echo ' <center>	<div class="alert alert-dismissable alert-success">';
											echo '<button type="button" class="close" data-dismiss="alert">X</button>';
											echo '<strong>'.$message.'</strong>';
											echo '</div></center>';
											
											$message = " ያልወት የብር መጠን $total_coupon ብር";
											echo ' <center>	<div class="alert alert-dismissable alert-danger" style="margin-top:-20px;">';
											echo '<button type="button" class="close" data-dismiss="alert">X</button>';
											echo '<strong>'.$message.'</strong>';
											echo '</div></center>';
									}}}}?>
			
							
									<?php
									
										?>
										<?php
				$check = "SELECT * FROM gcvs_db_success.customers where username='$username'";
									$run = mysql_query($check);
									$row = mysql_fetch_array($run);
									//$f=$row['user_name'];
									?>
					<table border="0" cellpadding="5" cellspacing="0" width="100%">
							<tbody>
							<th><label for="id">የሂሳብ ቁጥር:</label></th>							
							<th><input type="text" name="id" readonly value="<?php echo $row['Account_Number']//." ".$row['m_name']; ?>" required/></th>
							
						</tbody>
						<tbody>
							<th><label for="email">መጠን:</label></th>
							<th><input type="number" name="depo" placeholder="Your deposit amount" required/></th>
						</tbody>
					</table>			
				</div>
				<div class="modal-footer">
							<button type="submit" name="submit_form" class="btn btn-primary btn-lg">አስገባ</button>
							<a class="btn btn-default btn-lg" href="Registerarpage.php">አጥፍ
							</a>
						</div>	
			</form>
		</div>
			
	