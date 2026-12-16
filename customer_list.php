<?php include 'header.php' ?>

<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js" lang="en">
<!--<![endif]-->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Health Insurance Management</title>
    <meta name="description" content="KiOT Never Miss Class Attendance Management System">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="apple-icon.png">
    <link rel="shortcut icon" href="favicon.ico">

    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/vendors/themify-icons/css/themify-icons.css">
    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/vendors/selectFX/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/vendors/jqvmap/dist/jqvmap.min.css">
        <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/vendors/themify-icons/css/themify-icons.css">
    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/vendors/selectFX/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/vendors/datatables.net-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/vendors/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css">

    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/css/style.css">


    <link rel="stylesheet" href="http://10.172.37.39/healthinsurance/assets/css/style.css">

    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>

</head>

<body>
        <div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>All Customers</h1>
                    </div>
                </div>
            </div>

        <div class="content mt-3">
            <div class="animated fadeIn">
                <div class="row">

                    <div class="col-md-12">
                        <div class="card">
                            
                            <div class="card-body">
                                <table id="bootstrap-data-table-export" class="table table-striped table-bordered">

                                    <thead>
                                        <tr>
                                            <th>id</th>
                                            <th>Full Name</th>
                                            <th>Address</th>
                                            <th>Phone Number</th>
                                            <th>Gender</th>
                                            <th>Photo</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>   
                                    <tbody>
                                	<?php
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$q = "select * from customers";
$r=mysql_query($q,$con);
 while($row = mysql_fetch_array($r))
{
$Id=$row['Customer_ID'];
$fname=$row['Firstname'];
$mname=$row['Middlename'];
$lname=$row['Lastname'];
$add=$row['Address'];
$pn=$row['Phone_no'];
$email=$row['Email'];
$gender=$row['Gender'];
$ph=$row['Photo'];
$ac = $row['Account_Number']; 
?>
                                 
                                         <tr>
                                            <td><?php echo $Id;?></td>
                                            <td><?php echo $fname." ".$mname;?></td>
                                            <td><?php echo $add;?></td>
                                            <td><?php echo $pn;?></td>
                                            <!-- <td><?php echo $email;?></td> -->
                                            <td><?php echo $ac;?></td>
                                            <td><img class="img-thumbnail" src="image/<?php echo $row['Photo'];?>" style="height: 45px; width: 60px;"/></td>
                                            <td><a href="redeletestudent.php?Customer_ID=<?php echo $Id;?>">Delete</a></td>
                                        </tr>
                                       
                                          <?php
}
?>
                                        
                                        
                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                </div>
            </div><!-- .animated -->
        </div><!-- .content -->


    </div>

                         Kombolcha Online Health Insurance


</body>
 







    <script src="http://10.172.37.39/healthinsurance/assets/vendors/jquery/dist/jquery.min.js"></script>
    <script src="http://10.172.37.39/healthinsurance/assets/vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="http://10.172.37.39/healthinsurance/assets/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="http://10.172.37.39/healthinsurance/assets/js/main.js"></script>


    <script src="http://10.172.37.39/healthinsurance/assets/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="http://10.172.37.39/healthinsurance/assets/vendors/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="http://10.172.37.39/healthinsurance/assets/vendors/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="http://10.172.37.39/healthinsurance/assets/vendors/jszip/dist/jszip.min.js"></script>
    <script src="http://10.172.37.39/healthinsurance/assets/vendors/pdfmake/build/pdfmake.min.js"></script>
    <script src="http://10.172.37.39/healthinsurance/assets/vendors/pdfmake/build/vfs_fonts.js"></script>
    <script src="http://10.172.37.39/healthinsurance/assets/vendors/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="http://10.172.37.39/healthinsurance/assets/vendors/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="http://10.172.37.39/healthinsurance/assets/vendors/datatables.net-buttons/js/buttons.colVis.min.js"></script>
    <script src="http://10.172.37.39/healthinsurance/assets/js/init-scripts/data-table/datatables-init.js"></script>


</body>

</html>
</html>

<?php 


?>