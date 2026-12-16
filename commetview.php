<?php 
 session_start();
include("connection.php");  

 if(isset($_SESSION['validuser']))
 {
  $username=$_SESSION['validuser'];
 } else {
  $username="";
  }
 ?>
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
                        <h1>Display All Comments</h1>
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
                                            <th>Comment Id</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Content</th>
                                            <th>Date</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>   
                                    <tbody>
<?php
$con = mysql_connect("localhost","root") or die(mysql_error());
mysql_select_db("gcvs_db_success", $con) or die("Can not select Database");
$q = "select * from comment";
$r=mysql_query($q,$con);
 while($row = mysql_fetch_array($r))
{
$id=$row['con_ID'];
$name=$row['name'];
$email=$row['email'];
$msg=$row['Content'];
$da=$row['date'];
?>
                                 
                                         <tr>
                                            <td><?php echo $id;?></td>
                                            <td><?php echo $name;?></td>
                                            <td><?php echo $email;?></td>
                                            <td><?php echo $msg;?></td>
                                            <td><?php echo $da;?></td>
                                            
                                            

                                            <td><a href="commentdelete.php?Com_ID=<?php echo $id;?>" class="btn btn-success" >Delete</a></td>
                                            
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