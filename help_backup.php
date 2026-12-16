
<html>
<head>
<title> Home Page</title>
<link href="good.css" rel="stylesheet" type="text/css" />
<style type="text/css">
    h1{
        color:#CC33AA;
	font-size:20px;
	margin: 20px 0px 20px 0px;
    }
	h2{
        color:#1705fe#CC33AA;
	font-size:14px;
	margin: 20px 0px 20px 0px;
    }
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
		?>	
</div>
<div id="spacee">
<div id="login" align="right"><br><h2>Would you want to <a href="log.php"><font color="blue">LOGIN</font></a></h2></div>
<div align="left"> <img style="margin:10px 2px 2px 10px;float:left;" height="80%" width="20%" src="iterfaceimage/help.png" alt="GCVS"/></div>
<h1 align="center">Welcome to Online Health Insurance Information Management System</h1>
<hr/>
<h2 align="left">This is Help page of Online Health Insurance Information Management Systems for Aksum city</h2>

<div align="justify"><h2>If you want any help to use our systems, all directions are listed below: If some Agency wants to verify the certificate of customer from Health insurance.
<ol>
</ol></h2></div>
<ol>
<strong><li>Who to access from the system</li></strong>
<ul>
<li>Guest user of the Health Insurance can access the pages <a href="aboutus.php"><font color="blue"> About us </font></a>and <a href="help.php"><font color="blue">Help</font></a></li>
<li type="circle">External user who wants to Customer our Hospital can verify their Certificate by registering <a href="#HCOpage.php"><font color="blue">Hospital Card Officer</font></a> and Customer to be <a href="#Registerarpage.php"><font color="blue">Customer</font></a> in a given Agency. </li>
<li>Registrar</li>
<li>Administrator</li>
<li>Hospital card Officer</li>
<li>Hospital HI Officer</li>
</ul>
<strong><li>How to access the system</li></strong>
<ul>
<li>Authorized user first <a href="log.php"><font color="blue"> Login</font></a> to the system by inserting your Username and Password</li>
<li type="circle">After authorized person entered into the system by inserting valid Username and Password he/her can access the system according to his/her activity.</li>
<li type="circle">If authorized person finished his/her work, automatically <strong>Logout</strong> from the systems.</li>
</ul>
</ol>
</div>
<?php
include "yfoot.php";
?>
</div>
</body>
</html>
