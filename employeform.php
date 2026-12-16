<html><head>
<link href="good.css" rel="stylesheet" type="text/css"/>
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css"/>
<script type="text/javascript">
 /*function validationForm(form)
    {
	if (form.cid.value=="")
{
alert("Error:customer_id cannot be blank");
form.cid.focus();
return false;
}
    if(form.username.value == "") {
      alert("Error: Username cannot be blank!");
      form.username.focus();
      return false;
    }
        re = /[a-z]/;
      if(!re.test(form.username.value)) {
        alert("Error: username must contain at least one lowercase letter (a-z)!");
        form.username.focus();
        return false;
      }
      re = /[A-Z]/;
      if(!re.test(form.username.value)) {
        alert("Error: username must contain at least one uppercase letter (A-Z)!");
        form.username.focus();
        return false;
      }
    
     if(form.password.value == "") {
       // alert("Error: Password cannot be blank!");
        form.password.focus();
        return false;
      }
    if(form.password.value != "") {
      if(form.password.value.length < 6) {
        alert("Error: Password must contain at least six characters!");
        form.password.focus();
        return false;
      }
	  }
      if(form.password.value == form.username.value) {
        alert("Error: Password must be different from Username!");
        form.password.focus();
        return false;
      }
	  if(form.password.value !== form.confirm.value) {
        alert("Error: Password not match!");
        form.password.focus();
        return false;
      }
      re = /[0-9]/;
      if(!re.test(form.password.value)) {
        alert("Error: password must contain at least one number (0-9)!");
        form.password.focus();
        return false;
      }
      re = /[a-z]/;
      if(!re.test(form.password.value)) {
        alert("Error: password must contain at least one lowercase letter (a-z)!");
        form.password.focus();
        return false;
      }
      re = /[A-Z]/;
      if(!re.test(form.password.value)) {
        alert("Error: password must contain at least one uppercase letter (A-Z)!");
        form.password.focus();
        return false;
      }
	  
if(form.fname.value == "") {
      alert("Error: FirstName cannot be blank!");
      form.fname.focus();
      return false;
    }
	re = /[a-z]/;
      if(!re.test(form.fname.value)) {
        alert("Error: FirstName must contain at least one lowercase letter (a-z)!");
        form.fname.focus();
        return false;
      }
      re = /[A-Z]/;
      if(!re.test(form.fname.value)) {
        alert("Error: FirstName must contain at least one uppercase letter (A-Z)!");
        form.fname.focus();
        return false;
      }
if(form.mname.value == "") {
      alert("Error:MiddleName cannot be blank!");
      form.mname.focus();
      return false;
	  }
    re = /[a-z]/;
      if(!re.test(form.mname.value)) {
        alert("Error: MiddleName must contain at least one lowercase letter (a-z)!");
        form.mname.focus();
        return false;
      }
      re = /[A-Z]/;
      if(!re.test(form.mname.value)) {
        alert("Error: MiddleName must contain at least one uppercase letter (A-Z)!");
        form.mname.focus();
        return false;
      }
if(form.lname.value == "") {
      alert("Error:LastName cannot be blank!");
      form.lname.focus();
      return false;
    }
	re = /[a-z]/;
      if(!re.test(form.lname.value)) {
        alert("Error: LastName must contain at least one lowercase letter (a-z)!");
        form.lname.focus();
        return false;
      }
      re = /[A-Z]/;
      if(!re.test(form.lname.value)) {
        alert("Error: LastName must contain at least one uppercase letter (A-Z)!");
        form.lname.focus();
        return false;
      }
else if (add=="please enter address")
{
window.alert("");
return false;
}
else if (em=="please enter email")
{
window.alert("it must be use @");
return false;
}
else if (!((document.forma.gender[0].checked)||(document.forma.gender[1].checked)))
{
window.alert("Select gender option");
return false;
}
else if (photo=="")
{
window.alert("select Upload image");
return false;
}
}
*/
//>
</script>
<style>
</style>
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
		?></div>
		<div id="spacee"  >		
<div id="aform" width="350%" height="600%"; >  
<form id="form1" name="login" method="POST" action="insertEmployeData.php" method="post" onsubmit="return validationForm(this)"enctype="multipart/form-data" name="forma">
<center>
<table bgcolor="#F0F8FF"  style="border:1px solid #336699;width:820px;height:700px;border-radius:15px;box-shadow:1px 10px 10px green" align="center"><tr><td>	
<h3><center>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
REGISTER CUSTOMER  PAGE</center></h3>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Cutomer_ID:</td><td><span id="sprytextfield4">
              <label><input type="text" name="cid" value="HI/" id="span9001"  placeholder="ID_No" size="30"required></label><span class="textfieldRequiredMsg"><br/><b>Cutomer_ID required</b></span></span></td></tr>
