<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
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
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Inventory Management System | Gateway</title>
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/welcome.css'?>">
    <style>
     
    </style>
  </head>
  <body>
    <p>
    <div class="head"><h3>Welcome, Click to login</h3></div>
  </p>
</br>
    <p>
      <div class="menus" align="text-center">
    <button class="btn" onclick="location.href='<?php echo base_url().'user/Login/'?>'">System Login</button> <br>

    <div class="company_logo"><img src='<?php echo base_url().'welcome_bg.jpg'?>' alt="Company Logo"></div>
    
    <!--<button onclick="location.href='<?php echo base_url().'other1/login/'?>'">Other 1</button>
    <button onclick="location.href='<?php echo base_url().'other2/login/'?>'">Other 2</button>-->
  </div>
  
  </p>
  </body>
</html>
