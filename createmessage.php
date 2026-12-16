<?php
error_reporting(0);
	session_start();
	if(isset($_SESSION['username']))
	{
		//include("connection.php");
		@mysql_connect("localhost","root","");
		mysql_select_db("gcvs_db_success");
		$user_email=$_SESSION['username'];
		$que_user_info=mysql_query("select * from user where email='$user_email'");
		$user_data=mysql_fetch_array($que_user_info);
		$userid=$user_data[0];
		
		if(isset($_POST['Message_send']))
		{
			$chat_txt=$_POST['chat_txt'];
			$chat_time=$_POST['chat_time'];
			mysql_query("insert into group_chat(user_id,chat_txt,time) values($userid,'$chat_txt','$chat_time')");
		}
		
		if(isset($_POST['delete_chat']))
		{
			$chat_id=intval($_POST['chat_id']);
			mysql_query("delete from group_chat where chat_id=$chat_id");
		}
		
		
		//include("background.php");
?>
<html>
<head>
<title> Group Chat </title>
<style>
#chat_button
{
	font-size:14px;
	height:25;
	width:80;
	padding:2;
	background-color:#5B74A8; color:#FFFFFF;
	border-top:#29447E;
	border-right-color:#29447E;
	border-bottom-color:#1A356E;
	border-left-color:#29447E;
	font-weight:bold;
}
</style>
<script>
	function blank_chat_check()
	{
		var chat_txt=document.chat_form.chat_txt.value;
		if(chat_txt=="")
		{
			return false;
		}
		return true;
	}
	function chat_name_underLine(fid)
	{
		document.getElementById("uname"+fid).style.textDecoration = "underline";
	}
	function chat_name_NounderLine(fid)
	{
		document.getElementById("uname"+fid).style.textDecoration = "none"
	}
	
	function time_get()
	{
			d = new Date();
			mon = d.getMonth()+1;
			time = d.getDate()+"-"+mon+"-"+d.getFullYear()+" "+d.getHours()+":"+d.getMinutes();
			chat_form.chat_time.value=time;
	}
</script>
</head>
<body>
	
	<div style="position:absolute; left:25%; top:10%;"> <img src="image/message.png" height="100" width="100"> </div>
	<div style="position:absolute; left:35%; top:12%;"> <h1 style="color:#3B59A4;"> Sending Message</h1> </div>
	<div style="position:absolute; left:35%; top:30%;">
		<form name="" method="post">
							
						
							<p align="left">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;To:
							<?php 
							$user_id=$_SESSION['username'];	
							$query=mysql_query("SELECT status FROM user where status='pay'")or die(mysql_error());
								if($query){
									$row=mysql_num_rows($query);
									if($row!=0){
										while($result=mysql_fetch_assoc($query)){
											$uid=$result['user_id'];
										}
									}
								}
								
								$post = mysql_query("SELECT * FROM user WHERE user_id = '$uid' AND status='read'")or die(mysql_error());
								
								$num_rows  =@mysql_numrows($post);
								echo "&nbsp;&nbsp;&nbsp;&nbsp;<select name='sendto' class='t' ;'>";
									
									
								if ($num_rows != 0 ){

								while($row = mysql_fetch_array($post)){
				
								$myfriend = $row['user_id'];
								$userid=$uid;
								
									if($myfriend == $userid){
									
										$myfriend1 = $row['email'];
										$friends = mysql_query("SELECT * FROM user WHERE user_id = '$myfriend1'")or die(mysql_error());
										$friendsa = mysql_fetch_array($friends);
									
												echo '<option value = '.$friendsa['user_id'].'> '.$friendsa['username'].'</option>';
									
										
									}else{
										$myfriend2=$row['user_id'];
										$friends = mysql_query("SELECT * FROM user WHERE user_id = '$myfriend2'")or die(mysql_error());
										$friendsa = mysql_fetch_array($friends);
										
									
										
										echo '<option value = '.$friendsa['user_id'].'>'.$friendsa['username'].'</option>';
									}
								}
								}else{
									echo 'You don\'t have friends </li>';
								}
						
							echo '</select>';
							
							?>
							<p align="left">&nbsp;&nbsp;&nbsp;&nbsp;Message:
							<p>&nbsp;&nbsp;&nbsp;&nbsp;<textarea cols="35" rows="5" name="message" required="required" ></textarea></p>
							
							<p align="left">&nbsp;&nbsp;&nbsp;&nbsp;<input type="submit" id="inputsubmit" class="greenButton" name="send" value="Send">
							 
							<br />
							</p>
								<?php 
							
								if (isset($_POST['send'])){
							
									$sendto = $_POST['sendto'];
									$message = $_POST['message'];
								mysql_query("INSERT INTO notification (sender_id, receiver_id, datetime, content,status)
								VALUES ('$uid','$sendto',NOW(),'$message','unread')")or die(mysql_error());
								echo "your message has been sent successfully";
								//header("location:messagesent.php");
								
		 }
		?>
		</form>
	</div>
</body>
</html>
<?php
	}
	else
	{
	//include("registerarheader.php");
		//header("location:../../index.php");
	}
?>