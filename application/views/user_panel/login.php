<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<!DOCTYPE html>
<html>
<head>
  <script language="javascript">
/* Toggle between adding and removing the "responsive" class to navbar when the user clicks on the icon */
function myFunction() {
  var x = document.getElementById("myTopnav");
  if (x.className === "navbar") {
    x.className += " responsive";
  } else {
    x.className = "navbar";
  }
}
</script>
	<script>
		function clearForm() {
			document.getElementById("loginForm").reset();
		}
	</script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/login.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  
</head>
<body>
  <div class="container">
    <h2>User Login</h2>
    <form id="loginForm" method="POST" action="<?php echo base_url().'user/login/user_check/'?>" autocomplete="off">
      <label for="username">Username:</label>
      <input type="text" id="username" name="username" placeholder="Enter username" autocomplete="off">
<br/>
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" placeholder="Enter password" autocomplete="off">
<br/>
      <input type="submit" value="Login"> <input type="button" value="Clear" onclick="clearForm()">
      <input type="button" value="Quit" onclick="location.href='<?php echo base_url() ?>'">
    </form>
    <br><?php print_r($this->session->userdata('login_message'));  ?>
    
  </div>
  <div class="company_logo"><img src='<?php echo base_url().'welcome_bg.jpg'?>' alt="Company Logo"></div>
</body>
</html>
