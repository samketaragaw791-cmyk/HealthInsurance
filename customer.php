<html><head>
<link href="good.css" rel="stylesheet" type="text/css"/>
<script src="SpryAssets/SpryValidationTextField.js" type="text/javascript"></script>
<link href="SpryAssets/SpryValidationTextField.css" rel="stylesheet" type="text/css"/>
<script type="text/javascript">
function validationForm() {
var cid=document.forma.cid.value
var role=document.forma.role.value
var uname=document.forma.uname.value
var pass=document.forma.pass.value
var fn=document.forma.fname.value
var mn=document.forma.mname.value
var ln=document.forma.lname.value
var agg=document.forma.ag.value
var add=document.forma.add.value
var pno=document.forma.pno.value
var email=document.forma.em.value
var gen=document.forma.gender.value
var photo=document.forma.image.value
 /*if (form.cid.value=="")
{
alert("Error:የደንበኛው መለያ ቁጥር ባዶ መሆን የለበትም");
form.cid.focus();
return false;
}
    re = /^\w+$/;
    if(!re.test(form.cid.value)) {
      alert("Error: የደንበኛው መለያ ቁጥር ፊደል, ቁጥር እና መሆን አለበት!");
      form.username.focus();
      return false;
    }*/
	if (form.uname.value=="")
{
alert("Error:የተጠቃሚው ስም ባዶ መሆን የለበትም");
form.username.focus();
return false;
}
    re = /^\w+$/;
    if(!re.test(form.username.value)) {
      alert("Error: የተጠቃሚው ስም ፊደል መሆን አለበት!");
      form.username.focus();
      return false;
    }
     if(form.pass.value == "") {
        alert("Error: የይለፍ ቃል ባዶ መሆን የለበትም!");
        form.password.focus();
        return false;
      }
    if(form.pass.value != "") {
      if(form.password.value.length < 6) {
        alert("Error: የይለፍ ቃሉ 6 ፊደል መያዝ አለበት!");
        form.password.focus();
        return false;
      }
      if(form.pass.value == form.username.value) {
        alert("Error: የይለፍ ቃል የተጠቃሚው ስም መለየት አለበት!");
        form.password.focus();
        return false;
      }
	  if(form.passw.value !== form.confirm.value) {
        alert("Error: የይለፍ ቃሉ አይመሳሰልም!");
        form.password.focus();
        return false;
      }
      re = /[0-9]/;
      if(!re.test(form.pass.value)) {
        alert("Error: የይለፍ ቃል ቢያንስ አንድ ቁጥር ሊኖረው ይገባል(0-9)!");
        form.password.focus();
        return false;
      }
      re = /[a-z]/;
      if(!re.test(form.pass.value)) {
        alert("Error: የይለፍ ቃል must contain at least one lowercase letter (a-z)!");
        form.password.focus();
        return false;
      }
      re = /[A-Z]/;
      if(!re.test(form.pass.value)) {
        alert("Error: የይለፍ ቃል must contain at least one uppercase letter (A-Z)!");
        form.password.focus();
        return false;
      }
if(form.fn.value == "") {
      alert("Error: FirstName cannot be blank!");
      form.fn.focus();
      return false;
    }
if(form.mn.value == "") {
      alert("Error:MiddleName cannot be blank!");
      form.ln.focus();
      return false;
    }
if(form.ln.value == "") {
      alert("Error:LastNameName cannot be blank!");
      form.ln.focus();
      return false;
    }
else if (ag=="please enter age")
{
window.alert("it must be integer");
return false;
}
else if (add=="please enter address")
{
window.alert("Select Graduate qualification");
return false;
}
else if (email=="please enter email")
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
//>
</script>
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
		?></div>
		<div id="spacee"  >		
<div id="aform" width="350%" height="600%"; >  
<form id="form1" name="login" method="POST" action="insertEmployeData.php" method="post" onsubmit="return validationForm(this)"enctype="multipart/form-data" name="forma">
<center>
<table bgcolor="#F0F8FF"  style="border:1px solid #336699;width:820px;height:700px;border-radius:15px;box-shadow:1px 10px 10px green" align="center"><tr><td>	
<h1><center>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
የደንበኞች መመዝገቢያ ገጽ</center></h1>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
መለያ ቁጥር:</td><td><span id="sprytextfield4">
              <label><input type="text" name="cid" value="HI/" id="span9001" placeholder="መለያ ቁጥር" size="30"required></label><span class="textfieldRequiredMsg"><br/><b>መለያ ቁጥር required</b></span></span></td></tr>
<tr><td><input type="hidden" name="role" value="Customer">
	    </tr></td>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
የተጠቃሚው ስም:</td><td><span id="sprytextfield1">
              <label><input type="text" name="username" id="span9001" placeholder="የተጠቃሚው ስም" size="30" required></label><span class="textfieldRequiredMsg"><br/><b>የተጠቃሚው ስም required</b></span></span></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
የይለፍ ቃል:</td><td><span id="sprytextfield1">
              <label><input type="password" name="password" id="span9001" placeholder="የይለፍ ቃል" size="30"  pattern="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$" required x-moz-errormessage="የተለያዩ ስፔሻል ፊደሎሽ ተጠቀሙ 6 እስከ 8 የይለፍ ቃል"></label>
			  <span class="textfieldRequiredMsg"><br/><b>የይለፍ ቃል required</b></span></span></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
የይለፍ ቃል ደግሞ ያሰጋቡ:</td><td><span id="sprytextfield1">
              <label><input type="password" name="password" id="span9001" placeholder="የይለፍ ቃል ደግሞ ያሰጋቡ" size="30"  pattern="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$" required x-moz-errormessage="የተለያዩ ስፔሻል ፊደሎሽ ተጠቀሙ 6 እስከ 8"></label>
			  <span class="textfieldRequiredMsg"><br/><b>የይለፍ ቃል ደግሞ ያሰጋቡ required</b></span></span></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
የእርስዎ ስም:</td><td><span id="sprytextfield1">
              <label><input type="text" name="fname" id="span9001" placeholder="ሙሉ ስም" size="30" required ></label><span class="textfieldRequiredMsg"><br/><b>ሙሉ ስም required</b></span></span></td></tr>

<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
የአባት ስም:</td><td><span id="sprytextfield2">
              <label><input type="text" name="mname" id="span9001" placeholder="የአባት ስም" size="30"required ></label><span class="textfieldRequiredMsg"><br/><b>የአባት ስም required</b></span></span></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
የአያት ስም:</td><td><span id="sprytextfield3">
              <label><input type="text" name="lname" id="span9001" placeholder="የአያት ስም" size="30" required ></label><span class="textfieldRequiredMsg"><br/><b>የአያት ስም required</b></span></span></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
አድራሻ:</td><td><span id="sprytextfield3">
              <label><input type="text" name="add" id="span9001" placeholder="ቦታ" size="30" required></label><span class="textfieldRequiredMsg"><br/><b>አድራሻ required</b></span></span></td></tr>			  
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
ስልክ ቁጥር:</td><td><span id="sprytextfield3">
              <label><input type="text" name="pno" value="+251" id="span9001" placeholder="ስልክ ቁጥር" size="30" value="" pattern="^[0-9.]+*$"></label><span class="textfieldRequiredMsg"><br/><b>ስልክ ቁጥር required</b></span></span></td></tr>			  
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
የኢሜል አድራሻ:</td><td><span id="sprytextfield3">
              <label><input type="text" name="em" id="span9001" placeholder="ኢሜል" size="30"pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,40}$"required x-moz-errormessage="ግዴታ @ መጠቃም አለብዎት！ "></label><span class="textfieldRequiredMsg"><br/><b>የኢሜል አድራሻ required</b></span></span></td></tr>			 
 <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
 ጾታ:</td><td><input type="radio" name="gender" value="Male"required>ወንድ  
<input type="radio" name="gender" value="Female"required> ሴት </td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
ፎቶ:</td><td><input type="file" name="image"required></td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
የሚቆዩበት ጊዜ: </td>
<td><select name="selectop" id="span9001" >
<option>--አመት ምረጥ--</option>
<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>
 </select></td></tr>

<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<button class="btn btn-primary" name="gsub" onClick="validationForm()">&nbsp;ተመዝገብ </button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<input type="reset" value="ሰርዝ" class="btn btn-primary" name="gsub"/></td>
</table></center></form>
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
//-->
</script>
</body>
</html>