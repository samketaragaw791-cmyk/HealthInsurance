<?php
           // session_start();
          // if(!isset($_SESSION['username']))
		   //{ 
		  // header("location:bayisa.php");
		   //}
		   //else
		  // {
		   ?><html>
<head>
  <meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" />
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css"/>
<script type="text/javascript">
<!--
function validationForm(form) {
var ua=document.form.uaccount.value
var pa=document.form.pass.value
var np=document.form.npass.value
var ncp=document.form.ncpass.value
if(form.username.value == "") {
      alert("Error: Username cannot be blank!");
      form.username.focus();
      return false;
    
      }
if (ua=="")
{
window.alert("please insert saved user name");
return false;
}
else if (isNaN(ua)==false)
{
window.alert("saved user name is not number");
return false;
}
else if (pa=="")
{
window.alert("please insert saved password ");
return false;
}
 else if(np=="")
{
window.alert("please insert new password");
return false;
}
 else if(ncp=="")
{
window.alert("please confirm new password");
return false;
}
}
//>
</script>
<title>
Customer page
</title>
</head>
<body id="contianer">
<div id="bod">
<?php
		include "hospitahio headerx.php";
		?>
			<div id="left">
<?php
		include "HIleftx.php";
		?>
		</div>
<div id="spacee">
<div id="aform">
<h3>የመገልገያ ስም እና የይለፍ ቃል ይቀይሩ</h3>
<form action="HIchax.php" method="post" name="forma" onsubmit="return validationForm(this)">
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<table cellspacing="5" cellpadding="10" >
<tr><td colspan="2"></td></tr>
<tr><th colspan="2" align="center">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th></tr>
<tr><td colspan="2"></td></tr>

<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
የመገልገያ ስም:</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="sprytextfield1">
              <label><input type="text" name="uaccount" id="span9001" placeholder="እባክዎ የመገልገያ ስም ያስገቡ " size="30"/></label><span class="textfieldRequiredMsg"><b>Saved User Name required</b></span></span></td></tr>
<tr><td colspan="2"></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
የነበረ ይለፍ ቃል:</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="sprytextfield2">
              <label><input type="password" name="pass" id="span9001" placeholder=" እባክዎ የነበረ ይለፍ ቃል ያስገቡ" size="30" /></label><span class="textfieldRequiredMsg"><b>Saved Password required</b></span></span></td></tr>
<tr><td colspan="2"></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
አዲስ የይለፍ ቃል:</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="sprytextfield4">
              <label><input type="password" name="npass" id="span9001" placeholder="እባክዎ አዲስ የይለፍ ቃል ያስገቡ" size="30"pattern="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$"/></label><span class="textfieldRequiredMsg"><b>New password required</b></span></span></td></tr>
<tr><td colspan="2"></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
ዳግም የይለፍ ቃል:</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span id="sprytextfield5">
              <label><input type="password" name="ncpass" id="span9001" placeholder="እባክዎ ዳግም የይለፍ ቃል ያስገቡ" size="30"/></label><span class="textfieldRequiredMsg"><b>Confirm New Password required</b></span></span></td></tr>
<tr><td colspan="2"></td></tr>
</table>
<button class="btn btn-primary" name="sacc" onClick="validationForm(form)">&nbsp;መለያ ቀይር</button>
</form>
</div>
</div>
<?php
		include "yfootx.php";
		?>
</div>
<script type="text/javascript">
<!--
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1");
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2");
var sprytextfield3 = new Spry.Widget.ValidationTextField("sprytextfield3");
var sprytextfield4 = new Spry.Widget.ValidationTextField("sprytextfield4");
var sprytextfield5 = new Spry.Widget.ValidationTextField("sprytextfield5");
//-->
</script>
</body>
</html>
<?php
//}
?>