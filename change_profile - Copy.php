<?php
//include("modal_style.php"); 
//include('session.php');
//include("connection.php");
?>
<html>
<head>
<link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" />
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
<div class="modal-content">	
			<form name="per_info" enctype="multipart/form-data" method="post">
				<table cellspacing="75" cellpadding="10"><tr><td>   
			    <div class="modal-header">
					
					<div class="modal-title">User profile change  Form </div>
					
				</div>
				
				<div class="modal-body">
                                               <span class="btn btn-danger"> NOTICE! </span><br><br>
                                                                <span> The profile you have to use must be your own because it is used for many purpose in this site. Make sure your image is only 3 month old this is for your own sake!! </span> 
                                                    <form action="#" role="form" method="post" enctype="multipart/form-data">
													<input type="file" style="height:46px" name="image" size="3" title="Select profile image" id="kl" class="font"  required></br></br>
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														   <button type="submit" class="btn btn-primary btn-lg" name="profile" id="profile" >Change Profile</button>&nbsp;&nbsp;&nbsp;
                                                           &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button type="reset" href="editprofile.php" class="btn default">Cancel</button>
													<?php
													$error=0;
						if (isset($_POST['profile'])){
						
						                $image = $_FILES['image']['tmp_name'];
										$image_name = $_FILES['image']['name'];
										$image_size = getimagesize($_FILES['image']['tmp_name']);
										$image_type = $_FILES['image']['type'];
										$image_error = $_FILES['image']['error'];
			
										if($image_size ==FALSE && $error ==0 ){
											echo '<div class="alert alert-dismissable alert-danger error" style="margin-top:-20px;">';
												echo '<strong>'.'<center>'."That is not an image!".'</center>'.'<strong>';
											echo '</div>';
											$error = 1;
										}
										else if($image_error > 0 && $error == 0){
											echo '<div class="alert alert-dismissable alert-danger" style="margin-top:-20px;">';
												echo '<strong>'.'<center>'."There is error in uploading an image".'</center>'.'<strong>';
											echo '</div>';
											$error = 1;
										}
						else if($error == 0){
						$r=$_SESSION['validuser'];
						                    mysql_query("update customers set Photo='"."$image_name"."' where username = '$r'")or die(mysql_error());
											if (move_uploaded_file($_FILES['image']['tmp_name'], "image/".basename($image_name))) {
											
											echo '<div class="alert alert-dismissable alert-success" style="margin-top:-20px;"> </br></br>';
												echo '<strong>'.'<center>'."Your image profile  is changed  successfully! ".'</center>'.'<strong>';
												echo'</div>';
						                   }}}?>
													
                                                        
																
																	</div>
																	
                                                              
									
				</table>
			</form>
				</div>
				</div>
		</div>
		
		<?php
		include "yfoot.php";
		?>		
				</body>
		</html>
						