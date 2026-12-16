<html>
<head>
<title>Online Health Insurance Information Management System </title>
<LINK REL="SHORTCUT ICON" HREF="image/agency.jpg" />
<link href="good.css" rel="stylesheet" type="text/css" />

</head>
<body id="contianer">
<div id="bod">
<div>

<?php
		include "yheader.php";
		?>
</div>                    
<div id="left">
<?php
		include "yleft.php";
		?>	
</div>
<div id="cent">
<div id="img">
<img src="iterfaceimage/ima.JPG " width="514" height="207"/>
</div>
<img src="iterfaceimage/Capt.png" width="514" height="500"/>
</div>
<div id="righ">
<script type="text/javascript">
 function timedMsg()
  {
    var t=setInterval("change_time();",1000);
  }
 function change_time()
 {
   var d = new Date();
   var curr_hour = d.getHours();
   var curr_min = d.getMinutes();
   var curr_sec = d.getSeconds();
   if(curr_hour > 12)
     curr_hour = curr_hour - 12;
   document.getElementById('Hour').innerHTML =curr_hour+':';
    document.getElementById('Minut').innerHTML=curr_min+':';
    document.getElementById('Second').innerHTML=curr_sec;
 }
timedMsg();   
</script>
 <table>
   <tr>
  <td>Current time is :</td>

  <td id="Hour" style="color:black;font-size:X-large;"></td>
  <td id="Minut" style="color:black;font-size:x-large;"></td>
  <td id="Second" style="color:black;font-size:x-large;"></td>
  <tr>
 </table>
			<?php
			echo "Today is " . date("l");
			?>
			
				<script LANGUAGE="JavaScript">
monthnames = new Array("January","Februrary","March","April","May","June","July","August","September","October","November","Decemeber");
var linkcount=0;
function addlink(month, day, href) {
var entry = new Array(3);
entry[0] = month;
entry[1] = day;
entry[2] = href;
this[linkcount++] = entry;
}
Array.prototype.addlink = addlink;
linkdays = new Array();
monthdays = new Array(12);
monthdays[0]=31;
monthdays[1]=28;
monthdays[2]=31;
monthdays[3]=30;
monthdays[4]=31;
monthdays[5]=30;
monthdays[6]=31;
monthdays[7]=31;
monthdays[8]=30;
monthdays[9]=31;
monthdays[10]=30;
monthdays[11]=31;
todayDate=new Date();
thisday=todayDate.getDay();
thismonth=todayDate.getMonth();
thisdate=todayDate.getDate();
thisyear=todayDate.getYear();
thisyear = thisyear % 100;
thisyear = ((thisyear < 50) ? (2000 + thisyear) : (1900 + thisyear));
if (((thisyear % 4 == 0) 
&& !(thisyear % 100 == 0))
||(thisyear % 400 == 0)) monthdays[1]++;
startspaces=thisdate;
while (startspaces > 7) startspaces-=7;
startspaces = thisday - startspaces + 1;
if (startspaces < 0) startspaces+=7;
document.write("<table border=0 bgcolor=white width=297 height=260");
document.write("bordercolor=black><font color=black>");
document.write("<tr><td colspan=7><center><strong>" 
+ monthnames[thismonth] + " " + thisyear 
+ "</strong></center></font></td></tr>");
document.write("<tr>");
document.write("<td align=center>Su</td>");
document.write("<td align=center>M</td>");
document.write("<td align=center>Tu</td>");
document.write("<td align=center>W</td>");
document.write("<td align=center>Th</td>");
document.write("<td align=center>F</td>");
document.write("<td align=center>Sa</td>"); 
document.write("</tr>");
document.write("<tr>");
for (s=0;s<startspaces;s++) {
document.write("<td> </td>");
}
count=1;
while (count <= monthdays[thismonth]) {
for (b = startspaces;b<7;b++) {
linktrue=false;
document.write("<td>");
for (c=0;c<linkdays.length;c++) {
if (linkdays[c] != null) {
if ((linkdays[c][0]==thismonth + 1) && (linkdays[c][1]==count)) {
document.write("<a href=\"" + linkdays[c][2] + "\">");
linktrue=true;
      }
   }
}
if (count==thisdate) {
document.write("<font color='FF0000'><strong>");
}
if (count <= monthdays[thismonth]) {
document.write(count);
}
else {
document.write(" ");
}
if (count==thisdate) {
document.write("</strong></font>");
}
if (linktrue)
document.write("</a>");
document.write("</td>");
count++;
}
document.write("</tr>");
document.write("<tr>");
startspaces=0;
}
document.write("</table></p>");
</script>
<SCRIPT LANGUAGE="JavaScript">
var timee;
function stopClock(){
clearTimeout(timee);
}
function yourClock(){
var nd = new Date();
var h, m, s;
var time=" ";
h = nd.getHours();
m = nd.getMinutes();
s = nd.getSeconds();
if (s <=9) s="0" + s;
if (m <=9) m="0" + m;
if (h <=9) h="0" + h;
time+=h+":"+m+":"+s;
document.the_clock.the_time.value=time;
timee=setTimeout("yourClock()",1000);
}
</script>
<div id="img">
<img src="iterfaceimage/image.jpg" width="300" height="400"/>
</div>

</div>

<?php
		//include "yright.php";
		?>
		<?php 
