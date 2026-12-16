<?php include 'mgrheader.php' ?>

<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js" lang="en">
<!--<![endif]-->



<body>
        <div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>All Users of The System</h1>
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
                                            <th>User Id</th>
                                            <th>User Type</th>
                                            <th>Username</th>
                                            <th>Password</th>
                                            <th>email</th>
                                            <th>Status</th>
                                            <th>Change</th>
                                        </tr>
                                    </thead>   
                                    <tbody>
<?php
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$q = "select * from user where User_type='Customer'";
$r=mysql_query($q,$con);
 while($row = mysql_fetch_array($r))
{
$Id=$row['user_id'];
$usertype=$row['User_type'];
$cg=$row['username'];
$q=$row['password'];
$qe=$row['email'];
$stat=$row['status'];
?>
                                 
                                         <tr>
                                            <td><?php echo $Id;?></td>
                                            <td><?php echo $usertype;?></td>
                                            <td><?php echo $cg;?></td>
                                            <td><?php echo $q;?></td>
                                            <!-- <td><?php echo $email;?></td> -->
                                            <td><?php echo $qe;?></td>
                                            <td><?php 

                                            if(strtolower($stat) == 'active'){
                                            	echo "<p class='btn btn-success'>Active</p>";
                                            }else{
                                            	echo "<p class='btn btn-danger'>In Active</p>";

                                            }

                                            ?></td>

                                            <td><a href="status.php?ID=<?php echo $Id;?>">Change</a></td>
                                            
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