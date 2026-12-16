<?php include('header.php'); ?>

<body>
<div>
<div class="container">
  <h2>Create Account</h2>
  <form method="post" enctype="multipart/form-data" name="forma" action="createdata.php">
    <div class="form-group">
      <label for="email">User Name:</label>
      <input type="text" size="30" class="form-control" id="" placeholder="Enter UserName" name="uname">
    </div>
    <div class="form-group">
      <label for="pwd">Password:</label>
      <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pass" pattern="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$">
    </div>

    

    <div class="form-group">
      <label for="pwd">Confirm Password:</label>
      <input type="password" class="form-control" id="pwd" placeholder="Confirm password"  required pattern="(?=^.{5,12}$)((?=.*\d)|(?=.*\W+))(?![.\n])(?=.*[A-Z])(?=.*[a-z]).*$" name="ncpass">
    
    </div>
    <div class="form-group">
      <label for="pwd">Email:</label>
      <input type="email" class="form-control" id="pwd" placeholder="Enter Email" required name="em">
    </div>

        <div class="form-group">
      <label for="pwd">File:</label>


      <input type="file" class="form-control" id="pwd"  required name="image">
    </div>
  <input type="hidden" name="size" value="1000000"></p>
    
<div class="form-group">
    <label class="bmd-label-floating">Stream</label>
         <select name="role" class="btn btn-primary" required="true">
              <option value='Manager'>Manager</option>
              <option value='Administrator'>Administrator</option>
              <option value='Hospital Card Officer'>Hospital Card Officer</option>
              <option value='Hospital HI Officer'>Hospital HI Officer </option>


                           
              </select>
                        </div>

    <button type="submit" class="btn btn-default" name="gsub">Create Account</button>
  </form>
</div>

</div>
</body>