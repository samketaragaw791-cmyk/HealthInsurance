<?php 
 session_start(); 
include('connection.php'); 
 if(isset($_SESSION['validuser']))
 {
  $username=$_SESSION['validuser'];
 } 
 ?>

<?php include('front_header.php'); ?>
    <!-- MAIN -->
    <main role="main">
      <article>    
        <!-- Header -->
        <header class="section background-image text-center" style="background-image:url(img/carousel-02.jpg)">
          <h1 class="animated-element slow text-extra-thin text-white text-s-size-30 text-m-size-40 text-size-50 text-line-height-1 margin-bottom-30 margin-top-130">
            Log In
          </h1>
          <p class="animated-element text-white"> Health Insurance Information Management System </p>
          
          <!-- white full width arrow object -->
          <img class="arrow-object" src="img/arrow-object-white.svg" alt="">
        </header>
        
        <!-- Section 1 -->
       
        
        <!-- Section 2 -->
        
        
        <!-- Section 3 -->
        <section class="section background-dark">
          <div class="s-12 m-12 l-4 center">
            <h3 class="text-size-30 margin-bottom-40 text-center"><b> Log In Form </b></h3>
            <form class="customform text-white" method="post" enctype="multipart/form-data">
              <div class="line">
                <div class="margin">
                  <div class="s-12 m-12 l-6">
                    
                  </div>
                  <div class="s-12 m-12 l-6">
                    
                  </div>
                </div>
              </div>            
                              
              <div class="line">       
                <div class="s-12">
                  <input name="username" class="required subject" placeholder="User Name" title="username" type="text" />
                  <input name="password" class="required subject" placeholder="Password" title="password" type="password" />
                </div>
                <div class="s-12">
                  
                </div>
                <div class="s-12"><button class="button border-radius text-white background-primary" type="submit" name="login">Log In</button>
                        <li><a href="customerregistration.php">Create Account</a></li>  
                </div>
              </div>  
            </form>
          </div>           
        </section>
      </article>
    </main>
    
    <!-- FOOTER -->
    <footer>
      <!-- Social -->
      <div class="background-primary padding text-center">
        <a href="/"><i class="icon-facebook_circle text-size-25 text-dark"></i></a> 
        <a href="/"><i class="icon-twitter_circle text-size-25 text-dark"></i></a>
        <a href="/"><i class="icon-google_plus_circle text-size-25 text-dark"></i></a>
        <a href="/"><i class="icon-instagram_circle text-size-25 text-dark"></i></a> 
        <a href="/"><i class="icon-linked_in_circle text-size-25 text-dark"></i></a>                                                                       
      </div>
      <!-- Main Footer -->
      <section class="section background-dark">
        <div class="line"> 
          <div class="margin2x">
            <div class="s-12 m-6 l-3 xl-5">
               <h4 class="text-white text-strong">Our Mission</h4>
               <p>
                 <b class="text-size-20">Veri fastidii consectetuer</b> ius in, eum alii dicunt omnium eu. Wisi nostrud equidem ut usu. <b class="text-size-20">Deleniti pertinacia eu est</b>, te his soluta quaestio pericula.
               </p>
            </div>
            <div class="s-12 m-6 l-3 xl-2">
               <h4 class="text-white text-strong margin-m-top-30">Useful Links</h4>
               <a class="text-primary-hover" href="page.html">FAQ</a><br>      
               <a class="text-primary-hover" href="contact.html">Contact Us</a><br>
               <a class="text-primary-hover" href="blog.html">Blog</a>
            </div>
            <div class="s-12 m-6 l-3 xl-2">
               <h4 class="text-white text-strong margin-m-top-30">Term of Use</h4>
               <a class="text-primary-hover" href="page.html">Terms and Conditions</a><br>
               <a class="text-primary-hover" href="page.html">Refund Policy</a><br>
               <a class="text-primary-hover" href="page.html">Disclaimer</a>
            </div>
            <div class="s-12 m-6 l-3 xl-3">
               <h4 class="text-white text-strong margin-m-top-30">Contact Us</h4>
                <p><i class="icon-sli-screen-smartphone text-primary"></i> 0800 4521 800 50</p>
                <a class="text-primary-hover" href="mailto:contact@sampledomain.com"><i class="icon-sli-mouse text-primary"></i> contact@sampledomain.com</a><br>
                <a class="text-primary-hover" href="mailto:office@sampledomain.com"><i class="icon-sli-mouse text-primary"></i> office@sampledomain.com</a>
            </div>
          </div>  
        </div>    
      </section>
      <div class="background-dark">
         <div class="line">
            <hr class="break margin-top-bottom-0" style="border-color: #777;">
         </div>
      </div>
      <!-- Bottom Footer -->
      <section class="padding-2x background-dark full-width">
        <div class="line">
          <div class="s-12 l-6">
            <p class="text-size-12">Copyright 2018, Vision Design - graphic zoo</p>
            <p class="text-size-12">All images have been purchased from Bigstock. Do not use the images in your website.</p>
          </div>
          <div class="s-12 l-6">
            <a class="right text-size-12 text-primary-hover" href="http://www.myresponsee.com" title="Responsee - lightweight responsive framework">Design and coding<br> by Responsee Team</a>
          </div>
        </div>  
      </section>
    </footer>
    <script type="text/javascript" src="js/responsee.js"></script>
    <script type="text/javascript" src="owl-carousel/owl.carousel.js"></script>
    <script type="text/javascript" src="js/template-scripts.js"></script> 
  </body>
</html>

<?php
 //include('connection.php'); 
 if(isset($_POST['login']))
 {
   $user =$_POST['username'];
   $password=md5($_POST['password']);
    //$password=trim(base64_decode($password1));
   //$old_password1=trim(base64_decode($old_password1));
   //$pas=md5($password);
  //$password=(md5($_POST['pass']));
$query1 = "SELECT * FROM user WHERE username='$user' AND password = '$password';";
  $result=mysql_query($query1);
  if(!$result){
    die("Login Failed".mysql_error());
  }
  $rowCheck = mysql_num_rows($result);
  $row=mysql_fetch_array($result);
$role=$row['User_type'];  
  $status=$row['status']; 
  //if($row['level']==1){
    //if($status==="De-Active"){
//echo "your account has been deacteveted please contact your Administrator";
//} 
    if($role=='Administrator')
    {
      $_SESSION['validuser']=$user;
     echo "<script>window.location='AdminPage.php';</script>";    
}     
        if($role=='Customer')
    {
      $_SESSION['validuser']=$user;
       if($status==="De-Active"){
echo "your account has been deacteveted please contact your Administrator";
} else{
     echo "<script>window.location='Registerarpage.php';</script>";
     }
    } 
      if($role=='Manager')
    {
      $_SESSION['validuser']=$user;
      // if($status==="De-Active"){
       echo "<script>window.location='Managerpage.php';</script>";
//echo "your account has been deacteveted please contact your Administrator";
} 
     //else{
     //echo "<script>window.location='Managerpage.php';</script>";  
//}    
    
        if($role=='Hospital HI Officer')
    {
      $_SESSION['validuser']=$user;
     echo "<script>window.location='hospitalHIO.php';</script>";      
    }   
     if ($role=='Hospital Card Officer')
    {
      $_SESSION['validuser']=$user;
     echo "<script>window.location='HCOpage.php';</script>";
    }
    else {
     echo ("Incorrect username and password!".mysql_error());
    }}
    //if($status==="De-Active"){
//echo "your account has been deacteveted please contact your Administrator";
//} 
   //} 
mysql_close($conn);
?>