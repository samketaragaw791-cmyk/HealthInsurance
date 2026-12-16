<?php 
session_start();
if ($_SESSION["username"]==null) {
   header("location:../index.php");
}

?>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "broker";
// Create connection
$UserName = $_SESSION['username'];  
$con=mysqli_connect("localhost","root","","gcvs_db_success");
   
  if(mysqli_connect_errno())
  {
    echo('could not connect to database :'. mysqli_connect_errno());
  }
   $image = strip_tags($_POST['images']);

    if ($image=="")
    {
      echo "please select image";
    }
else
{
$sql="update customers set Photo='$image' WHERE username='$UserName'";
        if(!mysqli_query($con,$sql))
        {
          die('ERROR:'. mysqli_error($con));
        }
           echo '<script type="text/javascript">alert(" Profile Profile Picture change successfully");window.location=\'chpro.php\';</script>';
   }
        mysqli_close($con);
        ?>