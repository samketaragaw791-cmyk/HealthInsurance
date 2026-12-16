<?php 
//session_start();
//if ($_SESSION["username"]==null) {
   //header("location:../index.php");
//}

?>
<html>
    <head>
       <link href="good.css" rel="stylesheet" type="text/css" />
<link href="admin.css" rel="stylesheet" type="text/css" /> 
    </head>
<body id="contianer">
<div id="bod">
<div>
    <?php 
	 include('registerarheader.php');
	 
     ?>
	 </div>
	<div id="leftsh">
<?php
		include "registerarLeft.php";
		?>


       
                 <?php
                 
                  //$username =$_SESSION['username'];
                  $result = mysql_query("SELECT * FROM customers WHERE username  = '$username'");
                  $row = mysql_fetch_array($result);
                  if (!$result) 
                          {
                          die("Error: Data not found..");
                          }
						  $id=$row['Customer_ID'];
                          $uname=$row['username'];
                          $fname1=$row['Firstname'];
						  $mname1=$row['Middlename'];
                          $lname1=$row['Lastname'];
                        //  $address1=$row['Address'];
                          $pho=$row['Phone_no'];
						  $gender1=$row['Gender'];
                          $email1=$row['Email'];
                         //$pass=$row['Password'];
                                  

                                    if(isset($_POST['save']))
                                    {   
                                        if($_SERVER['REQUEST_METHOD'] == 'POST'){
                                       // session_start();
								     $custId=$_POST['Customer_ID'];
                                     $usr=$_POST['username'];									
                                     $fname=$_POST['fname'];
									 $mname=$_POST['mname'];
                                     $lname=$_POST['lname'];
                                     // $address=$_POST['Address'];
                                       $phone=$_POST['PhoneNumber'];
                                       $gender=$_POST['Gender'];
                                       $email=$_POST['email'];
       mysql_query("UPDATE customers SET Customer_ID='$custId',username ='$usr', Firstname ='$fname',Middlename='$mname',Lastname ='$lname',Phone_no ='$phone',Gender='$gender',Email ='$email' WHERE username = '$username'")
                                                    or die(mysql_error()); 
       echo '<script type="text/javascript">alert("Update successfully");window.location=\'chpro.php\';</script>';
                                        
                                    }
                                    }
                                    mysql_close($conn);
                                    ?>
<table>
    <fieldset 
       <legend> <h4>
          <div class="panel panel-primary">
              <div class="panel-heading">
                  <i class=""></i>
                   <div class="pull-right">
                      <div class="btn-group">
                         
                          </div>
                      </div>
                 </div></h4></legend>
            <form name="myform"  method="post">
			<table bgcolor="#F0F8FF"  style="border:1px solid #336699;width:820px;height:400px;border-radius:15px;box-shadow:1px 10px 10px green" align="center"><tr><td>	
			<h1><center>Update Profile</center></h1>  
                                    <tr>
						<td>Customer_ID</td>
                          <td><input type="text" class="form-control"  name="Customer_ID" id="form_fname" value="<?php echo $id;?>"></br>
                          </td></tr> 
                       <tr><td>User Name</td>
                        <td><input required="" name="username" id="from_username" class="form-control" value="<?php echo $uname;?>" type="text">
                            </br>
                          </td>
						  </tr>  
                          <td>First Name</td>
                          <td><input type="text" class="form-control"  name="fname" id="form_fname" value="<?php echo $fname1;?>"></br>
                          </td></tr>                  
                              <tr>							  
							  <td>Middle Name</td>
                          <td><input type="text" class="form-control"  name="mname" id="form_fname" value="<?php echo $mname1;?>"></br>
                          </td></tr>                  
                              <tr>
                         <td>Last Name</td>
                          <td><input required="" class="form-control" name="lname" id="form_lname" value="<?php echo $lname1;?>" type="text"></br>
                          <span class="error-block" style="color:red" id="lname_error"></span></td></tr> 
                          
                            <td>Phone_Number</td>
                           <td><input required="" class="form-control" type="text" name="PhoneNumber" id="form_phone"
                            value="<?php echo $pho;?>"></br>
                          </td> 
						   <tr><td>Gender</td>
                           <td><input required="" class="form-control" type="text" name="Gender" id="form_phone"
                            value="<?php echo $gender1;?>"></br>
                          </td></tr> 
					 
                           <tr>
                          <td>Email</td>
                            <td><input required="" class="form-control" name="email" id="form_email" value="<?php echo $email1;?>" type="email"></br>
                          </td>
						  
                          </tr>
                          <tr>
                          <td>
                         <button type="submit"  class="btn btn-primary"  name="save" value="save" >Save</button>
                         </td>
                         </tr>
 </table>
 </tr>
 </form>
 </fieldset>
</div>
<?php
		include "yfoot.php";
		?>
</div></div>
    </body>
</html>