if (isset($_POST['Login']))
			
			{
session_start();
$UserName=$_POST['username'];
$Password=$_POST['password'];
$UserType=$_POST['selectop'];
if($UserType==="--select one--")
{
?>
<div class="alert alert-error">
			  	 Please select your account type
				 and try again!!!
				</div>
<?php 
}
else
{
if($UserType==="Administrator")
{
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$sql = "select * from user where username='".$UserName."' and password='".$Password."' and  User_type='".$UserType."'";
$result = mysql_query($sql,$con);
$records = mysql_num_rows($result);
$row = mysql_fetch_array($result);
if ($records==0)
{
?>
<div class="alert alert-error">
			  	 Please check your User Name,Password and select ur account type
				 and try again!!!
				</div>

<?php 
}
else
{
session_start();
$_SESSION['username']=$row['username'];
header("location:AdminPage.php");
} 
mysql_close($con);
}
else if($UserType==="Customer")
{
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$sql = "select * from user where username='".$UserName."' and password='".$Password."' and  User_type='".$UserType."'";
$result = mysql_query($sql,$con);
$records = mysql_num_rows($result);
$row = mysql_fetch_array($result);
if ($records==0)
{
?>
<div class="alert alert-error">
			  	 Please check your User Name,Password and select ur account type
				 and try again!!!
				</div>
		
<?php 
}
else
{
session_start();
$_SESSION['username']=$row['username'];
header("location:Registerarpage.php");
} 
mysql_close($con);
}
else if($UserType==="Manager")
{
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$sql = "select * from user where username='".$UserName."' and password='".$Password."' and  User_type='".$UserType."'";
$result = mysql_query($sql,$con);
$records = mysql_num_rows($result);
$row = mysql_fetch_array($result);
if ($records==0)
{
?>
<div class="alert alert-error">
			  	 Please check your User Name,Password and select ur account type
				 and try again!!!
				</div>
		
		<?php 
}
else
{
session_start();
$_SESSION['username']=$row['username'];
header("location:Managerpage.php");
} 
mysql_close($con);
}
else if($UserType==="Hospital HI Officer")
{
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$sql = "select * from user where username='".$UserName."' and password='".$Password."' and  User_type='".$UserType."'";
$result = mysql_query($sql,$con);
$records = mysql_num_rows($result);
$row = mysql_fetch_array($result);
if ($records==0)
{
?>
<div class="alert alert-error">
			  	 Please check your User Name,Password and select ur account type
				 and try again!!!
				</div>
				<?php 
}
else
{
session_start();
$_SESSION['username']=$row['username'];
header("location:hospitalHIO.php");
} 
mysql_close($con);
}
else if($UserType==="Hospital Card Officer")
{
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$sql = "select * from user where username='".$UserName."' and password='".$Password."' and  User_type='".$UserType."'";
$result = mysql_query($sql,$con);
$records = mysql_num_rows($result);
$row = mysql_fetch_array($result);
if ($records==0)
{
?>
<div class="alert alert-error">
			  	 Please check your User Name,Password and select ur account type
				 and try again!!!
				</div>		
<?php 
}
else
{
session_start();
$_SESSION['username']=$row['username'];
header("location:HCOpage.php");
} 
mysql_close($con);
}
}
}
?>
</body>

<?php
		include "yfoot.php";
		?>
		<?php
 //include('connection.php'); 
 if(isset($_POST['login']))
 {
   $user =$_POST['username'];
   $password=md5($_POST['password']);
    //$password=trim(base64_decode($password1));
   //$old_password1=trim(base64_decode($old_password1));
   //$pas=md5($password);
  //$password=(md5($_POST['pass']));
$query1 = "SELECT * FROM user WHERE username='$user' AND password = '$password';";
	$result=mysql_query($query1);
	if(!$result){
		die("Login Failed".mysql_error());
	}
	$rowCheck = mysql_num_rows($result);
	$row=mysql_fetch_array($result);
$role=$row['User_type'];	
  $status=$row['status'];	
	//if($row['level']==1){
		//if($status==="De-Active"){
//echo "your account has been deacteveted please contact your Administrator";
//}	
		if($role=='Administrator')
		{
			$_SESSION['validuser']=$user;
		 echo "<script>window.location='AdminPage.php';</script>";		
}			
				if($role=='Customer')
		{
			$_SESSION['validuser']=$user;
			 if($status==="De-Active"){
echo "your account has been deacteveted please contact your Administrator";
}	else{
		 echo "<script>window.location='Registerarpage.php';</script>";
		 }
		}	
			if($role=='Manager')
		{
			$_SESSION['validuser']=$user;
			$_SESSION['validuser']=$user;
			// if($status==="De-Active"){
			 echo "<script>window.location='Managerpage.php';</script>";
//echo "your account has been deacteveted please contact your Administrator";
}	
		 //else{
		 //echo "<script>window.location='Managerpage.php';</script>";	
//}		 
		
				if($role=='Hospital HI Officer')
		{
			$_SESSION['validuser']=$user;
		 echo "<script>window.location='hospitalHIO.php';</script>";			
		}		
		 if ($role=='Hospital Card Officer')
		{
			$_SESSION['validuser']=$user;
		 echo "<script>window.location='HCOpage.php';</script>";
		}
		else {
		 echo ("Incorrect username and password!".mysql_error());
		}}
		//if($status==="De-Active"){
//echo "your account has been deacteveted please contact your Administrator";
//}	
   //} 
mysql_close($conn);
?>
</div>
</div>
</html>
