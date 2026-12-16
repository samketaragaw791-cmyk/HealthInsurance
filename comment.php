<?php 
//include("connection.php");  
 session_start();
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
 <?php 
include("connection.php"); 
include 'usrheader.php'; 
?>

<div id="aformsh">  
   
<div ><center> <h2> Send Us Your comment</h2></center></div>
 	<form id="contact" name="contact" action="#" method="post" >  
		<!--Your Name &nbsp;&nbsp;<input type="text" name="name"readonly value="<?php echo $row['Firstname']?>"placeholder=" please enter your name"><br><br>
		Your E-mail &nbsp;&nbsp;<input type="text" name="email"readonly value="<?php echo $row['Email']?>"placeholder=" please enter your name"><br><br>-->
		<tr><td>Enter a Message:-</br> <textarea required name="comment" style="width:700px; height:300px"id="coment"rows="5"cols="50" > </textarea><br><br></td>	   </tr></br>
				<button name="send" class="btn btn-primary btn-success"style="float:center;" id="send">Send Message</button>                                         									 							
	<?php
	if(isset($_POST['send'])){
								//include('config.php');
								if (isset($_POST['send'])){
								//$name = $_POST['name'];
								//$mail = $_POST['email'];
								$text = $_POST['comment'];	
								$r=$_SESSION['validuser'];								
								$logout_query=mysql_query("select * from user where username='$r'");
$row=mysql_fetch_array($logout_query);
$sender=$row['username'];
$sender_email=$row['email'];

								$query = "insert into comment (name,email,Content,date) values('$sender','$sender_email','$text',now())";
								$result=mysql_query($query);
								if( $result==1){
								echo '<div class="alert alert-dismissable alert-success" style="width:570px; margin-left:-40px; height:20px;" >';
								echo '<script> alert("Your message has been successfully sent.");</script>';
								echo '<script>window.location.assign("Registerarpage.php");</script>';
								echo '</div>';
								}
								else{
								echo '<div class="alert alert-dismissable alert-success">';
								echo '<strong>'."Error in sending message.".'</strong>';
								echo '</div>';}
                                }}
								?> 								 				  			 
</table>	   	  		
</form>
</div>
</div>

</div>
</body>
</html>
<?php
//}
?>
