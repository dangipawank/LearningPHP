<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | NMC Server</title>
  <link href="./style.css" rel="stylesheet" type="text/css">
</head>

<body>
  <div class="container form-box">

    <h1 class="page-title">Register to NMC Server</h1>
    <form action="#" method="post" name="user-form">
      <div class="field-group">
        <label for="uname">Username/E-Mail</label>
        <input type="text" id="uname" name="uname" value="">


      </div>

      <div class="field-group">
        <label for="mobileNo">Mobile Number</label>
        <input type="text" id="mobileNo" name="mobileNo" value="">


      </div>
      <div class="field-group">
        <label for="pwd">Password</label>
        <input type="password" id="pwd" name="pwd" value="">
      </div>

      <div class="field-group">
        <label for="cpwd">Confirm Password</label>
        <input type="password" id="cpwd" name="cpwd" value="">
      </div>
      <div class="field-group">
        <input type="checkbox" id="remember" name="remember">
        <label for="remember">Remember Me</label>
      </div>
      <div class="btn-group">
        <input type="button" value="Register" class="btn">
      </div>
    </form>
    <hr>
    <a href="./index.php" title="<--Back to Home" class="text-link">Back to Home</a>
  </div>

</body>

</html>