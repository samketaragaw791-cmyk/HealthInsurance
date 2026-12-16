<?php
//include("modal_style.php"); 
//include('session.php');
include("config.php");
?>
<html>
<head>
<link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" />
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
<div class="modal-content">	
			<form name="per_info" enctype="multipart/form-data" method="post">
				<table cellspacing="75" cellpadding="10"><tr><td>   
			    <div class="modal-header">
					
					<div class="modal-title">የተጠቃሚ መገለጫ ቅጽ</div>
					
				</div>
				
				<div class="modal-body">
                                               <span class="btn btn-danger"> ማሳሰቢያ! </span><br><br>
                                                                <span> በዚህ ጣቢያ ላይ ለብዙ ዓላማ ስለሚውል መጠቀም ያለብዎት መገለጫ መሆንዎ መሆን አለበት. ይህ ለእራስዎ ብቻ የሚሆን ምስልዎ የ 3 ወር ወር መሆኑን ያረጋግጡ !! </span> 
                                                    <form action="#" role="form" method="post" enctype="multipart/form-data">
													<input type="file" style="height:46px" name="image" size="3" title="Select profile image" id="kl" class="font"  required></br></br>
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														   <button type="submit" class="btn btn-primary btn-lg" name="profile" id="profile" >መገለጫ ቀይር</button>&nbsp;&nbsp;&nbsp;
                                                           &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<button type="reset" href="editprofile.php" class="btn default">ሰርዝ</button>
													<?php
													$error=0;
						if (isset($_POST['profile'])){
						
						                $image = $_FILES['image']['tmp_name'];
										$image_name = $_FILES['image']['name'];
										$image_size = getimagesize($_FILES['image']['tmp_name']);
										$image_type = $_FILES['image']['type'];
										$image_error = $_FILES['image']['error'];
			
										if($image_size==FALSE && $error ==0 ){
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
						                    mysql_query("update customers set Photo_type='"."$image_name"."' where Firstname = '$session_username'")or die(mysql_error());
											move_uploaded_file($image,"iterfaceimage/".$image_name);
											echo '<div class="alert alert-dismissable alert-success" style="margin-top:-20px;">';
												echo '<strong>'.'<center>'."Your image profile  is changed  successfully! ".'</center>'.'<strong>';
												echo'</div>';
						                   }}?>
																	</div>                                                             
				</table>
			</form>
				</div>
				</div>
		</div>
		
		<?php
		include "yfootx.php";
		?>		
				</body>
		</html>
						