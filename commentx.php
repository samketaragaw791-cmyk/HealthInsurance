<?php 
//include("connection.php");  
 //session_start();
 if(isset($_SESSION['validuser']))
 {
  $username=$_SESSION['validuser'];
 } else {
  $username="";
 ?>

 <script>
 <!-- alert('You Are Not Logged In !! Please Login to access this page');-->
  //alert(window.location='index.php')
 </script>
 <?php
 }
 ?>
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" />
<!--<link rel="stylesheet" type="text/css" href="css/withform.css">-->
</head>		
<body id="contianer">
<div id="bod">
				<div>
<?php
		include "custheaderx.php";
		?>
</div>      
<div id="left">
<?php
		include "customerleft.php";
		?>	
</div>
<div id="spacee">
<div id="aformsh">                                          									 							
	<div ><center> <h2>ቅሬታውን ይላኩ</h2></center></div>
 	<form id="contact" name="contact" action="#" method="post" >  
		<!--Your Name &nbsp;&nbsp;<input type="text" name="name"readonly value="<?php echo $row['Firstname']?>"placeholder=" please enter your name"><br><br>
		Your E-mail &nbsp;&nbsp;<input type="text" name="email"readonly value="<?php echo $row['Email']?>"placeholder=" please enter your name"><br><br>-->
		<tr><td>ቅሬታውን አስገባ:-</br> <textarea required name="comment" style="width:700px; height:300px"id="coment"rows="5"cols="30" > </textarea><br><br></td>	   </tr></br>
				<button name="send" class="btn btn-primary btn-success"style="float:center;" id="send">ቅሬታ ላክ</button> 
	<?php
	if(isset($_POST['send'])){
								//include('config.php');
								if (isset($_POST['send'])){
								//$name = $_POST['name'];
								//$mail = $_POST['email'];
								$text = $_POST['msg'];	
								$r=$_SESSION['validuser'];								
								$logout_query=mysql_query("select * from user where username='$r'");
$row=mysql_fetch_array($logout_query);
$sender=$row['username'];
$sender_email=$row['email'];

								$query = "insert into comment (name,email,Content,date) values('$sender','$sender_email','$text',now())";
								$result=mysql_query($query);
								if( $result==1){
								echo '<div class="alert alert-dismissable alert-success" style="width:570px; margin-left:-40px; height:20px;" >';
								echo '<center><strong>'." ቅሬታው በትክክል ተልኴል.".'</strong></center>';
								echo '<script>window.location.assign("commentx.php");</script>';
								echo '</div>';
								}
								else{
								echo '<div class="alert alert-dismissable alert-success">';
								echo '<strong>'."ስህተት አለው.".'</strong>';
								echo '</div>';}
                                }}
								?> 								 				  			 
</table>	   	  		
</form>
</div>
</div>
 <?php
		    include "yfootx.php";
		?>	
</div>
</body>
</html>
<?php
//}
?>