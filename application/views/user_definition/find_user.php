<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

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
    function clearForm(){
      document.getElementById('userdefinition').reset();
    }
  </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Users Definition</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/definitions.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
              <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="<?php echo base_url().'jquery-3.7.0.js'?>" ></script>
  <script src="<?php echo base_url().'jquery.min.js.js'?>" ></script>
  
</head>
<body>

<!-- Navigation Bar -->
<div class="navbar" id="myTopnav">
<button class="logout" onclick="location.href='<?php echo base_url().'customers/login/log_out/'?>'">Log Out/Home</button>
	
  <!--<h3>POS Functions</h3>
  <a href="#">Point of sale</a>
  <a href="#">Invoices</a>  
  <a href="#">Purchase entry</a>
  <a href="#">Goods return</a>
  <a href="#">Manage products</a>
  <a href="#">Manage customers</a>
  <h3>Report functions</h3>
  <a href="#">Sales report</a>
  <a href="#">Purchases report</a>
  <a href="#">Stock report</a>
  <h3>Day End Processes</h3>
  <a href="#">Banking</a>
  <a href="#">Day-End</a>
  <h3>System settings</h3>
  <a href="#">Printer settings</a>
  <a href="#">Security settings</a>
  <a href="#">Users definition</a>
  <a href="javascript:void(0);" class="icon" onclick="myFunction()">
    &#9776;
  </a>-->
  <?php print_r($this->session->userdata('smenu'));  ?>

</div>

<!-- Content Section -->
<div class="container">
      <h1>Users Definition</h1>
      <form id="find" name="find" method="post" action="<?php echo base_url().'user/login/find_user/'?>">
      <label for="username">Search Your username/login name</label>
      <input type="text" id="username" name="username" placeholder="Enter username" required>
      <input type="submit" value="Find my name">
      <?php echo br(2); ?>
      <?php echo '<hr>'; ?>
      <?php echo br(3); ?>
    </form>
      <form id="userdefinition" action="<?php echo base_url().'user/login/save_user/' ?>" method="post">
        <?php echo heading('Create a new user','3','class="blue"'); ?>
        <label for="name">Full Name:</label>
        <input type="text" id="fullname" name="fullname" value="<?php echo $this->session->userdata('fullname'); ?>" placeholder="Enter your full name" autocomplete="off" required>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo $this->session->userdata('email'); ?>" placeholder="Enter your email" autocomplete="off" required>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?php echo $this->session->userdata('username'); ?>" placeholder="Enter your login name" autocomplete="off" required>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" value="" placeholder="Enter your password" autocomplete="off" required>
       <label for="userlocation">User inventory location</label>
  <input type="text" class="location" id="location" name="location" value="<?php echo $this->session->userdata('location'); ?>" placeholder="Product location" autocomplete="off" required>
        <div id="searchresult"></div>
        <label for="usertype">User Type:</label>
        <select required id="role" name="role">
  <option value="Select"></option>
  <option value="biller">cashier</option>
    <option value="manager">Manager</option>
  <option value="admin">admin</option>
  <option value="owner">owner</option>
  <option value="storekeeper">Storekeeper</option>
  <option value="mobilesales">mobilesales</option>
</select>
<label for="city">City/Region:</label>
        <input type="text" id="user_city" name="user_city" value="<?php echo $this->session->userdata('user_city'); ?>" placeholder="Enter your city" autocomplete="off" required>

<label for="serial">VFD serial:</label>
        <input type="text" id="vfd_serial" name="vfd_serial" placeholder="Enter your VFD serial" autocomplete="off"  value="<?php echo $this->session->userdata('user_vfd'); ?>">


<label for="status">User status:</label>
        <select required id="status" name="status">
  <option value="">-- Select user status --</option>
  <option value="1">Active</option>
    <option value="0">InActive</option>
</select>

        <input type="submit" value="Register/Save"><input type="submit" value="Clear" onclick="clearForm()"><input type="submit" value="Quit/Home"  onclick="location.href='<?php echo base_url() ?>'">
      </form>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<!-- JavaScript to toggle responsive class on navigation bar -->
  <script type="text/javascript">
    $(document).ready(function(){
        $("#location").keyup(function(){
      var input=$(this).val();
      //alert(input);
      if(input !=""){
        $.ajax({

        url:"<?php echo base_url(); ?>pos/Livesearchlocation",
        method:"POST",
        data:{input:input},

        success:function(data){
        $("#searchresult").html(data);
        $("#searchresult").css("display","block");
        }

        });
      }else{

        $("#searchresult").css("display","none");
      }


        });
    });
  </script>

<script>
function findBranch(inputField) {
          // Get the row containing the input field
            var row = inputField.parentElement.parentElement;

            // Find the price and quantity input field in the same row
            var inputTin = row.querySelector('.thisbranch');
            // Get the price and quantity value and calculate the total
            tinValue =parseFloat(inputTin.value) || 0;

            
            alert(tinValue);
            
        }
</script>
<script> 
    function getValue() { 
      // Get the textarea element by its ID 
      let inputFields = document.getElementById("thisbranch"); 
    
      // Get the value of the textarea 
      let value = inputFields.value; 
    
      // Display the value in an alert 
      //alert(value); 
      $('#location').val(value);
      $("#searchresult").css("display","none");
    } 
  </script> 
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
