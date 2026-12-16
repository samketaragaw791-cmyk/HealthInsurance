<?php include('front_header.php'); ?>
    <!-- MAIN -->
    <main role="main">
      <article>    
        <!-- Header -->
        <header class="section background-image text-center" style="background-image:url(img/carousel-02.jpg)">
          <h1 class="animated-element slow text-extra-thin text-white text-s-size-30 text-m-size-40 text-size-50 text-line-height-1 margin-bottom-30 margin-top-130">
            Customer Registration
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
            <h3 class="text-size-30 margin-bottom-40 text-center"><b> Customer Registration Form </b></h3>
            <form class="customform text-white" method="post" enctype="multipart/form-data" name="forma" name="login" action="insertEmployeData.php" >
              <div class="line">
                <div class="margin">
                  
    <div class="s-12 ">
        <input name="cid"  class="required subject" placeholder="Customer-ID" title="Customer-ID" type="text" value="HI/" required="true" />
        <input name="username" class="required subject" placeholder="User Name" title="UserName" type="text"  required="true" />
        <input name="password" class="required subject" placeholder="Password" title="Password" type="password" required="true"  />
        <input name="password" class="required subject" placeholder="Confirm Password" title="Password" type="password" required="true"  />
        <input name="fname" class="required subject" placeholder="First Name" title="FirstName" type="text"  required="true" />
        <input name="mname" class="required subject" placeholder="Middle Name" title="MiddleName" type="text" required="true"  />
        <input name="lname" class="required subject" placeholder="Last Name" title="LastName" type="text"  required="true" />
        <input name="em" class="required subject" placeholder="Email" title="Email" type="text"  required="true" />
        <input name="add" class="required subject" placeholder="Address" title="Address" type="text" required="true"  />
        <input name="pno" value="+251 "  class="required subject" placeholder="Phone Number" title="Address" type="text"  required="true" />
        <input type="hidden" name="role" value="Customer">
                  </div>
                </div>
              </div>            
                              
        <div class="line">       
            <div class="s-12">
              Gender: </td><td><input type="radio" name="gender" value="Male"required> Male 
                      <input type="radio" name="gender" value="gender"required> Female </td></tr>
                </div>
        <div class="s-12">
    Profile Picture:  </td><td> <label><input type="file" name="image"></label> 

                      <input type="hidden" name="size" value="1000000"/></tr>
                      <tr><td>    
        </div>
        
        <div class="s-12">
          <div class="form-group">
              <label class="bmd-label-floating">Catagory</label>
             <select name="selectop" id="span9001" required="true" class="form-control btn btn-primary">
                        <option value="">--select Year--</option>
                        <option class="form-control btn btn-primary" value="1">1</option>
                        <option class="form-control btn btn-primary" value="2">2</option>
                        <option class="form-control btn btn-primary" value="3">3</option>
                        <option class="form-control btn btn-primary" value="4">4</option>
                        <option class="form-control btn btn-primary" value="5">5</option>
                         </select>
                      
           </div>     
          </div> 
      <div class="s-12"><button name="gsub" class="button border-radius text-white background-primary" type="submit"> Register </button> 
        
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