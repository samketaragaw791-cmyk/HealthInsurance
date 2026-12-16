<html><head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<link href="good.css" rel="stylesheet" type="text/css"/>
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css"/>
<script type="text/javascript">
<!--
function validationForm() {
var uname=document.forma.uname.value
var pass=document.forma.pass.value
var em=document.forma.em.value
var role=document.forma.role.value
 if (uname=="")
{
window.alert("please enter user name");
return false;
}
else if (isNaN(uname)==false)
{
window.alert("user name can not be number");
return false;
}
else if (pass=="")
{
window.alert("Please enter password");
return false;
}
else if (isNaN(pass)==false)
{
window.alert("your password must be strong");
return false;
}
else if (em=="")
{
window.alert("please enter email");
return false;
}
else if (isNaN(em)==false)
{
window.alert("invalid");
return false;
}
else if (role=="--select one--")
{
window.alert("select role");
return false;
}
}
//>
</script>
</head>
<body id="contianer">
<div id="bod">
<div>
<?php
		include "adminheaderx.php";
		?>
</div>                    
<div id="left">
<?php
		include "adminleftx.php";
		?></div>
		<div id="spacee">
	
<p><div id="center" width="500" height="400" >	
<div id="rf">
<h4>የአካውንት መፍጠሪያ  ገፅ</h4>
<form action="createdatax.php" method="post" enctype="multipart/form-data" name="forma">
<table cellspacing="15" cellpadding="10"bgcolor="#99CCCC">
<tr><td>የመገልገያ ስም:</td><td><span id="sprytextfield4">
              <label><input type="text" name="uname" id="span9001" placeholder="እባክዎ የመገልገያ ስም ያስገቡ" size="30"required></label><span class="textfieldRequiredMsg"><br/><b>User_Name required</b></span></span></td></tr>
<tr><td>የይለፍ ቃል:</td><td><span id="sprytextfield1">
              <label><input type="password" name="pass" id="span9001" placeholder="እባክዎ የይለፍ ቃል ያስገቡ"  size="30"  pattern="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$" required ></label><span class="textfieldRequiredMsg"><br/><b>Password required</b></span></span></td></tr>
<tr><td>ማረጋገጫ የይለፍ ቃል:</td><td><span id="sprytextfield5">
              <label><input type="password" name="ncpass" id="span9001" placeholder="እባክዎ ማረጋገጫ የይለፍ ቃል ያስገቡ" size="30" required pattern="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$" required /></label><span class="textfieldRequiredMsg"><b>Confirm New Password required</b></span></span></td></tr>
<tr><td colspan="2"></td></tr>
			  <tr><td>ኢሜል:</td><td><span id="sprytextfield2">
              <label><input type="text" name="em" id="span9001" placeholder="እባክዎ ኢሜል ያስገቡ" size="30"required></label><span class="textfieldRequiredMsg"><br/><b>Email required</b></span></span></td></tr>		  
<tr><td>ፍቶ ግራፍ:</td><td>
  	  <label><input type="file" name="image"></label>	
<input type="hidden" name="size" value="1000000"></p>
<tr><td>ሀላፊነት: </td><td><select name="role" id="span9001"required >
<option>ስራ አስኪያጅ</option>
<option>ሆስፒታል ካርድ ክፍል</option>
<option>ሆስፒታል ጣና መድን </option>
</select></td></tr>		</p>	  
</table><br>
<button class="btn btn-primary" name="gsub" onClick="validationForm()">&nbsp;አካውንቱን መፍጠር </button>
<input type="reset" value="CLEAR" class="btn btn-primary" name="gsub"/>
</form>
</div>
</div>
</div>
<?php
		include "yfootx.php";
		?>
</div>
	<!--	<script type="text/javascript">

var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1");
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2");
var sprytextfield3 = new Spry.Widget.ValidationTextField("sprytextfield3");
var sprytextfield4 = new Spry.Widget.ValidationTextField("sprytextfield4");
//
</script>-->
</body>
</html>