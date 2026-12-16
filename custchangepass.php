
<?php

session_start();
		include "usrheader.php";
		?>







<body>
<div>
<div class="container">
  <h2>Change Your Password Here ...</h2>
  <form method="post" name="forma" action="custchan.php">
    <div class="form-group">
      <label for="email">User Name:</label>
      <input type="text" size="30" class="form-control" id="" placeholder="Enter UserName" name="uaccount">
    </div>
    <div class="form-group">  
      <label for="pwd">Old Password:</label>
      <input type="password" class="form-control" id="pwd" placeholder="Enter Old password" name="pass" patternn="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$">
    </div>

    

    <div class="form-group">
      <label for="pwd">New Password:</label>
      <input type="password" class="form-control" id="pwd" placeholder="Your New password"  required patternn="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$" name="npass">
    
    </div>

    <div class="form-group">
      <label for="pwd">Confirm New Password:</label>
      <input type="password" class="form-control" id="pwd" placeholder="Confirm Your New password"  required patternn="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$" name="ncpass">
    
    </div>


    <button type="submit" class="btn btn-primary" name="sacc">Update Account</button>
  </form>
</div>

</div>
</body>





	


<?php
    include "usrfooter.php";
    ?>