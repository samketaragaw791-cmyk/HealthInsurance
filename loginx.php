<?php 
 session_start(); 
include('connection.php'); 

 if(isset($_SESSION['validuser']))
 {
  $username=$_SESSION['validuser'];
 } 
 
 ?>
<html>
<head>
<script language="javascript">
 function checkForm(form1)
    {
	if(form1.username.value == "") {
      alert("Error: Username cannot be blank!");
      form1.username.focus();
      return false;
    }
	if(form1.password.value == "") {
      alert("Error: password cannot be blank!");
      form1.password.focus();
      return false;
    }
   
	  }
    </script>
</head>
<title>የኢትዮጵያ ጤና መድን ድርጅት </title>
<link href="good.css" rel="stylesheet" type="text/css" />
</head>
<body id="contianer">
<div id="bod">
<div>
<?php
		include "yheaderx.php";
		?>
</div>                    
<div id="left">
<?php
		include "yleftx.php";
		?>	
</div>
<div id="cent">
<div id="img">
<img src="iterfaceimage/sffff.jpg" width="514" height="500"/>
</div>
<img src="iterfaceimage/wel8.gif" width="514" height="207"/>
</div>
<div id="righ" >
<td width="600px" hight="60%" valign="top" background="images/49.jpg">
<div class="container">
<form name="forma" method="POST" id ="form" align="center">
<table border=0 cellpadding=5px cellspacing=5px width=290px height=300px bgcolor="#FFCCFF" align="center">
  <tr><td align="center" bgcolor="#FFCCCC">ግባ </td></tr>
  <tr><td>መገልገያ ስም:
<span id="sprytextfield1">
              <label> <input type="text"  name="username" class="user_name_hover" id="span9001" placeholder="መገልገያ ስም" size="30" ></label><span class="textfieldRequiredMsg"><br/></span></span></td></tr><br>
<tr><td>የይለፍ ቃል:
<span id="sprytextfield2">
              <label> <input type="password"  name="password" class="user_name_hover" id="span9001" placeholder="የይለፍ ቃል" size="30" >     </label><span class="textfieldRequiredMsg"><br/></span></span></td></tr>
 <tr><td> </td></tr>
<tr><td> </td></tr>
<tr><td> </td></tr>
 <tr><td> </td></tr>
 <tr>
<td><input type="submit" name="login" value="ግባ" class="btn btn-primary" name="gsub"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="reset" value="አጥፋ" class="btn btn-primary" name="gsub""/></td>
</tr>
<tr>
<td bgcolor="#bb9955">&nbsp;&nbsp;
</td>
</tr>
<tr><td><a href="forgotpassxx.php">የይለፍቃል ረሳህ</a></td></tr>
</table>
</form>

</div>
</td>
<?php
 //include('connection.php'); 
 if(isset($_POST['login']))
 {
   $user =$_POST['username'];
   $password=md5($_POST['password']);
  
$query1 = "SELECT * FROM user WHERE username = '$user' AND password = '$password';";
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
		 echo "<script>window.location='customerpage.php';</script>";
		 }
		}	
		
			if($role=='Manager')
		{
		
			$_SESSION['validuser']=$user;
			$_SESSION['validuser']=$user;
			 if($status==="De-Active"){
echo "your account has been deacteveted please contact your Administrator";
}	
		 else{
		 echo "<script>window.location='Managerpagex.php';</script>";	
}		 
		}
				if($role=='Hospital HI Officer')
		{
			$_SESSION['validuser']=$user;
		 echo "<script>window.location='hospitalHIOx.php';</script>";			
		}		
		 if ($role=='Hospital Card Officer')
		{
			$_SESSION['validuser']=$user;
		 echo "<script>window.location='HCOpagex.php';</script>";
		
		}
		
		else {
		 echo ("Incorrect username and password!".mysql_error());
		
		}
		//if($status==="De-Active"){
//echo "your account has been deacteveted please contact your Administrator";
//}	
   } 

mysql_close($conn);
?>

<td width="150px" valign="top" bgcolor="#808080"></br>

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
  <td>አሁን ስዓቱ:</td>

  <td id="Hour" style="color:black;font-size:X-large;"></td>
  <td id="Minut" style="color:black;font-size:x-large;"></td>
  <td id="Second" style="color:black;font-size:x-large;"></td>
  <tr>
 </table>
			<?php
			echo "ዛሬ ቀኑ " . date("l");
			echo " ነው:: " ;
			?>
			
				<script LANGUAGE="JavaScript">
monthnames = new Array("ጥር","የካቲት","መጋቢት","ሚያዚያ","ግንቦት","ሰኔ","ሀምሌ","ነሐሴ","መስከረም","ጥቅምት","ህዳር","ተህሳስ");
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
document.write("<td align=center>እሁድ</td>"); 
document.write("<td align=center>ሰኞ</td>");
document.write("<td align=center>ማክሰኞ</td>");
document.write("<td align=center>ሮዕብ</td>");
document.write("<td align=center>ሀሙስ</td>");
document.write("<td align=center>አርብ</td>");
document.write("<td align=center>ቅዳሜ</td>");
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
</div>
<?php
include "yfootx.php";
?>
</div>
</body>
</html>
