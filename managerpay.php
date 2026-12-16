<?php 
 session_start();

 include 'mgrheader.php' ?>



<?php

 if(isset($_SESSION['validuser']))
 {
  $username=$_SESSION['validuser'];
 } else {
  $username="";}    
    include("connectbank.php");
    //include("connection.php");
date_default_timezone_set('America/Chicago');
$current_ts  = date("Y-m-d");
$run = mysql_query("select * from customers");
$row = mysql_fetch_array($run);
$var = $row['Firstname'];
$deadline_ts = "$var";
$username=$row['username'];
?>


<?php
$check = "SELECT * FROM user where username='$username'";
                                    $run = mysql_query($check);
                                    $row = mysql_fetch_array($run);
                                    
                                    ?>


<?php 
     $session_username=$_SESSION['validuser'];
                        $book = $_SESSION['validuser'];
                $query = mysql_query("SELECT * FROM  user WHERE username = '$session_username' ") or die (mysql_error()); 
                $row = mysql_fetch_array($query);
     $pic=$row["Photo"];
     $f_name=$row["user_id"];
     ?>

     <div class="container">
  <div class="jumbotron">
    <h1>Payment</h1>      
    <p>Dear <?php echo $row['username']; ?> Your User ID is <?php echo $row['user_id']; ?> pay your year payment here. the payment is depend on the catagory you take per year</p>
  </div>
  

  <div class="container">
  <h2>Pay Here</h2>
  <form method="post" name="forma" action="managerpay.php">
    <div class="form-group">
      <label for="name">Account Name :</label>
      <input type="text" size="30" class="form-control" id="name" placeholder="Enter Account Number" name="bn">
    </div>

    <div class="form-group">
      <label for="ammount">Ammount :</label>
      <input type="text" size="30" class="form-control" id="ammount" placeholder="Enter Ammount in Birr " name="pay">
    </div>


    <button type="submit" class="btn btn-primary" name="submit">Pay</button>
  </form>
</div>    
</div>




<?php
    $host = "localhost"; 
    $username = "root"; 
    $password = " "; 
    $db_name1 = "gcvs_db_success"; 
    $db_name2 = "banking"; 
    $conn = mysql_connect("localhost", "root", "") or die("Un able to connect");
    $db = mysql_select_db("gcvs_db_success", $conn) or die("Un able to select db");
     
    $balance=0;
    $bal = 0;
    $amount=0;
    if(isset($_POST['submit'])){
        $book = $_POST['bn'];
            //$id = $row['ID'];
        $amount = $_POST['pay'];
        $bok = '1000093408912';
        $res = mysql_query("Select * from organization where bookNumber = '$book'");
        if((mysql_num_rows($res))==1){
            while($row = mysql_fetch_array($res)){
                $balance = $row['balance'];
                if($balance > $amount){
                    $balance1 = $balance - $amount;
                    $paid='paid';
                    
                    mysql_query("UPDATE organization set balance ='".$balance1."' where bookNumber='".$book."'")

                    or mysql_error();
                    //mysql_query("UPDATE Hospital set status ='".$paid."' where bookNumber='".$book."'")
                    //$result3 = mysql_query("UPDATE customers set amount='".$balance1."' and status='".$paid."' where Account_Number='".$book."'")
                //or die("Un able to update customers");
                $message = "Success fully paid and your .balance is $balance1";     
                    echo ' <center> <div class="alert alert-dismissable alert-success">';
                    echo '<button type="button" class="close" data-dismiss="alert">X</button>';
                    echo '<strong>'.$message.'</strong>';
                    echo '</div></center>';
                    //echo "<script>windows: location='generatet_id.php'</script><br>";
                
                    }
                else{   
                $message = "your birr is not enogh for payment";
                echo ' <center> <div class="alert alert-dismissable alert-success">';
                    echo '<button type="button" class="close" data-dismiss="alert">X</button>';
                        echo '<strong>'.$message.'</strong>';
                        echo '</div></center>';
                        }
                    $re = mysql_query("Select Balance from hospital where Account_No = '$bok'");
            if((mysql_num_rows($re))==1){
            while($r = mysql_fetch_array($re)){
                //echo "this is this";
                $bal = $r['Balance'];
                $bal1 = $bal+$amount;
                $result = mysql_query("UPDATE hospital set Balance='{$bal1}' where Account_No = '{$bok}'")
                or die("Un able to update organization");
                
            }}}}
        
    else{
        $error = "Dear $session_username  you have no bank account in our database please create your bank account!!!";
                                echo '<div style="font-size:18px; color:red;">';  echo '<center>'.$error.'</center>'; echo'</div>';
                                echo '<br>';

    
        }}
?>
<?php
                $check = "SELECT * FROM organization where bookNumber='$book'";
                                    $run = mysql_query($check);
                                    $row = mysql_fetch_array($run);
                                    //$f=$row['user_name'];
                                    
                                    ?><?php echo "  <br><br><br>";?>    