<tr><td><input type="hidden" name="role" value="Customer">
	    </td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
User Name:</td><td><span id="sprytextfield1">
              <label><input type="text" name="username" id="span9001"  placeholder="User Name" size="30" required></label><span class="textfieldRequiredMsg"><br/><b>User Name required</b></span></span></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Password:</td><td><span id="sprytextfield1">
              <label><input type="password" name="password" id="span9001" placeholder="Password" size="30"  paattern="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$" required x-moz-errormessage="enter special charactor from 6 to 8  for your password" ></label>
			  <span class="textfieldRequiredMsg"><br/><b>Password required</b></span></span></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Confirm Password:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
</td><td><span id="sprytextfield1">
           <label><input type="password" name="password" id="span9001" placeholder="Confirm Password" size="30"   patatern="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$" required x-moz-errormessage="enter special charactor from 6 to 8  for your password" ></label>
			  <span class="textfieldRequiredMsg"><br/><b>Password required</b></span></span></td></tr>
			  
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Frist Name:</td><td><span id="sprytextfield1">
              <label><input type="text" name="fname" id="span9001" placeholder="Frist Name" size="3"  pattern="[A-Za-z]{3,21}"required  x-moz-errormessage="enter letter from 3 to 21 character for your first name"></label><span class="textfieldRequiredMsg"><br/><b>Frist Name required</b></span></span></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Middle Name:</td><td><span id="sprytextfield2">
              <label><input type="text" name="mname" id="span9001"  placeholder="Middle Name" size="30" pattern="^[A-Za-z]{3,21}" required  x-moz-errormessage="enter letter from 3 to 21 character for your middle name"></label><span class="textfieldRequiredMsg"><br/><b>Middle Name required</b></span></span></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Last Name:</td><td><span id="sprytextfield3">
              <label><input type="text" name="lname" id="span9001"  placeholder="Last Name" size="30" pattern="^[A-Za-z]{3,21}"required  x-moz-errormessage="enter letter from 3 to 21 character for your last name"></label><span class="textfieldRequiredMsg"><br/><b>Last Name required</b></span></span></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Address:</td><td><span id="sprytextfield3">
              <label><input type="text" name="add" id="span9001"   placeholder="Address" size="30" pattern="^[A-Za-z]{3,21}"required ></label><span class="textfieldRequiredMsg"><br/><b>Address required</b></span></span></td></tr>			  
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Phone_No:</td><td><span id="sprytextfield3">
              <label><input type="text" name="pno" value="+251" id="span9001" pattern="^[0-9.]+*$"  placeholder="Phone_No" size="30"required></label><span class="textfieldRequiredMsg"><br/><b>Phone_No required</b></span></span></td></tr>			  
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Email:</td><td><span id="sprytextfield3">
              <label><input type="text" name="em" id="span9001"  placeholder="Email" size="30" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,40}$"required></label><span class="textfieldRequiredMsg"><br/><b>Email required</b></span></span></td></tr>			 
 <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
 Gender:</td><td><input type="radio" name="gender" value="Male"required> Male 
<input type="radio" name="gender" value="Female"required> Female </td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Image:</td><td>
<label><input type="file" name="image"></label>	
<input type="hidden" name="size" value="1000000"/></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
Catagory: </td>
 <td><select name="selectop" id="span9001" >
<option>--select Year--</option>
<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>
 </select></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button class="btn btn-primary" name="gsub" onClick="validationForm()">&nbsp;&nbsp;Register </button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<input type="reset" value="Clear" class="btn btn-primary" name="gsub"/></td></tr>
</table></center></form>
</div>
</div>
<?php
		include "yfoot.php";
		?>
</div>
		<script type="text/javascript">
<!--
var sprytextfield1 = new Spry.Widget.ValidationTextField("sprytextfield1");
var sprytextfield2 = new Spry.Widget.ValidationTextField("sprytextfield2");
var sprytextfield3 = new Spry.Widget.ValidationTextField("sprytextfield3");
var sprytextfield4 = new Spry.Widget.ValidationTextField("sprytextfield4");
//-->
</script>
</body>
</html>