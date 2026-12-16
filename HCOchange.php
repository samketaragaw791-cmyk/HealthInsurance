



<?php include('hoheader.php'); ?>

<body>
<div>
<div class="container">
  <h2>Change Password</h2>
  <form method="post" name="forma" action="Hcocha.php">
    <div class="form-group">
      <label for="email">User Name:</label>
      <input type="text" size="30" class="form-control" id="" placeholder="Enter UserName" name="uaccount">
    </div>
    <div class="form-group">
      <label for="pwd">Saved Password:</label>
      <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pass" patternn="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$">
    </div>
    <div class="form-group">
      <label for="pwd">New Password:</label>
      <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="npass" patternn="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$">
    </div>

    

    <div class="form-group">
      <label for="pwd">Confirm New Password:</label>
      <input type="password" class="form-control" id="pwd" placeholder="Confirm password"  required patternn="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$" name="ncpass">
    
    </div>
    <div class="form-group">
   
  <input type="hidden" name="size" value="1000000"></p>
    


    <button type="submit" class="btn btn-primary" name="sacc">Update Account</button>
  </form>
</div>

</div>
</body>