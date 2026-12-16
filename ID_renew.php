<?php
include('session.php');
error_reporting(0);
include('includes/config.php');
 $session_id=$_SESSION['id'];
if(strlen($_SESSION['id'])==0)
	{	
header('location:index.php');
}
else{ 
if(isset($_POST['submit']))
  {
$C_id=$_POST['C_id'];
$issued_by=$_POST['issued_by'];
$expirdate=$_POST['expirdate'];
$service_type=$_POST['service_type'];

$sql="INSERT INTO idtransaction(C_id,issued_by,ex_date,service_type) VALUES(:C_id,:issued_by,:expirdate,:service_type)";
$query = $dbh->prepare($sql);

$query->bindParam(':C_id',$C_id,PDO::PARAM_STR);
$query->bindParam(':issued_by',$issued_by,PDO::PARAM_STR);
$query->bindParam(':expirdate',$expirdate,PDO::PARAM_STR);
$query->bindParam(':service_type',$service_type,PDO::PARAM_STR);
//$query->bindParam(':email',$email,PDO::PARAM_STR);

$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
	$msg="ID saved successfully";
}
else 
{
$error="Something went wrong. Please try again";
}

}
	?>
<!doctype html>
<html lang="en" class="no-js">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">
	<meta name="theme-color" content="#3e454c">
	
	<title>CIIMS | ID Renew Search </title>

	<!-- Font awesome -->
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<!-- Sandstone Bootstrap CSS -->
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<!-- Bootstrap Datatables -->
	<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
	<!-- Bootstrap social button library -->
	<link rel="stylesheet" href="css/bootstrap-social.css">
	<!-- Bootstrap select -->
	<link rel="stylesheet" href="css/bootstrap-select.css">
	<!-- Bootstrap file input -->
	<link rel="stylesheet" href="css/fileinput.min.css">
	<!-- Awesome Bootstrap checkbox -->
	<link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
	<!-- Admin Stye -->
	<link rel="stylesheet" href="css/style.css">
	<style>
		.errorWrap {
    padding: 10px;
    margin: 0 0 20px 0;
    background: #fff;
    border-left: 4px solid #dd3d36;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
.succWrap{
    padding: 10px;
    margin: 0 0 20px 0;
    background: #fff;
    border-left: 4px solid #5cb85c;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
		</style>
<script>
function checkAvailability2() {
$("#loaderIcon").show();
jQuery.ajax({
url: "ID-cheec-availablity.php",
data:'C_id='+$("#C_id").val(),
type: "POST",
success:function(data){
$("#user-availability-status2").html(data);
$("#loaderIcon").hide();
},
error:function (){}
});
}
</script>
<script type="text/javascript">
function valid()
{
if(document.signup.password.value!= document.signup.confirmpassword.value)
{
alert("Password and Confirm Password Field do not match  !!");
document.signup.confirmpassword.focus();
return false;
}
return true;
}
</script>
</head>

<body>
	<?php include('includes/header.php');?>
	<div class="ts-main-content">
	<?php include('includes/leftbar-emp.php');?>
		<div class="content-wrapper">
			<div class="container-fluid">

				<div class="row">
					<div class="col-md-12">
					
							<h2 class="page-title">ID Card Form</h2>

								<div class="row">
									<div class="col-md-12">
										<div class="panel panel-default">
											<div class="row">
												<div class="col-lg-12">

													<ol class="breadcrumb">
														<li>
															<i class="fa fa-dashboard"></i> <a href="Emp-dashboard.php">Dashboard</a>
														</li>
													<li class="active">
														<i class="fa fa-users"></i> ID Card
													</li>
												</ol>
											</div>
										</div>
							
										<div class="panel-body"> 
											<div class="form-group ">
												<form method="post" action="ID_renew-view.php" class="form form-horizontal validate-form" style="margin-bottom: 0;">
													<div class="row">
														<div class="col-lg-6">
															<div class="input-group form">
																
																<input type="text" id="SearchString" name="C_id"class="form-control" placeholder="Search...">
																<span class="input-group-btn">
																	<button type="submit" class="btn btn-primary" name="search" type="button"required>Search</button>
																</span>
																
															</div>
															<p class="help-block">Please Insert Citizen ID to Search 
														</div>
													</div>
												</form>
											</div>
										</div>								
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	<!-- Loading Scripts -->
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap-select.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.dataTables.min.js"></script>
	<script src="js/dataTables.bootstrap.min.js"></script>
	<script src="js/Chart.min.js"></script>
	<script src="js/fileinput.js"></script>
	<script src="js/chartData.js"></script>
	<script src="js/main.js"></script>
</body>
</html>
<?php } ?>